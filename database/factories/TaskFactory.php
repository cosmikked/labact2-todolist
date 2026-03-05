<?php

namespace Database\Factories;

use App\Models\TaskList;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(4),
            'status' => fake()->randomElement(['todo', 'inprogress', 'completed']),
            'deadline' => fake()->dateTimeBetween('now', '+1 year'),
            'notes' => fake()->paragraph(),
            'user_id' => User::factory(),
            'task_list_id' => TaskList::factory(),
        ];
    }
}
