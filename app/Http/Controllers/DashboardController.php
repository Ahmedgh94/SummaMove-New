<?php

namespace App\Http\Controllers;

use App\Models\Oefening;
use App\Models\Prestatie;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'users_count' => User::count(), // Community stat
            'exercises_count' => Oefening::count(), // Available exercises
            'performances_count' => Prestatie::where('User_id', $user->id)->count(), // Your specific count
            'recent_performances' => Prestatie::with(['oefening'])
                ->where('User_id', $user->id) // Only yours
                ->latest('id')
                ->take(5)
                ->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}
