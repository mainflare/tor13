<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TripForm;
use App\Models\User;
use App\Mail\TourBookingMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class TripFormController extends Controller
{
    /**
     * Get tours for the form dropdown
     */
    public function getTours(Request $request)
    {
        $locale = $request->route('locale') ?? app()->getLocale();

        $tours = Tour::with([
            'translations' => function ($query) use ($locale) {
                $query->where('locale', $locale);
            }
        ])
            ->where('status', 'published')
            ->get()
            ->map(function ($tour) {
                $translation = $tour->translations->first();
                return [
                    'id' => $tour->id,
                    'title' => $translation ? $translation->title : 'Untitled Tour',
                ];
            });

        return response()->json($tours);
    }

    /**
     * Get countries for the nationality dropdown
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
     * Store a new trip form submission
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tour_id' => 'required|exists:tours,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nationality' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'noOfAdults' => 'required|integer|min:1',
            'noOfChildren' => 'nullable|integer|min:0',
            'noOfInfants' => 'nullable|integer|min:0',
            'message' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $tripForm = TripForm::create([
                'tour_id' => $request->tour_id,
                'name' => $request->name,
                'email' => $request->email,
                'nationality' => $request->nationality,
                'phone' => $request->phone,
                'noOfAdults' => $request->noOfAdults ?? 1,
                'noOfChildren' => $request->noOfChildren ?? 0,
                'noOfInfants' => $request->noOfInfants ?? 0,
                'message' => $request->message,
            ]);

            // Send email to admins
            $admins = User::whereIn('role_id', [1, 2])->get();
            if ($admins->count() > 0) {
                Mail::to($admins)->send(new TourBookingMail($tripForm));
            }

            // Store submission data in session for confirmation page
            session()->flash('submission_data', [
                'name' => $tripForm->name,
                'email' => $tripForm->email,
                'submission_date' => $tripForm->created_at->format('M d, Y'),
            ]);

            $locale = $request->route('locale') ?? app()->getLocale();

            return response()->json([
                'success' => true,
                'message' => 'Your inquiry has been submitted successfully. We will contact you soon!',
                'redirect_url' => url("/{$locale}/confirmation"),
                'data' => $tripForm
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while submitting your inquiry. Please try again.'
            ], 500);
        }
    }
}
