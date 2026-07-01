<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatKebersihan extends Model
{
    protected $table = 'alat_kebersihans';
    protected $fillable = ['id_alat', 'gambar', 'nama_alat', 'jenis', 'kondisi', 'lokasi_penyimpanan'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (AlatKebersihan $alat) {
            if (empty($alat->id_alat)) {
                $alat->id_alat = static::generateIdAlat();
            }
        });
    }

    public static function generateIdAlat(): string
    {
        $next = static::count() + 1;

        do {
            $candidate = 'ALT-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (static::where('id_alat', $candidate)->exists());

        return $candidate;
    }
}
