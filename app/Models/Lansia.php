<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Lansia extends Model
{
    protected $primaryKey = 'uuid';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'uuid', 'nik', 'note', 'foto', 'status', 'user_id',
        'rw', 'rt', 'alamat', 'desa', 'kecamatan', 'kabupaten',
        'provinsi', 'umur', 'tanggal_lahir', 'nama',
        'latitude', 'longitude',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
