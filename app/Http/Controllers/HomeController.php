<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\CountryTranslation;
use App\Models\Destination;
use App\Models\TourCategoryTranslation;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Models\Tour;
use App\Models\Testmonial;
use Log;
class HomeController extends Controller
{
    //

    public function index()
    {
        $currnetLocale = app()->getLocale();

        $tourCategories = TourCategoryTranslation::where('locale', $currnetLocale)->pluck('name');

        $tours = Tour::where('featured', true)
            ->where('status', 'published')
            ->with([
                'media',
                'destination.translations' => function ($query) use ($currnetLocale) {
                    $query->where('locale', $currnetLocale);
                },
                'translations' => function ($query) use ($currnetLocale) {
                    $query->where('locale', $currnetLocale);
                }
            ])
            ->get();

        $posts = BlogPost::with(['translations', 'category.translations', 'author', 'media'])
        ->where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now());    
        
        $testimonials = Testmonial::with('media')->where('locale', $currnetLocale)->get();
        $activityCategories = BlogCategory::with(['translations', 'media'])
            ->orderBy('position')
            ->limit(4)
            ->get();
        
        $featuredCountries = Country::with(['media', 'translations' => function ($query) use ($currnetLocale) {
                $query->where('locale', $currnetLocale);
            }])
            ->where('active', true)
            ->orderBy('position')
            ->limit(3)
            ->get();
        
        return view("home", compact('tourCategories', 'tours', 'posts', 'testimonials', 'activityCategories', 'featuredCountries'));
    }
}
