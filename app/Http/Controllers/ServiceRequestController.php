<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use App\Models\Offer;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        $q = ServiceRequest::withCount('offers')->where('status','open')->orderBy('created_at','desc');

        if ($request->filled('category')) {
            $q->where('category', $request->category);
        }
        $requests = $q->paginate(10);
        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        return view('requests.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'location' => 'nullable|string|max:255',
            'preferred_datetime' => 'nullable|date',
        ]);

        $data['client_id'] = auth()->id();
        ServiceRequest::create($data);

        return redirect()->route('requests.index')->with('success','Request created.');
    }

    public function show(ServiceRequest $request)
    {
        $request->load(['offers.provider', 'client']);
        return view('requests.show', compact('request'));
    }
}