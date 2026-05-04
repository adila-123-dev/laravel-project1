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
         Menu::create([
        'name' => 'Hyderabadi Dum Chicken',
        'category' => 'Indian',
        'description' => 'Slow cooked dum biriyani with basmati rice.',
        'price' => 280,
        'image' => 'mutton.jpg',
        'is_available' => true,
    ]);

    Menu::create([
        'name' => 'Royal Mutton Biriyani',
        'category' => 'Indian',
        'description' => 'Bone-in mutton layered with saffron rice.',
        'price' => 350,
        'image' => 'prawns.jpg',
        'is_available' => true,
    ]);

    Menu::create([
        'name' => 'Italian Prawns Biriyani',
        'category' => 'Italian',
        'description' => 'Prawns layered with saffron rice.',
        'price' => 220,
        'image' => 'prawns.jpg',
        'is_available' => true,
    ]);

    Menu::create([
        'name' => 'Creamy Alfredo Pasta',
        'category' => 'Italian',
        'description' => 'White sauce pasta with parmesan.',
        'price' => 250,
        'image' => 'pizza.jpg',
        'is_available' => true,
    ]);
    }
}
