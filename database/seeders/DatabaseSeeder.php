<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $categories = \App\Models\Category::factory(5)->create();
        \App\Models\Admin::factory()->create();
        \App\Models\User::factory(10)->create();
        \App\Models\Product::factory(30)->recycle($categories)->create();
    }
}
