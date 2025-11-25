<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder {
    public function run(){
        Game::create([
            'code' => 'GARENA_FREEFIRE',
            'title' => 'Free Fire',
            'description' => 'Top up diamond Free Fire',
            'denominations' => json_encode([
                ["id" => "50", "price" => 20000],
                ["id" => "105", "price" => 50000]
            ])
        ]);

        Game::create([
            'code' => 'MOBILE_LEGENDS',
            'title' => 'Mobile Legends',
            'description' => 'Top up diamond MLBB',
            'denominations' => json_encode([
                ["id" => "50", "price" => 12000],
                ["id" => "86", "price" => 20000]
            ])
        ]);
    }
}
