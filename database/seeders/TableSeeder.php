<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Table::create([
                'table_number' => 'Tisch ' . $i,
                'capacity' => 4,
                'is_active' => true,
            ]);
        }
    }
}