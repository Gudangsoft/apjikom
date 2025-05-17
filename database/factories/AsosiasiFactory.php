<?php

namespace Database\Factories;

use App\Facades\Utils;
use App\Models\Asosiasi;
use App\Models\TipeAsosiasi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Asosiasi>
 */
class AsosiasiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode'=>Utils::codeGenerator('AS'),
            'nama'=>join(' ',fake()->words(5)),
            'pemilik'=>fake('id')->name(),
            'kontak'=>fake()->e164PhoneNumber(),
            'deskripsi'=>fake()->text(),
            'tipe_asosiasi_id'=>'default'
        ];
    }

    public function withTipe($id=null)
    {
        return $this->state(function($attributes)use($id){
            return [
                'tipe_asosiasi_id'=>$id ?? TipeAsosiasi::factory()->create()->id
            ];
        });
    }

}
