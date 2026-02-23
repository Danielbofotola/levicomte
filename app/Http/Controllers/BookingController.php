<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Mail\BookingReceived;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    

    public function form()
    {
        // Return the booking creation view.
        return view('index');
    }

    /**
     * Store a newly created booking.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'date' => ['required', 'date'],
            'heure_debut' => ['required', 'date_format:H:i'],
            'heure_fin' => ['required', 'date_format:H:i'],
            'parcours' => ['required', Rule::in(['journee', 'multi'])],
            'adults' => ['nullable', 'integer', 'min:0'],
            'nb_jours' => ['nullable', 'integer', 'min:1'],
            'total_price' => ['required', 'numeric'],
        ]);

        $booking = Booking::create($data);

        // send notification email to admin (mail.from.address)
        try {
            $admin = config('mail.from.address');
            if ($admin) {
                Mail::to($admin)->send(new BookingReceived($booking));
            }
        } catch (\Exception $e) {
            // swallow mail exceptions for now; you may log this
        }

        return response()->json($booking, 201);
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking): JsonResponse
    {
        return response()->json($booking);
    }

    /**
     * Update the specified booking.
     */
    public function update(Request $request, Booking $booking): JsonResponse
    {
        $data = $request->validate([
            'fullname' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'string', 'max:50'],
            'date' => ['sometimes', 'date'],
            'heure_debut' => ['sometimes', 'date_format:H:i'],
            'heure_fin' => ['sometimes', 'date_format:H:i'],
            'parcours' => ['sometimes', Rule::in(['journee', 'multi'])],
            'adults' => ['sometimes', 'integer', 'min:0'],
            'nb_jours' => ['sometimes', 'integer', 'min:1'],
            'total_price' => ['sometimes', 'numeric'],
        ]);

        $booking->update($data);

        return response()->json($booking);
    }

    /**
     * Remove the specified booking.
     */
    public function destroy(Booking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json(null, 204);
    }
}
