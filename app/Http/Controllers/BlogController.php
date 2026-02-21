<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of blog posts
     */
    public function index(Request $request)
    {
        $locale = app()->getLocale();

        // Get all categories with translations and media
        $allCategories = BlogCategory::with(['translations', 'media'])
            ->orderBy('position')
            ->get();

        // Get categories by type for different sections
        $countries = $allCategories->where('type', BlogCategory::TYPE_COUNTRY);
        $interests = $allCategories->where('type', BlogCategory::TYPE_INTEREST);
        $blogCategories = $allCategories->whereIn('type', [
            BlogCategory::TYPE_GENERAL,
            BlogCategory::TYPE_DESTINATION,
            BlogCategory::TYPE_FOOD_CULTURE,
            BlogCategory::TYPE_ATTRACTION,
            BlogCategory::TYPE_TRAVEL_TIP
        ]);

        // Build posts query
        $query = BlogPost::with(['translations', 'category.translations', 'author', 'media'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        // Filter by category if provided
        if ($request->has('category')) {
            $query->where('category_id', $request->get('category'));
        }

        $posts = $query->latest('published_at')->paginate(12);

        return view('blogs', compact('posts', 'countries', 'interests', 'blogCategories', 'allCategories'));
    }

    /**
     * Display the specified blog post
     */
    public function show($slug)
    {
        $post = BlogPost::with(['translations', 'category.translations', 'author'])
            ->where('status', 'published')
            ->whereHas('translations', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->firstOrFail();

        // Get related posts from the same category
        $relatedPosts = BlogPost::with(['translations', 'category.translations', 'author'])
            ->where('status', 'published')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('blog', compact('post', 'relatedPosts'));
    }

    /**
     * Get blog posts for components (e.g., related blogs section)
     */
    public function getRelatedPosts($categoryId = null, $limit = 4)
    {
        $locale = app()->getLocale();

        $query = BlogPost::with(['translations', 'category.translations', 'author'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return $query->limit($limit)->get();
    }
}
