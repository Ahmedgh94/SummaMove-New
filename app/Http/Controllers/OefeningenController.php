<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreOefeningRequest;
use App\Http\Requests\UpdateOefeningRequest;
use App\Models\Oefening;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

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
        $categories = Category::all();
        return view('oefeningen.create', compact('categories'));
    }

    public function store(StoreOefeningRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('oefeningen', 'public');
            $data['foto'] = Storage::url($path);
        }

        Oefening::create($data);

        return redirect()->route('oefeningen.index')
            ->with('success', 'Oefening created successfully.');
    }

    public function show(Oefening $oefeningen)
    {
        return view('oefeningen.show', compact('oefeningen'));
    }

    public function edit(Oefening $oefeningen)
    {
        $categories = Category::all();
        return view('oefeningen.edit', compact('oefeningen', 'categories'));
    }

    public function update(UpdateOefeningRequest $request, Oefening $oefeningen)
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            // Delete old image if it exists and is local
            if ($oefeningen->foto && str_contains($oefeningen->foto, '/storage/oefeningen/')) {
                $oldPath = str_replace('/storage/', '', $oefeningen->foto);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image_file')->store('oefeningen', 'public');
            $data['foto'] = Storage::url($path);
        }

        $oefeningen->update($data);

        return redirect()->route('oefeningen.index')
            ->with('success', 'Oefening updated successfully');
    }


    public function destroy(Oefening $oefeningen)
    {
        if ($oefeningen->foto && str_contains($oefeningen->foto, '/storage/oefeningen/')) {
            $oldPath = str_replace('/storage/', '', $oefeningen->foto);
            Storage::disk('public')->delete($oldPath);
        }

        $oefeningen->delete();

        return redirect()->route('oefeningen.index')
            ->with('success', 'Oefening deleted successfully');
    }
}
