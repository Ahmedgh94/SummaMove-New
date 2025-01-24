<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Oefening;
class OefeningenController extends Controller
{

    public function index()
    {

      try {
        $oefeningen  = Oefening::orderBy('id')->paginate(10);
        return  view('oefeningen.index', compact('oefeningen'))->with('i', (request()->input('page', 1) - 1) * 10);
      } catch (\Exception $e) {
        $oefeningen = [];
        return view('oefeningen.index', compact('oefeningen'))->with('i', (request()->input('page', 1) - 1) * 10);
    }
    }


    public function create()
    {
        return view('oefeningen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'naam' => 'required',
            'beschrijving' => 'required',
            'foto' => 'required| url' ,
        ]);

        Oefening::create($request->all());

        return redirect()->route('oefeningen.index')
            ->with('success', 'Oefening created successfully.');
    }

    public function show(Oefening $oefeningen)
    {
        return view('oefeningen.show', compact('oefeningen'));
    }

    public function edit(Oefening $oefeningen)
    {
        return view('oefeningen.edit', compact('oefeningen'));
    }

    public function update(Request $request, Oefening $oefeningen)
    {
        $request->validate([
            'naam' => 'required',
            'beschrijving' => 'required',
            'foto' => 'required|url',
        ]);

        $oefeningen->update($request->all());

        return redirect()->route('oefeningen.index')
            ->with('success', 'Oefening updated successfully');
    }


    public function destroy(Oefening $oefeningen)
    {
        $oefeningen->delete();

        return redirect()->route('oefeningen.index')
            ->with('success', 'Oefening deleted successfully');
    }





}