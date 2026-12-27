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
            ['title' => 'Café da manhã do dia seguinte', 'description' => 'Pão na chapa, café forte e silêncio.', 'target_cents' => 8000],
            ['title' => 'Uma garrafa de vinho', 'description' => 'Para brindar com calma quando a casa esvaziar.', 'target_cents' => 12000],
            ['title' => 'Kit ressaca de sábado', 'description' => 'Água de coco, Engov e muita paciência.', 'target_cents' => 6000],
            ['title' => 'Pizza de domingo', 'description' => 'Ninguém vai cozinhar depois desse fim de semana.', 'target_cents' => 9000],
            ['title' => 'Gasolina até o lago', 'description' => 'Ida, volta e a terceira ida porque esquecemos algo.', 'target_cents' => 15000],
            ['title' => 'Uma planta nova pra casa', 'description' => 'Prometemos regar. Pelo menos no começo.', 'target_cents' => 7000],
            ['title' => 'Manta pro sofá', 'description' => 'Para as noites de filme que vamos dormir no meio.', 'target_cents' => 18000],
            ['title' => 'Um jantar a dois', 'description' => 'Aquele restaurante que a gente sempre adia.', 'target_cents' => 30000],
            ['title' => 'Ingressos para um show', 'description' => 'Para cantar errado e bem alto, juntos.', 'target_cents' => 80000],
            ['title' => 'Uma noite numa pousada', 'description' => 'Sem despertador e com café da manhã incluso.', 'target_cents' => 60000],
            ['title' => 'Fim de semana na serra', 'description' => 'Fondue, lareira e celular no modo avião.', 'target_cents' => 150000],
            ['title' => 'Fim de semana na praia', 'description' => 'Pé na areia e nenhuma mensagem respondida.', 'target_cents' => 200000],
            ['title' => 'Lua de mel (um dia)', 'description' => 'Ainda sem destino, mas com muita vontade.', 'target_cents' => 600000],
        ];

        foreach ($goals as $position => $goal) {
            Goal::create([...$goal, 'position' => $position]);
        }
    }
}
