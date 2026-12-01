<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public function definition(): array
    {
        $nim = '1202'.fake()->unique()->numerify('######');

        return [
            'nama' => fake()->name(),
            'email' => $nim.'@student.telkomuniversity.ac.id',
            'peran' => 'mahasiswa',
            'nim' => $nim,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'email' => fake()->unique()->userName().'@telkomuniversity.ac.id',
            'peran' => 'admin',
            'nim' => null,
            'password' => Hash::make('password'),
        ]);
    }
}
