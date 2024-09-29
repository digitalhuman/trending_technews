<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class Categories extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = ["Innovatie", "Mobiel", "Cybersecurity", "Technologie", "Games"];
        foreach($categories as $category) {
            Category::create([
                "category" => $category
            ]);
        }
    }
}
