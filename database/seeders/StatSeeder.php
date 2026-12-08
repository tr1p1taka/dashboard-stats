<?php

namespace Database\Seeders;

use App\Models\Stat;
use Illuminate\Database\Seeder;

class StatSeeder extends Seeder
{
    public function run(): void
    {
        Stat::create(['label' => 'Visiteurs', 'value' => 1250]);
        Stat::create(['label' => 'Inscriptions', 'value' => 87]);
        Stat::create(['label' => 'Commandes', 'value' => 34]);
    }
}