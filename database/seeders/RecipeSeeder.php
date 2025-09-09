<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Recipe;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // pastikan ada minimal 1 user & 1 category
        $user = User::first() ?? User::factory()->create();
        $category = Category::first() ?? Category::create(['name' => 'Masakan Nusantara']);

        $recipes = [
            [
                'title' => 'Nasi Goreng Spesial',
                'description' => 'Nasi goreng dengan bumbu rempah dan telur dadar, cocok untuk sarapan.',
                'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=1974&auto=format&fit=crop',
            ],
            [
                'title' => 'Rendang Padang',
                'description' => 'Rendang daging sapi dengan bumbu santan khas Minangkabau.',
                'image' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1974&auto=format&fit=crop',
            ],
            [
                'title' => 'Spaghetti Aglio e Olio',
                'description' => 'Spaghetti sederhana dengan bawang putih, cabai, dan minyak zaitun.',
                'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=2080&auto=format&fit=crop',
            ],
            [
                'title' => 'Ayam Bakar Madu',
                'description' => 'Ayam bakar dengan bumbu kecap dan madu, manis gurih lezat.',
                'image' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?q=80&w=1887&auto=format&fit=crop',
            ],
        ];

        foreach ($recipes as $recipe) {
            Recipe::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $recipe['title'],
                'slug' => Str::slug($recipe['title']) . '-' . Str::random(5),
                'description' => $recipe['description'],
                'image' => $recipe['image'],
            ]);
        }
    }
}
