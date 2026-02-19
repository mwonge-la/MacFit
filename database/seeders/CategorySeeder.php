<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
        'name' => 'Admin',
        'description' => 'System administrator'
    ]);
     Category::create([
        'name' => 'Trainer',
        'description' => 'Gym trainer'
    ]);
    Category::create([
        'name' => 'Member',
        'description' => 'Registered gym member'
    ]);

    // $this->call([
    //     RoleSeeder::class,
    //     CategorySeeder::class,
    // ]);


    }
}
