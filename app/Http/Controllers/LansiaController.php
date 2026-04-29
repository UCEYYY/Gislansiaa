<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class LansiaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Lansia::with('user');

        // Filter pencarian - nama, nik, umur, alamat, status, petugas
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%'.$search.'%')
                  ->orWhere('nik', 'like', '%'.$search.'%')
                  ->orWhere('umur', 'like', '%'.$search.'%')
                  ->orWhere('alamat', 'like', '%'.$search.'%')
                  ->orWhere('status', $search);
            })->orWhereHas('user', function($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%');
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $lansias = $query->latest()->paginate(10)->withQueryString();

        return view('lansias.index', compact('lansias'));
    }

    public function create()
    {
        return view('lansias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:lansias,nik',
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'provinsi' => 'required|string',
            'kabupaten' => 'required|string',
            'kecamatan' => 'required|string',
            'desa' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['_token', 'foto']);
        $data['user_id'] = auth()->id();
        $data['status'] = 'menunggu';
        $data['umur'] = Carbon::parse($request->tanggal_lahir)->age.' Tahun';

        // Auto-geocode if no lat/lng provided
        if (empty($data['latitude']) || empty($data['longitude'])) {
            $coords = $this->geocodeLansiaAddress($data);
            if ($coords) {
                $data['latitude'] = $coords['latitude'];
                $data['longitude'] = $coords['longitude'];
            }
        }

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        $lansia = Lansia::create($data);

        // Notify petugas and admin
        $recipients = \App\Models\User::role(['petugas', 'admin'])->get();
        foreach ($recipients as $recipient) {
            $recipient->notify(new \App\Notifications\NewLansiaNotification($lansia));
        }

        return redirect()->route('lansias.index')
            ->with('success', 'Data lansia berhasil ditambahkan.');
    }

    public function show(string $uuid)
    {
        $lansia = Lansia::with('user')->findOrFail($uuid);

        return view('lansias.show', compact('lansia'));
    }

    public function edit(string $uuid)
    {
        $lansia = Lansia::findOrFail($uuid);

        return view('lansias.edit', compact('lansia'));
    }

    public function update(Request $request, string $uuid)
    {
        $lansia = Lansia::findOrFail($uuid);

        // Check authorization: owner atau admin
        if ($lansia->user_id !== auth()->id() && ! auth()->user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah data ini.');
        }

        $request->validate([
            'nik' => 'required|unique:lansias,nik,'.$uuid.',uuid',
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['_token', '_method', 'foto']);
        $data['umur'] = Carbon::parse($request->tanggal_lahir)->age.' Tahun';

        // Auto-geocode if no lat/lng or address changed
        if (empty($data['latitude']) || empty($data['longitude'])) {
            $coords = $this->geocodeLansiaAddress($data);
            if ($coords) {
                $data['latitude'] = $coords['latitude'];
                $data['longitude'] = $coords['longitude'];
            }
        }

        if ($request->hasFile('foto')) {
            if ($lansia->foto) {
                Storage::disk('public')->delete($lansia->foto);
            }
            $data['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        $lansia->update($data);

        return redirect()->route('lansias.index')
            ->with('success', 'Data lansia berhasil diperbarui.');
    }

    public function destroy(string $uuid)
    {
        $lansia = Lansia::findOrFail($uuid);

        // Check authorization: owner atau admin
        if ($lansia->user_id !== auth()->id() && ! auth()->user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus data ini.');
        }

        if ($lansia->foto) {
            Storage::disk('public')->delete($lansia->foto);
        }

        $lansia->delete();

        return back()->with('success', 'Data lansia berhasil dihapus.');
    }

    // Verifikasi status lansia (admin only)
    protected function geocodeLansiaAddress(array $data): ?array
    {
        $addressParts = [];
        if (!empty($data['provinsi'])) $addressParts[] = $data['provinsi'];
        if (!empty($data['kabupaten'])) $addressParts[] = $data['kabupaten'];
        if (!empty($data['kecamatan'])) $addressParts[] = $data['kecamatan'];
        if (!empty($data['desa'])) $addressParts[] = $data['desa'];
        if (!empty($data['rt']) || !empty($data['rw'])) {
            $rtRw = trim(($data['rt'] ?? '') . '/' . ($data['rw'] ?? ''));
            $addressParts[] = 'RT ' . $rtRw;
        }
        if (!empty($data['alamat'])) $addressParts[] = $data['alamat'];

        $address = trim(implode(', ', $addressParts));
        if (empty($address)) return null;

        $response = Http::timeout(10)
            ->withHeaders(['User-Agent' => 'GislansiaaApp/1.0 (your.email@example.com)'])
            ->get('https://nominatim.openstreetmap.org/search', [
                'q' => $address,
                'format' => 'jsonv2',
                'limit' => 1,
            ]);

        if ($response->successful()) {
            $results = $response->json();
            if (!empty($results[0])) {
                return [
                    'latitude' => $results[0]['lat'],
                    'longitude' => $results[0]['lon'],
                ];
            }
        }

        return null;
    }

    public function verify(Request $request, string $uuid)
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Anda tidak memiliki izin untuk memverifikasi data.');
        }

        $request->validate([
            'status' => 'required|in:dikonfirmasi,ditolak,meninggal,menunggu',
        ]);

        $lansia = Lansia::findOrFail($uuid);
        $oldStatus = $lansia->status;
        $lansia->update(['status' => $request->status]);

        // Mark related notifications as read for all users
        if ($request->status !== 'menunggu') {
            \DB::table('notifications')
                ->whereRaw("JSON_EXTRACT(`data`, '$.lansia_uuid') = ?", [$uuid])
                ->update(['read_at' => now()]);
        }

        return back()->with('success', 'Status lansia berhasil diperbarui.');
    }

    public function export(Request $request)
    {
        $query = Lansia::with('user');

        // Same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%'.$search.'%')
                  ->orWhere('nik', 'like', '%'.$search.'%')
                  ->orWhere('umur', 'like', '%'.$search.'%')
                  ->orWhere('alamat', 'like', '%'.$search.'%')
                  ->orWhere('status', $search);
            })->orWhereHas('user', function($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $lansias = $query->get();

        $filename = 'lansia_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($lansias) {
            $file = fopen('php://output', 'w');
            // Add BOM for Excel UTF-8 compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers - Using semicolon (;) as delimiter for better Excel compatibility
            fputcsv($file, ['Nama', 'NIK', 'Umur', 'Tanggal Lahir', 'Alamat', 'RT', 'RW', 'Desa', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Latitude', 'Longitude', 'Status', 'Petugas', 'Note'], ';');
            
            foreach ($lansias as $lansia) {
                fputcsv($file, [
                    $lansia->nama,
                    '="' . $lansia->nik . '"', // Formula format to preserve NIK as string in Excel
                    $lansia->umur,
                    $lansia->tanggal_lahir,
                    $lansia->alamat,
                    $lansia->rt,
                    $lansia->rw,
                    $lansia->desa,
                    $lansia->kecamatan,
                    $lansia->kabupaten,
                    $lansia->provinsi,
                    $lansia->latitude,
                    $lansia->longitude,
                    ucfirst($lansia->status),
                    $lansia->user->name ?? '-',
                    $lansia->note,
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle, 0, ';'); // Using semicolon as delimiter
        $imported = 0;
        $errors = [];
        $header = array_map(function($h) {
            return trim($h, "\xEF\xBB\xBF "); // Remove BOM and spaces
        }, $header);

        while (($data = fgetcsv($handle, 0, ';')) !== false) {
            if (count($data) < 14) continue; // Skip invalid

            try {
                $record = array_combine($header, $data);
                $lansiaData = [
                    'nama' => $record['Nama'] ?? '',
                    'nik' => $record['NIK'] ?? '',
                    'tanggal_lahir' => $record['Tanggal Lahir'] ?? null,
                    'alamat' => $record['Alamat'] ?? '',
                    'rt' => $record['RT'] ?? null,
                    'rw' => $record['RW'] ?? null,
                    'desa' => $record['Desa'] ?? null,
                    'kecamatan' => $record['Kecamatan'] ?? null,
                    'kabupaten' => $record['Kabupaten'] ?? null,
                    'provinsi' => $record['Provinsi'] ?? null,
                    'umur' => $record['Umur'] ?? null,
                    'note' => $record['Note'] ?? null,
                    'latitude' => $record['Latitude'] ?? null,
                    'longitude' => $record['Longitude'] ?? null,
                    'status' => $record['Status'] ?? 'menunggu',
                    'user_id' => auth()->id(),
                ];

                if (Lansia::where('nik', $lansiaData['nik'])->exists()) {
                    $errors[] = "NIK {$lansiaData['nik']} sudah ada";
                    continue;
                }

                // Calculate umur if tanggal_lahir provided
                if ($lansiaData['tanggal_lahir']) {
                    $lansiaData['umur'] = Carbon::parse($lansiaData['tanggal_lahir'])->age . ' Tahun';
                }

                Lansia::create($lansiaData);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = $e->getMessage();
            }
        }
        fclose($handle);

        $message = "Import selesai: $imported berhasil";
        if ($errors) {
            $message .= ', ' . count($errors) . ' error';
        }

        return back()->with('success', $message);
    }
}
