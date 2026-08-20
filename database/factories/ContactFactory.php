<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Parentt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parent_id' => Parentt::factory(),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}
