<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PublicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'    => $this->faker->sentence(6),
            'authors'  => $this->faker->name() . ', ' . $this->faker->name(),
            'abstract' => $this->faker->paragraph(3),
            'journal'  => $this->faker->company() . ' Journal',
            'doi'      => '10.' . $this->faker->numberBetween(1000, 9999) . '/' . $this->faker->lexify('??????'),
            'year'     => $this->faker->numberBetween(2015, (int) date('Y')),
            'category' => $this->faker->randomElement(['Research Article', 'Review', 'Conference Paper']),
            'citations' => $this->faker->numberBetween(0, 200),
            'status'   => 'published',
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }

    public function rejected(): static
    {
        return $this->state(['status' => 'rejected']);
    }
}