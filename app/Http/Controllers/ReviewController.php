<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Booking;
use App\Models\User;

class ReviewController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'booking_id' => 'required|exists:bookings,booking_id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $booking = Booking::findOrFail($data['booking_id']);
        if ($booking->client_id !== auth()->id()) {
            abort(403);
        }

        $review = Review::create([
            'booking_id' => $booking->booking_id,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'client_id' => auth()->id(),
            'provider_id' => $booking->provider_id,
        ]);

        // update provider average rating (simple recalculation)
        $provider = User::find($booking->provider_id);
        $avg = \App\Models\Review::where('provider_id', $provider->user_id)->avg('rating');
        $provider->avg_rating = $avg;
        $provider->save();

        return back()->with('success','Review submitted.');
    }
}