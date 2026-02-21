{{--
Example Usage: Dynamic Blog Section Component

This component can be used anywhere in your views to display blog posts.
It accepts the following props:

- posts: Collection of BlogPost models (required)
- title: Section heading (optional, default: "Related Blogs")
- description: Section description (optional)
--}}

{{-- Basic usage with posts from controller --}}
<x-blog-section :posts="$posts" />

{{-- Custom title and description --}}
<x-blog-section :posts="$posts" title="Latest Travel Stories"
    description="Discover amazing destinations and travel tips from our experts" />

{{-- Usage in tour show page with related blog posts --}}
<x-blog-section :posts="$relatedBlogs" title="Related Travel Guides" description="Learn more about this destination" />

{{--
In your controller, fetch posts like this:

$posts = BlogPost::with(['translations', 'category.translations', 'author'])
->where('status', 'published')
->whereNotNull('published_at')
->where('published_at', '<=', now()) ->latest('published_at')
    ->limit(4)
    ->get();

    Then pass them to your view:

    return view('your-view', compact('posts'));
    --}}