<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use Illuminate\Http\Request;

class OffreController extends Controller
{
    public function index(Request $request)
    {
        $genre = $request->query('genre');
        $offres = Offre::when($genre, function ($query, $genre) {
            return $query->where('genre', $genre);
        })->get();

        return view('offres.index', compact('offres', 'genre'));
    }

    public function create()
    {
        return view('offres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'genre' => 'required|in:homme,femme',
            'duree_mois' => 'required|integer|min:1',
            'prix' => 'required|numeric|min:0',
        ]);

        Offre::create($request->all());
        return redirect()->route('offres.index')->with('success', 'Offre ajoutée avec succès !');
    }

    public function show(Offre $offre)
    {
        return view('offres.show', compact('offre'));
    }

    public function edit(Offre $offre)
    {
        return view('offres.edit', compact('offre'));
    }

    public function update(Request $request, Offre $offre)
    {
        $offre->update($request->all());
        return redirect()->route('offres.show', $offre)->with('success', 'Offre mise à jour avec succès !');
    }

    public function destroy(Offre $offre)
    {
        $offre->delete();
        return redirect()->route('offres.index')->with('success', 'Offre supprimée !');
    }
}
