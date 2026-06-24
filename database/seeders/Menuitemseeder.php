<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Margherita Pizza', 'price' => 12.99, 'category' => 'food'],
            ['name' => 'Caesar Salad',      'price' =>  9.49, 'category' => 'food'],
            ['name' => 'Iced Americano',    'price' =>  4.50, 'category' => 'beverage'],
            ['name' => 'Mango Smoothie',    'price' =>  5.99, 'category' => 'beverage'],
            ['name' => 'Truffle Fries',     'price' =>  7.25, 'category' => 'food'],
            ['name' => 'Sriracha Sauce',    'price' =>  1.00, 'category' => 'condiment'],
            ['name' => 'Garlic Aioli',      'price' =>  0.75, 'category' => 'condiment'],
            ['name' => 'Sparkling Water',   'price' =>  2.50, 'category' => 'beverage'],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}