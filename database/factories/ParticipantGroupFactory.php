<?php

namespace Database\Factories;

use App\Models\ParticipantGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ParticipantGroup>
 */
class ParticipantGroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Kelompok '.fake()->unique()->bothify('????-####'),
            'description' => 'Bertumbuh bersama dalam Injil.',
        ];
    }
}
