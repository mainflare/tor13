<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Destination;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ToursController extends Controller
{
    public function index(Request $request)
    {
        $currentLocale = app()->getLocale();

        // Get filter parameters
        $countryFilter = $request->get('country');
        $destinationFilter = $request->get('destination');
        $categoryFilter = $request->get('category');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');
        $minDuration = $request->get('min_duration');
        $maxDuration = $request->get('max_duration');
        $sortBy = $request->get('sort_by', 'recommended');

        // Build tours query
        $toursQuery = Tour::query()
            ->where('status', 'published')
            ->with([
                'media',
                'destination.translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
                'destination.country.translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
                'category.translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
            ]);

        // Apply filters
        if ($countryFilter) {
            $toursQuery->whereHas('destination.country.translations', function ($query) use ($countryFilter, $currentLocale) {
                $query->where('locale', $currentLocale)
                    ->where('name', 'LIKE', '%'.$countryFilter.'%');
            });
        }

        if ($destinationFilter) {
            $toursQuery->whereHas('destination.translations', function ($query) use ($destinationFilter, $currentLocale) {
                $query->where('locale', $currentLocale)
                    ->where('name', 'LIKE', '%'.$destinationFilter.'%');
            });
        }

        if ($categoryFilter) {
            $toursQuery->whereHas('category.translations', function ($query) use ($categoryFilter, $currentLocale) {
                $query->where('locale', $currentLocale)
                    ->where('name', 'LIKE', '%'.$categoryFilter.'%');
            });
        }

        if ($minPrice) {
            $toursQuery->where('base_price_usd', '>=', $minPrice);
        }

        if ($maxPrice) {
            $toursQuery->where('base_price_usd', '<=', $maxPrice);
        }

        if ($minDuration) {
            $toursQuery->where('duration_days', '>=', $minDuration);
        }

        if ($maxDuration) {
            $toursQuery->where('duration_days', '<=', $maxDuration);
        }

        // Apply sorting
        switch ($sortBy) {
            case 'price-low':
                $toursQuery->orderBy('base_price_usd', 'asc');
                break;
            case 'price-high':
                $toursQuery->orderBy('base_price_usd', 'desc');
                break;
            case 'duration':
                $toursQuery->orderBy('duration_days', 'asc');
                break;
            case 'rating':
                $toursQuery->orderBy('avg_rating', 'desc');
                break;
            case 'recommended':
            default:
                $toursQuery->orderBy('featured', 'desc')
                    ->orderBy('avg_rating', 'desc');
                break;
        }

        // Paginate results
        $tours = $toursQuery->paginate(12);

        // Get filter options for sidebar
        $countries = Country::with([
            'translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
        ])->where('active', true)->get();

        $destinations = Destination::with([
            'translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
        ])->get();

        $categories = TourCategory::with([
            'translations' => function ($query) use ($currentLocale) {
                $query->where('locale', $currentLocale);
            },
        ])->get();

        // Get price range for the slider
        $priceRange = Tour::where('status', 'published')->selectRaw('MIN(base_price_usd) as min_price, MAX(base_price_usd) as max_price')->first();

        // Get duration range
        $durationRange = Tour::where('status', 'published')->selectRaw('MIN(duration_days) as min_duration, MAX(duration_days) as max_duration')->first();

        Log::info('Tours loaded for locale: '.$currentLocale.' - Count: '.$tours->total());

        // Get data for discover section
        $topRatedTours = Tour::where('status', 'published')
            ->with([
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
            ])
            ->orderBy('avg_rating', 'desc')
            ->limit(6)
            ->get();

        $travelStyles = TourCategory::whereNull('parent_id')
            ->with([
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
            ])
            ->orderBy('position')
            ->limit(6)
            ->get();

        $popularDestinations = Destination::select('destinations.*')
            ->selectRaw('COUNT(tours.id) as tours_count')
            ->join('tours', 'destinations.id', '=', 'tours.destination_id')
            ->where('tours.status', 'published')
            ->with([
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
            ])
            ->groupBy('destinations.id')
            ->havingRaw('COUNT(tours.id) > 0')
            ->orderByRaw('COUNT(tours.id) DESC')
            ->limit(6)
            ->get();

        return view('tours', compact(
            'tours',
            'countries',
            'destinations',
            'categories',
            'priceRange',
            'durationRange',
            'countryFilter',
            'destinationFilter',
            'categoryFilter',
            'minPrice',
            'maxPrice',
            'minDuration',
            'maxDuration',
            'sortBy',
            'topRatedTours',
            'travelStyles',
            'popularDestinations'
        ));
    }

    public function show($slug)
    {
        $currentLocale = app()->getLocale();

        $tour = Tour::whereHas('translations', function ($query) use ($slug, $currentLocale) {
            $query->where('slug', $slug)->where('locale', $currentLocale);
        })
            ->where('status', 'published')
            ->with([
                'media',
                'destination.translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
                'destination.country.translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
                'category.translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
                'itineraries' => function ($query) {
                    $query->orderBy('day_number');
                },
                'extras',
                'tags',
            ])
            ->firstOrFail();

        // Get related tours (same category or destination)
        $relatedTours = Tour::where('status', 'published')
            ->where('id', '!=', $tour->id)
            ->where(function ($query) use ($tour) {
                $query->where('category_id', $tour->category_id)
                    ->orWhere('destination_id', $tour->destination_id);
            })
            ->with([
                'media',
                'destination.translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                },
            ])
            ->orderBy('featured', 'desc')
            ->orderBy('avg_rating', 'desc')
            ->limit(4)
            ->get();

        // Get reviews for this tour
        $reviews = Review::where('tour_id', $tour->id)
            ->where('approved', true)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('tour-single', compact('tour', 'relatedTours', 'reviews'));
    }
}
