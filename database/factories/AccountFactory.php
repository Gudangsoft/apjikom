<?php

namespace Database\Factories;

use App\Facades\Utils;
use App\Models\AccountDetail;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->name(),
            'email'=>fake()->email(),
            'password' => Hash::make('password'),
            'email_verified_at'=>now(),
            'account_id'=>'default',
            'role_id'=>(new Role())->roleId('account'),
            'via'=>'localhost'
        ];
    }

    public function withDetail()
    {
        return $this->state(fn (array $attributes) => [
            'account_id' => AccountDetail::create([
                'kode'=>Utils::codeGenerator('ACC'),
                'alamat'=>fake()->address(),
                'kontak'=>fake()->e164PhoneNumber(),
                'bidang_ilmu'=>'Manajemen informatika',
                'nama_institusi'=>'default',
                'jenis_institusi'=>'default',
                'email_institusi'=>'default'
            ]),
        ]);
    }

    public function uncomplete()
    {
        return $this->state(fn (array $attributes) => [
            'account_id' => null,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
