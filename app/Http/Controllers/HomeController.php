<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Agency::with('rooms')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $agencies = $query->latest()->get();
        $cities = Agency::select('city')->distinct()->orderBy('city')->pluck('city');
        $reviews = Review::with(['user', 'agency'])->latest()->take(6)->get();

        return view('welcome', compact('agencies', 'cities', 'reviews'));
    }

    public function show(Agency $agency)
    {
        $agency->load(['rooms', 'reviews.user']);
        return view('agencies.show', compact('agency'));
    }
}