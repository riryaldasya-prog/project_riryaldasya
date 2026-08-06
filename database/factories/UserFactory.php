<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    protected $model = User::class;
    
    public function definition()
    {
        return [
            'nama' => $this->faker->name(),
            'username' => $this->faker->unique()->userName(),
            'password' => Hash::make('password123'),
            'level' => $this->faker->randomElement(['Admin', 'Teknisi', 'Pimpinan']),
            'status' => $this->faker->randomElement(['Aktif', 'Nonaktif']),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }
}