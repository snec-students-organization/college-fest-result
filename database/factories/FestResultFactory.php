<?php

namespace Database\Factories;

use App\Models\FestResult;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FestResult>
 */
class FestResultFactory extends Factory
{
    protected $model = FestResult::class;

    public function definition(): array
    {
        return [
            'participant_name' => $this->faker->name(),
            'college_name' => $this->faker->company() . ' College',
            'event_name' => $this->faker->randomElement(['Dance', 'Singing', 'Quiz', 'Coding', 'Debate', 'Drama']),
            'position' => $this->faker->numberBetween(1, 5),
            'points' => $this->faker->numberBetween(0, 20),
        ];
    }
}


