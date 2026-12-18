<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class HewanFactory extends Factory
{
    public function definition(): array
    {
        $jenis = fake()->randomElement(['Kucing', 'Anjing', 'Kelinci', 'Burung', 'Hamster']);
        $ras = [
            'Kucing' => ['Persia', 'Anggora', 'Domestik', 'Maine Coon'],
            'Anjing' => ['Golden Retriever', 'Husky', 'Pomeranian', 'Kampung'],
            'Kelinci' => ['Holland Lop', 'Anggora', 'Rex'],
            'Burung' => ['Lovebird', 'Kenari', 'Parkit'],
            'Hamster' => ['Syrian', 'Winter White'],
        ][$jenis];

        return [
            'user_id' => User::factory(),
            'nama' => fake()->randomElement(['Mochi', 'Bobby', 'Kiko', 'Luna', 'Oyen', 'Choco', 'Milo', 'Nala', 'Coco', 'Bella', 'Simba', 'Poppy']),
            'jenis' => $jenis,
            'ras' => fake()->randomElement($ras),
            'jenis_kelamin' => fake()->randomElement(['jantan', 'betina']),
            'tanggal_lahir' => fake()->dateTimeBetween('-5 years', '-2 months'),
            'berat' => fake()->randomFloat(2, 0.2, 30),
            'vaksin_berikutnya' => fake()->dateTimeBetween('-1 month', '+3 months'),
            'catatan' => fake()->boolean(60) ? fake()->sentence(10) : null,
        ];
    }
}
