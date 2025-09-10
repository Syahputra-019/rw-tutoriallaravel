<?php

namespace Database\Factories;

use App\Models\Berita;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Berita>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Berita::class;

    public function definition(): array
    {
        return [
            // membuat judul berita
            'judul' => $this->faker->sentence(),
            // membuat isi berita
            'isi' => $this->faker->paragraph(),
            // membuat tanggal berita (tahun ini)
            'tanggal_berita' => $this->faker->dateTimeThisYear(),
        ];
    }
}
