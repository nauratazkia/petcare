<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    use HasFactory;

    public const JENIS = [
        'vaksin' => 'Vaksin',
        'periksa' => 'Periksa dokter',
        'obat' => 'Obat',
        'grooming' => 'Grooming',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'hewan_id', 'jenis', 'tanggal', 'klinik', 'biaya', 'catatan', 'tanggal_berikutnya',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggal_berikutnya' => 'date',
        ];
    }

    public function hewan()
    {
        return $this->belongsTo(Hewan::class);
    }

    public function getLabelJenisAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? ucfirst($this->jenis);
    }
}
