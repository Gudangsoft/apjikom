<?php

namespace Database\Factories;

use App\Facades\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Sempro>
 */
class SemproFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $defaultid = Str::ulid();

        return [
            'kode'=>Utils::codeGenerator('SM'),
            'judul'=>fake()->sentence(),
            'asosiasi_id'=>$defaultid,
            'jenis'=>1,
            'tgl_buka'=>$this->faker->dateTimeBetween('now','+1 month')->format('d-m-Y'),
            'tgl_selesai'=>$this->faker->dateTimeBetween('now','+1 month')->format('d-m-Y')
        ];
    }
}
