<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'client') {
            $bookings = $user->bookingsAsClient()->with('provider','request')->latest()->get();
        } else {
            $bookings = $user->bookingsAsProvider()->with('client','request')->latest()->get();
        }

        return view('bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $r, Booking $booking)
    {
        $this->authorizeAction($booking);

        $data = $r->validate(['status' => 'required|string']);
        $booking->update(['status'=>$data['status']]);

        return back()->with('success','Booking status updated.');
    }

    protected function authorizeAction(Booking $booking)
    {
        $id = auth()->id();
        if ($booking->client_id !== $id && $booking->provider_id !== $id) {
            abort(403);
        }
    }
}