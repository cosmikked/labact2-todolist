<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\TaskList;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(5)->create()->each(function (User $user) {
            TaskList::factory(5)->create(['user_id' => $user->id])->each(function (TaskList $taskList) use ($user) {
                Task::factory(5)->create([
                    'user_id' => $user->id,
                    'task_list_id' => $taskList->id,
                ]);
            });
        });
    }
}
