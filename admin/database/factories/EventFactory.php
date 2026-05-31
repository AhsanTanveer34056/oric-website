<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => $this->faker->sentence(5),
            'description' => $this->faker->paragraph(),
            'type'        => $this->faker->randomElement(['workshop', 'seminar', 'conference', 'announcement']),
            'event_date'  => $this->faker->dateTimeBetween('+1 week', '+6 months')->format('Y-m-d'),
            'venue'       => $this->faker->city() . ' Convention Center',
            'seats'       => $this->faker->numberBetween(20, 300),
            'status'      => 'upcoming',
        ];
    }

    public function workshop(): static
    {
        return $this->state(['type' => 'workshop']);
    }

    public function seminar(): static
    {
        return $this->state(['type' => 'seminar']);
    }

    public function conference(): static
    {
        return $this->state(['type' => 'conference']);
    }
}