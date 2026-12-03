<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;

class ProfileSummaryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $bookings = Booking::with(['room.agency'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $reviews = Review::with('agency')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $stats = [
            'total_bookings' => $bookings->count(),
            'pending_bookings' => $bookings->where('payment_status', 'pending')->count(),
            'paid_bookings' => $bookings->where('payment_status', 'paid')->count(),
            'total_spent' => $bookings->where('payment_status', 'paid')->sum('total_price'),
            'total_reviews' => $reviews->count(),
        ];

        return view('customer.profile.index', compact('user', 'bookings', 'reviews', 'stats'));
    }
}