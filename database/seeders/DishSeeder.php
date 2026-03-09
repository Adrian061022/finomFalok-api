<?php

namespace Database\Seeders;

use App\Models\Dish;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dish::factory()->create([
            'name' => 'asd',
            'description' => 'sad',
            'category' => 'asd',
            'price' => 100,
          ]);

        // Dish::factory()->count(10)->create();
    }
}
