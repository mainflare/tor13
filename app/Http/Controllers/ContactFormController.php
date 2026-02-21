<?php

namespace App\Http\Controllers;

use App\Models\ContactForm;
use App\Models\User;
use App\Mail\ContactInquiryMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactFormController extends Controller
{
    /**
     * Show the contact form page
     */
    public function index(Request $request)
    {
        $locale = $request->route('locale') ?? app()->getLocale();
        return view('contact-us', compact('locale'));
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
     * Store a new contact form submission
     */
    public function store(Request $request)
    {
        // Build validation rules
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nationality' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'arrival_date' => 'nullable|date',
            'departure_date' => 'nullable|date',
            'noOfAdults' => 'required|integer|min:1',
            'noOfChildren' => 'nullable|integer|min:0',
            'noOfInfants' => 'nullable|integer|min:0',
            'destination' => 'nullable|string|max:255',
            'flight_offer' => 'nullable|boolean',
            'message' => 'nullable|string|max:2000',
        ];

        // Only validate departure_date against arrival_date if BOTH are provided
        if ($request->filled('arrival_date') && $request->filled('departure_date')) {
            $rules['departure_date'] = 'nullable|date|before_or_equal:arrival_date';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $contactForm = ContactForm::create([
                'name' => $request->name,
                'email' => $request->email,
                'nationality' => $request->nationality,
                'phone' => $request->phone,
                'arrival_date' => $request->arrival_date,
                'departure_date' => $request->departure_date,
                'noOfAdults' => $request->noOfAdults ?? 2,
                'noOfChildren' => $request->noOfChildren ?? 0,
                'noOfInfants' => $request->noOfInfants ?? 0,
                'destination' => $request->destination,
                'flight_offer' => $request->flight_offer ?? false,
                'message' => $request->message,
            ]);

            // Send email to admins
            $admins = User::whereIn('role_id', [1, 2])->get();
            if ($admins->count() > 0) {
                Mail::to($admins)->send(new ContactInquiryMail($contactForm));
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
                'message' => 'Your inquiry has been submitted successfully. We will contact you soon!',
                'redirect_url' => url("/{$locale}/confirmation"),
                'data' => $contactForm
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while submitting your inquiry. Please try again.'
            ], 500);
        }
    }
}
