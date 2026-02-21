<?php

namespace App\View\Composers;

use App\Models\BlogPost;
use Illuminate\View\View;

class BlogComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $locale = app()->getLocale();

        $relatedBlogs = BlogPost::with(['translations', 'category.translations', 'author'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(4)
            ->get();

        $view->with('relatedBlogs', $relatedBlogs);
    }
}
