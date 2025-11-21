<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instructor;

class InstructorController extends Controller
{
  public function index()
{
    $instructors = Instructor::latest()->paginate(10);
    return view('instructors.index', compact('instructors'));
}

public function create()
{
    return view('instructors.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:instructors,email',
        'phone' => 'nullable|string|max:50',
        'bio' => 'nullable|string',
    ]);

    Instructor::create($validated);
    return redirect()->route('instructors.index')->with('success', 'Instructor created.');
}

public function edit(Instructor $instructor)
{
    return view('instructors.edit', compact('instructor'));
}

public function update(Request $request, Instructor $instructor)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:instructors,email,' . $instructor->id,
        'phone' => 'nullable|string|max:50',
        'bio' => 'nullable|string',
    ]);

    $instructor->update($validated);
    return redirect()->route('instructors.index')->with('success', 'Instructor updated.');
}

public function destroy(Instructor $instructor)
{
    $instructor->delete();
    return redirect()->route('instructors.index')->with('success', 'Instructor deleted.');
}

}
