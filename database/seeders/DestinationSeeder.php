<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $destinations = [
            ['name' => 'Řím',          'category' => 'Památky a historie',  'price' => 4500],
            ['name' => 'Budapešť',     'category' => 'Města a kultura',     'price' => 2000],
            ['name' => 'Vídeň',        'category' => 'Architektura a muzea', 'price' => 1500],
            ['name' => 'Vysoké Tatry', 'category' => 'Příroda a turistika', 'price' => 2500],
        ];

        foreach ($destinations as $d) {
            Destination::firstOrCreate(['name' => $d['name']], $d);
        }
    }
}
