<?php

namespace Database\Factories;

use App\Models\Hewan;
use Illuminate\Database\Eloquent\Factories\Factory;

class RiwayatFactory extends Factory
{
    public function definition(): array
    {
        $tanggal = fake()->dateTimeBetween('-1 year', '-1 day');

        return [
            'hewan_id' => Hewan::factory(),
            'jenis' => fake()->randomElement(['vaksin', 'periksa', 'obat', 'grooming']),
            'tanggal' => $tanggal,
            'klinik' => fake()->randomElement(['Klinik Hewan Sehat', 'Vet Care Banda Aceh', 'Pet Center Aceh', 'Klinik Satwa Ceria']),
            'biaya' => fake()->randomElement([50000, 75000, 150000, 200000, 350000]),
            'catatan' => fake()->boolean(60) ? fake()->sentence(8) : null,
            'tanggal_berikutnya' => null,
        ];
    }
}
