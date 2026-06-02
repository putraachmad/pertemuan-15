<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Article;

class DemoVerify extends Command
{
    protected $signature = 'demo:verify';
    protected $description = 'Verify demo seed data and assets';

    public function handle()
    {
        $this->info('Verifying demo data...');

        $users = User::count();
        $categories = Category::count();
        $tags = Tag::count();
        $articles = Article::count();

        $this->info("Users: $users");
        $this->info("Categories: $categories");
        $this->info("Tags: $tags");
        $this->info("Articles: $articles");

        $article = Article::latest()->first();
        if ($article) {
            $this->info('Latest article: ' . $article->title);
            $this->info('Tags count: ' . $article->tags->count());
            if ($article->image) {
                $exists = Storage::disk('public')->exists('articles/' . $article->image);
                $this->info('Image file exists: ' . ($exists ? 'yes' : 'no'));
            } else {
                $this->info('No image set on article');
            }
        }

        $this->info('Verification complete.');

        return 0;
    }
}
