<?php

namespace App\Http\View\Composers;

use App\Models\Country;
use Illuminate\View\View;
use App\Models\Testmonial;
class CountryComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $currentLocale = app()->getLocale();

        if ($currentLocale == "en") {
            $countries = Country::with('media')->get();
        } else {
            $countries = Country::with([
                'media',
                'translations' => function ($query) use ($currentLocale) {
                    $query->where('locale', $currentLocale);
                }
            ])->get();
        }

        $countryNames = $countries->map(function ($country) {
            return $country->translated_name;
        });
        $testimonials = Testmonial::with('media')->where('locale', $currentLocale)->get();
        $view->with([
            'countries' => $countries,
            'countryNames' => $countryNames,
            'testimonials' => $testimonials
        ]);
    }
}