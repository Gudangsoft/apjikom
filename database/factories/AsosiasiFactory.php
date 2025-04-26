<?php

namespace Database\Factories;

use App\Facades\Utils;
use App\Models\Asosiasi;
use App\Models\TipeAsosiasi;
use App\Models\User;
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
            'kode'=>(new Asosiasi())->generateCode(),
            'nama'=>join(' ',fake()->words(5)),
            'pemilik'=>fake('id')->name(),
            'kontak'=>fake()->e164PhoneNumber(),
            'deskripsi'=>fake()->text(),
            'created_by'=>User::factory()->roleAdmin()->create()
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

    public function formatForm() : array
    {
        return Utils::arrayReplaceKey($this->afterMaking(fn($d)=>$d)->raw(),'tipe_asosiasi_id','tipe_asosiasi');
    }


}
