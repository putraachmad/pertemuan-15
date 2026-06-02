<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Profile;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Article;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // create admin user
        $admin = User::factory()->create([
            'name' => 'Admin Demo',
            'email' => 'admin@example.test',
            'password' => Hash::make('secret'),
        ]);

        // create profile
        $admin->profile()->create([
            'phone' => '+628123456789',
            'address' => 'Jl. Contoh No.1',
            'bio' => 'Ini bio penulis demo.',
            'website' => 'https://example.test',
        ]);

        // categories
        $category = Category::create(['name' => 'Umum', 'slug' => 'umum']);

        // tags
        $tags = [];
        foreach (['Laravel','PHP','Pendidikan'] as $t) {
            $tags[] = Tag::create(['name' => $t, 'slug' => Str::slug($t)]);
        }

        // create sample image in storage/public/articles
        $imageName = 'demo-sample.png';
        $pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAASsJTYQAAAAASUVORK5CYII=';
        Storage::disk('public')->put('articles/'.$imageName, base64_decode($pngBase64));

        // create article
        $article = Article::create([
            'user_id' => $admin->id,
            'category_id' => $category->id,
            'title' => 'Contoh Berita Demo',
            'slug' => 'contoh-berita-demo-' . time(),
            'excerpt' => 'Ini adalah ringkasan contoh berita untuk demo.',
            'body' => 'Isi berita demo. Lorem ipsum dolor sit amet.',
            'published_at' => now(),
            'image' => $imageName,
        ]);

        // sync tags
        $article->tags()->sync(collect($tags)->pluck('id')->toArray());

        $this->command->info('Demo data created: admin@example.test / secret');
    }
}
