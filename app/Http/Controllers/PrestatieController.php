<?php

namespace App\Http\Controllers;

use App\Models\Prestatie;
use Illuminate\Http\Request;

class PrestatieController extends Controller
{

    public function index()
    {
        try {
            $prestaties  = Prestatie::orderBy('id')->paginate(10);
            return  view('prestatie.index', compact('prestaties'))->with('i', (request()->input('page', 1) - 1) * 10);
          } catch (\Exception $e) {
            $prestaties = [];
            return view('prestatie.index', compact('prestaties'))->with('i', (request()->input('page', 1) - 1) * 10);
        }
    }

}