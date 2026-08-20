<?php

namespace Database\Factories;

use App\Models\Parentt;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Parentt>
 */
class ParenttFactory extends Factory
{
    protected $model = Parentt::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'name' => fake()->name(),
        "city" => fake()->city(),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Parentt $parent) {
            Contact::factory()->create([
                'parent_id' => $parent->id,
            ]);
        });
    }
}
