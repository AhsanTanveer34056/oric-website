<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ResearchProject>
 */
class ResearchProjectFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-2 years', '-6 months');
        $end   = fake()->dateTimeBetween($start, '+2 years');

        return [
            'title'          => fake()->sentence(4),
            'pi_name'        => 'Dr. ' . fake()->name(),
            'faculty'        => fake()->randomElement(['Agriculture', 'Science', 'Engineering', 'Veterinary']),
            'funding_source' => fake()->randomElement(['HEC', 'PSF', 'Industry', 'International']),
            'budget'         => fake()->randomFloat(2, 50000, 5000000),
            'start_date'     => $start->format('Y-m-d'),
            'end_date'       => $end->format('Y-m-d'),
            'status'         => fake()->randomElement(['active', 'completed', 'pending']),
            'description'    => fake()->paragraph(),
            'file_path'      => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'active']);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => ['status' => 'completed']);
    }
}