<?php

namespace Database\Factories;

use App\Facades\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Peserta>
 */
class PesertaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode'=>Utils::codeGenerator('PA'),
            'account_id'=>'default',
            'sempro_id'=>'default',
            'is_member'=>true,
            'amount'=>1,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_at' => now(),
            'payment_validate_at'=>now(),
            'approve_by'=>'default'
        ]);
    }


}
