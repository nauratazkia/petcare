<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\Riwayat;
use App\Models\User;
use Illuminate\Database\Seeder;

class HewanSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo: demo@example.com / password
        $user = User::factory()->create([
            'name' => 'Akun Demo',
            'email' => 'demo@example.com',
        ]);

        Hewan::factory(6)->create(['user_id' => $user->id])->each(function ($hewan) {
            Riwayat::factory(rand(2, 4))->create(['hewan_id' => $hewan->id]);

            // Satu jadwal kontrol di depan agar halaman Pengingat terisi
            Riwayat::factory()->create([
                'hewan_id' => $hewan->id,
                'jenis' => 'periksa',
                'tanggal' => now()->subDays(rand(5, 40)),
                'tanggal_berikutnya' => now()->addDays(rand(3, 45)),
            ]);
        });
    }
}
