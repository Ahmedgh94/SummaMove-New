<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Prestatie;
use App\Models\User;
use Illuminate\Http\Request;

class GebruikersController extends Controller
{
    // Haalt een lijst van gebruikers op met paginering
    public function index()
    {
        try {
            $gebruikers = User::orderBy('id')->paginate(10); // Gebruikers gesorteerd op ID met paginering
            return  view('gebruikers.gebruikers', compact('gebruikers'))->with('i', (request()->input('page', 1) - 1) * 10);
        } catch (\Exception $e) {
            $gebruikers = []; // Foutafhandelingsmechanisme in geval van een fout
            return  view('gebruikers.gebruikers', compact('gebruikers'))->with('i', (request()->input('page', 1) - 1) * 10);
        }
    }

    // Toon het formulier om een nieuwe gebruiker aan te maken
    public function create()
    {
        return view('gebruikers.create');
    }

    // Verwerkt de validatie en slaat een nieuwe gebruiker op
    public function store(StoreUserRequest $request)
    {
        User::create($request->validated()); // Maakt een nieuwe gebruiker aan

        return redirect()->route('gebruikers.index')
            ->with('success', 'Gebruiker is succesvol aangemaakt.'); // Redirect met succesmelding
    }

    // Toon een enkele gebruiker
    public function show(User $gebruiker)
    {
        return view('gebruikers.show', compact('gebruiker'));
    }

    // Toon het formulier voor het bewerken van een gebruiker
    public function edit(User $gebruiker)
    {
        return view('gebruikers.edit', compact('gebruiker'));
    }

    // Verwerkt de update van een gebruiker
    public function update(UpdateUserRequest $request, User $gebruiker)
    {
        $gebruiker->update($request->validated()); // Update de gebruiker

        return redirect()->route('gebruikers.index')
            ->with('success', 'Gebruiker is succesvol geupdate.'); // Redirect met succesmelding
    }

    // Verwijder een gebruiker en de bijbehorende prestaties
    public function destroy(User $gebruiker)
    {
        $gebruiker->delete(); // Verwijder de gebruiker
        $prestaties =  Prestatie::where('User_id', $gebruiker->id)->delete(); // Verwijder alle prestaties van de gebruiker

        return redirect()->route('gebruikers.index')
            ->with('success', 'Gebruiker is succesvol verwijderd.'); // Redirect met succesmelding
    }
}
