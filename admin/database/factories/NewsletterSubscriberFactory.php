<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NewsletterSubscriberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'email'             => $this->faker->unique()->safeEmail(),
            'name'              => $this->faker->name(),
            'status'            => 'active',
            'unsubscribe_token' => bin2hex(random_bytes(32)),
        ];
    }

    public function unsubscribed(): static
    {
        return $this->state(['status' => 'unsubscribed', 'unsubscribe_token' => null]);
    }
}