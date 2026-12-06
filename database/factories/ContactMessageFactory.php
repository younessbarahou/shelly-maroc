<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => 'contact',
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'city' => fake()->city(),
            'project_type' => null,
            'subject' => fake()->sentence(4),
            'products' => null,
            'message' => fake()->paragraph(),
            'consent' => true,
            'locale' => 'fr',
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ];
    }

    public function quote(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'quote',
            'project_type' => 'home',
            'subject' => null,
        ]);
    }
}
