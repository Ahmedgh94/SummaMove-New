<?php

namespace App\Http\Controllers;

use App\Models\Prestatie;
use App\Models\User;
use Illuminate\Http\Request;

class GebruikersController extends Controller
{
    public function index()
    {

        try {
            $gebruikers = User::orderBy('id')->paginate(10);
            return  view('gebruikers.gebruikers', compact('gebruikers'))->with('i', (request()->input('page', 1) - 1) * 10);

        } catch (\Exception $e) {
            $gebruikers = [];
            return  view('gebruikers.gebruikers', compact('gebruikers'))->with('i', (request()->input('page', 1) - 1) * 10);
        }


    }


    public function create()
    {
        return view('gebruikers.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);

        User::create($request->all());

        return redirect()->route('gebruikers.index')
            ->with('success', 'Gebruiker is succesvol aangemaakt.');
    }


    public function show(User $gebruiker)
    {
        return view('gebruikers.show', compact('gebruiker'));
    }


    public function edit(User $gebruiker)
    {
        return view('gebruikers.edit', compact('gebruiker'));
    }



    public function update(Request $request, User $gebruiker)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
        ]);

        $gebruiker->update($request->all());

        return redirect()->route('gebruikers.index')
            ->with('success', 'Gebruiker is succesvol geupdate.');
    }


    public function destroy(User $gebruiker)
    {
        $gebruiker->delete();

        $prestaties =  Prestatie::where('User_id', $gebruiker->id)->delete();


        return redirect()->route('gebruikers.index')
            ->with('success', 'Gebruiker is succesvol verwijderd.');
    }




}