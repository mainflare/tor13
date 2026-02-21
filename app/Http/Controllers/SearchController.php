<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q', '');
        $currentLocale = app()->getLocale();

        // If no query, return empty results
        if (empty(trim($query))) {
            return view('search.results', [
                'query' => $query,
                'tours' => collect(),
                'blogs' => collect(),
                'totalResults' => 0
            ]);
        }

        Log::info('Search query: ' . $query . ' for locale: ' . $currentLocale);

        // Split query into keywords (words with 2+ characters)
        $keywords = collect(explode(' ', $query))
            ->map(fn($word) => trim($word))
            ->filter(fn($word) => strlen($word) >= 2)
            ->values()
            ->all();

        // If no valid keywords, use the original query
        if (empty($keywords)) {
            $keywords = [$query];
        }

        // Search Tours
        $tours = Tour::where('status', 'published')
            ->with([
                'media',
                'destination.translations' => function ($q) use ($currentLocale) {
                    $q->where('locale', $currentLocale);
                },
                'translations' => function ($q) use ($currentLocale) {
                    $q->where('locale', $currentLocale);
                }
            ])
            ->where(function ($mainQuery) use ($keywords, $currentLocale) {
                $mainQuery->whereHas('translations', function ($q) use ($keywords, $currentLocale) {
                    $q->where('locale', $currentLocale)
                        ->where(function ($subQuery) use ($keywords) {
                            foreach ($keywords as $keyword) {
                                $subQuery->where(function ($keywordQuery) use ($keyword) {
                                    $keywordQuery->where('title', 'LIKE', "%{$keyword}%")
                                        ->orWhere('short_description', 'LIKE', "%{$keyword}%")
                                        ->orWhere('long_description', 'LIKE', "%{$keyword}%")
                                        ->orWhere('highlights', 'LIKE', "%{$keyword}%");
                                });
                            }
                        });
                })
                ->orWhereHas('destination.translations', function ($q) use ($keywords, $currentLocale) {
                    $q->where('locale', $currentLocale)
                        ->where(function ($subQuery) use ($keywords) {
                            foreach ($keywords as $keyword) {
                                $subQuery->orWhere('name', 'LIKE', "%{$keyword}%");
                            }
                        });
                });
            })
            ->get();

        // Search Blog Posts
        $blogs = BlogPost::where('status', 'published')
            ->with([
                'media',
                'category.translations' => function ($q) use ($currentLocale) {
                    $q->where('locale', $currentLocale);
                },
                'translations' => function ($q) use ($currentLocale) {
                    $q->where('locale', $currentLocale);
                },
                'author'
            ])
            ->where(function ($mainQuery) use ($keywords, $currentLocale) {
                $mainQuery->whereHas('translations', function ($q) use ($keywords, $currentLocale) {
                    $q->where('locale', $currentLocale)
                        ->where(function ($subQuery) use ($keywords) {
                            foreach ($keywords as $keyword) {
                                $subQuery->where(function ($keywordQuery) use ($keyword) {
                                    $keywordQuery->where('title', 'LIKE', "%{$keyword}%")
                                        ->orWhere('excerpt', 'LIKE', "%{$keyword}%")
                                        ->orWhere('content', 'LIKE', "%{$keyword}%");
                                });
                            }
                        });
                })
                ->orWhereHas('category.translations', function ($q) use ($keywords, $currentLocale) {
                    $q->where('locale', $currentLocale)
                        ->where(function ($subQuery) use ($keywords) {
                            foreach ($keywords as $keyword) {
                                $subQuery->orWhere('name', 'LIKE', "%{$keyword}%");
                            }
                        });
                });
            })
            ->get();

        $totalResults = $tours->count() + $blogs->count();

        Log::info('Search results - Tours: ' . $tours->count() . ', Blogs: ' . $blogs->count());

        return view('results', [
            'query' => $query,
            'tours' => $tours,
            'blogs' => $blogs,
            'totalResults' => $totalResults
        ]);
    }
}
