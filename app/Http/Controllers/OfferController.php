<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use App\Models\Booking;
use App\Models\ServiceRequest;
use App\Models\Notification;

class OfferController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'request_id' => 'required|exists:service_requests,request_id',
            'message' => 'nullable|string',
            'proposed_datetime' => 'nullable|date',
        ]);

        $data['provider_id'] = auth()->id();
        $offer = Offer::create($data);

        // notify client
        $req = ServiceRequest::find($data['request_id']);
        Notification::create([
            'user_id' => $req->client_id,
            'type' => 'offer',
            'content' => 'New offer for your request: ' . substr($req->title,0,80)
        ]);

        return back()->with('success','Offer sent.');
    }

    public function accept(Offer $offer)
    {
        $user = auth()->user();
        if ($user->user_id !== $offer->request->client_id) {
            abort(403);
        }

        $offer->status = 'accepted';
        $offer->save();

        // create booking
        $booking = Booking::create([
            'request_id' => $offer->request_id,
            'client_id' => $offer->request->client_id,
            'provider_id' => $offer->provider_id,
            'start_datetime' => $offer->proposed_datetime ?? now(),
            'status' => 'scheduled'
        ]);

        // notify provider
        \App\Models\Notification::create([
            'user_id' => $offer->provider_id,
            'type' => 'booking',
            'content' => 'Your offer was accepted. Booking #' . $booking->booking_id
        ]);

        return redirect()->route('bookings.index')->with('success','Booking created.');
    }
}