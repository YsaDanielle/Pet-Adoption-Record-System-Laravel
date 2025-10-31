<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pets = Pet::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('species', 'like', "%{$search}%");
        })
        ->orderBy('id', 'desc')
        ->get();

        return view('pets.index', compact('pets', 'search'));
    }

    // Show form to create a new pet
    public function create()
    {
        return view('pets.create');
    }

    // Store new pet
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'species' => 'required|max:50',
            'age' => 'required|integer',
            'status' => 'required|max:50',
        ]);

        Pet::create($request->all());
        return redirect()->route('pets.index');
    }

    // Show form to edit existing pet
    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        return view('pets.edit', compact('pet'));
    }

    // Update existing pet
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:100',
            'species' => 'required|max:50',
            'age' => 'required|integer',
            'status' => 'required|max:50',
        ]);

        $pet = Pet::findOrFail($id);
        $pet->update($request->all());

        return redirect()->route('pets.index');
    }

    // Delete a pet
    public function destroy($id)
    {
        Pet::findOrFail($id)->delete();
        return redirect()->route('pets.index');
    }
}