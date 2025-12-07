<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    /**
     * Display a listing of the competitions.
     */
    public function index()
    {
        $competitions = Competition::all();
        return view('competitions.index', compact('competitions'));
    }

    /**
     * Show the form for creating a new competition.
     */
    public function create()
    {
        return view('competitions.create');
    }

    /**
     * Store a newly created competition in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'date' => 'required|date',
        'location' => 'nullable|string|max:255',
        'status' => 'required|string|in:active,closed',
        'image' => 'nullable|image',
    ]);

    $data = $request->all();

    // إذا كاين image رفعها
    if($request->hasFile('image')){
        $imagePath = $request->file('image')->store('competitions', 'public');
        $data['image'] = '/storage/' . $imagePath;
    }

    Competition::create($data);

    return redirect()->route('competitions.index')->with('success', 'Compétition ajoutée avec succès !');
}


    /**
     * Show the form for editing the specified competition.
     */
    public function edit(Competition $competition)
    {
        return view('competitions.edit', compact('competition'));
    }

    /**
     * Update the specified competition in storage.
     */
    public function update(Request $request, Competition $competition)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'date' => 'required|date',
        'location' => 'nullable|string|max:255',
        'status' => 'required|string|in:active,closed',
        'image' => 'nullable|image',
    ]);

    $data = $request->only(['title','description','date','location','status']);

    // 🟢 حذف الصورة القديمة إذا كانت موجودة
    if ($request->hasFile('image')) {

        if ($competition->image && file_exists(public_path($competition->image))) {
            unlink(public_path($competition->image));
        }

        $imagePath = $request->file('image')->store('competitions', 'public');
        $data['image'] = "/storage/" . $imagePath;
    }

    $competition->update($data);

    return redirect()->route('competitions.index')->with('success', 'Compétition modifiée !');
}


    public function show(Competition $competition)
    {
        return view('competitions.show', compact('competition'));
    }

    /**
     * Remove the specified competition from storage.
     */
    public function destroy(Competition $competition)
{
    if ($competition->image && file_exists(public_path($competition->image))) {
        unlink(public_path($competition->image)); // حذف الصورة
    }

    $competition->delete();

    return redirect()->route('competitions.index')->with('success', 'Compétition supprimée !');
}

}
