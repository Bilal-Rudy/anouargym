<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');
    $genderFilter = $request->input('gender'); // récupérer le filtre

    $members = Member::query()
        ->when($search, function($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
        })
        ->when($genderFilter, function($query, $genderFilter) {
            $query->where('gender', $genderFilter);
        })
        ->orderBy('name')
        ->get();

    return view('members.index', compact('members', 'search'));
}


    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'image' => 'nullable|image|max:2048',
        'name' => 'required|string|max:255',
        'gender' => 'nullable|in:male,female',
        'email' => 'required|email|unique:members',
        'phone' => 'required|string|max:20',
        'age' => 'required|integer',
        'registration_date' => 'required|date',
        'renewal_date' => 'nullable|date',
        'end_date' => 'nullable|date',
    ]);

    // Vérifier et uploader image
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('members', 'public');
    } else {
        $imagePath = 'members/default.jpg'; // par défaut
    }

    Member::create([
        'image' => $imagePath,
        'name' => $request->name,
        'gender' => $request->gender,
        'email' => $request->email,
        'phone' => $request->phone,
        'age' => $request->age,
        'registration_date' => $request->registration_date,
        'renewal_date' => $request->renewal_date ?? null,
        'end_date' => $request->end_date ?? null,
    ]);

    return redirect()->route('admin.members.index')->with('success', 'Member added successfully!');
}


    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'image' => 'nullable|image|max:2048',
            'name' => 'required|string|max:255',
            'gender' => 'nullable|in:male,female',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'required|string|max:20',
            'age' => 'required|integer',
            'registration_date' => 'required|date',
            'renewal_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            // Supprimer l’ancienne image si existe
            if ($member->image) {
                Storage::disk('public')->delete($member->image);
            }
            $member->image = $request->file('image')->store('members', 'public');
        }

        $member->name = $request->name;
        $member->gender = $request->gender;
        $member->email = $request->email;
        $member->phone = $request->phone;
        $member->age = $request->age;
        $member->registration_date = $request->registration_date;
        $member->renewal_date=$request->renewal_date;
        $member->end_date=$request->end_date;

        $member->save();

        return redirect()->route('admin.members.index')->with('success', 'Member updated successfully!');
    }

    public function destroy(Member $member)
{
    // Si l'image n'est pas default, la supprimer du storage
    if ($member->image && $member->image !== 'members/default.jpg') {
        if (\Storage::disk('public')->exists($member->image)) {
            \Storage::disk('public')->delete($member->image);
        }
    }

    $member->delete();

    return redirect()->route('admin.members.index')->with('success', 'Member deleted successfully!');
}


    public function show(Member $member)
    {
        return view('members.show', compact('member'));
    }
}
