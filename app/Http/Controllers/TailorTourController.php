<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\TripForm;
use App\Models\User;
use App\Mail\TailorTourInquiryMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class TailorTourController extends Controller
{
    /**
     * Show the tailor tour page
     */
    public function index(Request $request)
    {
        $locale = $request->route('locale') ?? app()->getLocale();

        // Get all active countries/destinations for the destination grid
        $destinations = Country::where('active', true)
            ->orderBy('position')
            ->get()
            ->map(function ($country) use ($locale) {
                // Get translated name
                $translation = $country->translations()
                    ->where('locale', $locale)
                    ->first();

                return (object) [
                    'slug' => strtolower(str_replace(' ', '-', $country->name)),
                    'name' => $translation ? $translation->name : $country->name,
                    'featured_image' => $country->image_url ?? null,
                ];
            });

        // Get query params to pass to the view
        $queryParams = [
            'destination' => $request->query('destination'),
            'date' => $request->query('date'),
        ];

        return view('tailor-tour', compact('locale', 'destinations', 'queryParams'));
    }

    /**
     * Get countries for the nationality and phone code dropdowns (API endpoint)
     */
    public function getCountries(Request $request)
    {
        // Load countries from the countries.php file
        $countries = require base_path('countries.php');

        // Map to the format needed by the frontend
        $formattedCountries = array_map(function ($country) {
            return [
                'code' => $country['code'],
                'name' => $country['name'],
                'phone_code' => $country['dial_code'],
                'flag' => $country['flag'] ?? '',
            ];
        }, $countries);

        return response()->json($formattedCountries);
    }

    /**
     * Handle the tailor tour form submission (AJAX)
     */
    public function submit(Request $request)
    {
        // Build validation rules
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nationality' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'from_date' => 'required|date|after_or_equal:today',
            'to_date' => 'required|date|after:from_date',
            'noOfAdults' => 'required|integer|min:1',
            'noOfChildren' => 'nullable|integer|min:0',
            'noOfInfants' => 'nullable|integer|min:0',
            'budget' => 'nullable|string|max:50',
            'flight_offer' => 'nullable|boolean',
            'additional_info' => 'nullable|string|max:2000',
            'destinations' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $contactForm = TripForm::create([
                'name' => $request->name,
                'email' => $request->email,
                'nationality' => $request->nationality,
                'phone' => $request->phone,
                'arrival_date' => $request->from_date,
                'departure_date' => $request->to_date,
                'noOfAdults' => $request->noOfAdults ?? 2,
                'noOfChildren' => $request->noOfChildren ?? 0,
                'noOfInfants' => $request->noOfInfants ?? 0,
                'destination' => $request->destinations,
                'flight_offer' => $request->flight_offer ?? false,
                'message' => $request->additional_info."\n\nBudget: ".($request->budget ?? 'Not specified'),
            ]);

            // Send email to admins
            $admins = User::whereIn('role_id', [1, 2])->get();
            if ($admins->count() > 0) {
                Mail::to($admins)->send(new TailorTourInquiryMail($contactForm));
            }

            // Store submission data in session for confirmation page
            session()->flash('submission_data', [
                'name' => $contactForm->name,
                'email' => $contactForm->email,
                'submission_date' => $contactForm->created_at->format('M d, Y'),
            ]);

            $locale = $request->route('locale') ?? app()->getLocale();

            return response()->json([
                'success' => true,
                'message' => 'Your custom tour request has been submitted successfully. We will contact you soon!',
                'redirect_url' => url("/{$locale}/confirmation"),
                'data' => $contactForm,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while submitting your request. Please try again.',
            ], 500);
        }
    }
}
