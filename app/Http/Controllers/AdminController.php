<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Review;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(20);
        return view('admin.index', compact('users'));
    }

    public function deactivateUser(User $user)
    {
        $user->is_active = false;
        $user->save();
        return back()->with('success','User deactivated.');
    }

    public function reviews()
    {
        $reviews = Review::with('client','provider','booking')->latest()->paginate(20);
        return view('admin.reviews', compact('reviews'));
    }
}