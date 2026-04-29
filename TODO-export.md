# Export/Import Data Lansia (CSV)

Progress: 0/5

Steps:
1. [✅] Add routes to routes/web.php
2. [✅] Add export() & import() to LansiaController.php (simple CSV, no deps)
3. [✅] Add export/import buttons above search in index.blade.php
4. [ ] php artisan view:clear
5. [ ] Test export filtered data, import CSV

CSV fields: nama,nik,tanggal_lahir,alamat,rt,rw,desa,kecamatan,kabupaten,provinsi,umur,note,latitude,longitude,status (user_id auto)
Skip foto/uuid.
