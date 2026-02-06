<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test user',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $categories = [
            'Technology',
            'Health',
            'Science',
            'Sports',
            'Politics',
            'Entertainment',
        ];

        foreach ($categories as $category){
            Category::create([
                'name' => $category,
            ]);
        }
        //Creating 100 posts to the database
        Post::factory(100)->create();

        //This is the way to call other seeder.php from seeders/
        // $this->call([
        //     PostSeeder::class,
        // ]);
    }
}
