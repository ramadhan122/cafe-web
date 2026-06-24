<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::insert([
            [
                'name' => 'Americano',
                'price' => 20000,
            ],
            [
                'name' => 'late',
                'price' => '25000',
            ],
            [
                'name' => 'cappucino',
                'price' => '28000',
            ],
        ]);
    }
}
