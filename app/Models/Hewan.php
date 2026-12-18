<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nama', 'jenis', 'ras', 'jenis_kelamin',
        'tanggal_lahir', 'berat', 'vaksin_berikutnya', 'catatan', 'foto',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'vaksin_berikutnya' => 'date',
            'berat' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function riwayats()
    {
        return $this->hasMany(Riwayat::class);
    }

    // Hanya hewan milik user tertentu
    public function scopeMilik($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Contoh: "2 tahun" atau "5 bulan"
    public function getUmurAttribute(): ?string
    {
        if (! $this->tanggal_lahir) {
            return null;
        }
        $selisih = $this->tanggal_lahir->diff(now());

        return $selisih->y > 0 ? $selisih->y . ' tahun' : $selisih->m . ' bulan';
    }

    // terlambat | segera (7 hari ke depan) | aman | null
    public function getStatusVaksinAttribute(): ?string
    {
        if (! $this->vaksin_berikutnya) {
            return null;
        }
        if ($this->vaksin_berikutnya->lt(today())) {
            return 'terlambat';
        }
        if ($this->vaksin_berikutnya->lte(today()->addDays(7))) {
            return 'segera';
        }

        return 'aman';
    }
}
