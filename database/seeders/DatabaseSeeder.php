<?php

namespace Database\Seeders;

use App\Models\Goal;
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
        $goals = [
            ['title' => 'Passagens da lua de mel', 'description' => 'Para a gente conseguir chegar lá.', 'target_cents' => 600000],
            ['title' => 'Pousada', 'description' => 'Algumas noites com vista e café da manhã sem pressa.', 'target_cents' => 300000],
            ['title' => 'Um jantar especial', 'description' => 'Aquele restaurante que a gente sempre adia.', 'target_cents' => 80000],
            ['title' => 'Passeio de barco', 'description' => 'Uma tarde inteira na água.', 'target_cents' => 60000],
        ];

        foreach ($goals as $position => $goal) {
            Goal::create([...$goal, 'position' => $position]);
        }
    }
}
