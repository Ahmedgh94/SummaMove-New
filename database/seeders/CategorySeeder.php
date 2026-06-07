<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Cardio', 'description' => 'Activities that increase your heart rate.'],
            ['name' => 'Kracht', 'description' => 'Strength training exercises.'],
            ['name' => 'Flexibiliteit', 'description' => 'Exercises to improve range of motion.'],
            ['name' => 'Balans', 'description' => 'Exercises to improve stability.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
