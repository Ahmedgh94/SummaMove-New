<?php

namespace App\Http\Controllers;

use App\Models\Prestatie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrestatieController extends Controller
{

    public function index()
    {
        try {
            $prestaties  = Prestatie::with(['gebruiker', 'oefening'])
                ->where('User_id', Auth::id()) // Filter for current user
                ->orderBy('Datum', 'desc')
                ->paginate(10);
            return  view('prestatie.index', compact('prestaties'))->with('i', (request()->input('page', 1) - 1) * 10);
          } catch (\Exception $e) {
            $prestaties = [];
            return view('prestatie.index', compact('prestaties'))->with('i', (request()->input('page', 1) - 1) * 10);
        }
    }

}