<?php

namespace Database\Factories;

use App\Models\Image;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->name(),
            'username' => fake()->userName(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function roleAdmin(){
        return $this->state(fn($attributes)=>[
            'role_id'=>(new Role)->roleId('administrator')
        ]);
    }

    public function super()
    {
        return $this->state(fn($attributes)=>[
            "name"=>"Superuser",
            "username"=>"superuser",
            'role_id'=>(new Role)->roleId('superuser'),
            "password"=>Hash::make('superuser')
        ]);
    }

    public function withImages(int $count=3)
    {
        return $this->afterCreating(function(User $user)use($count){

            Image::factory()->count($count)->create([
                'imageable_id'=>$user->id,
                'imageable_type'=>User::class,
                'upload_by'=>$user->id
            ]);
        });
    }
}
