<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Workshop;
use App\Models\Instructor;

class WorkshopController extends Controller
{
  public function create()
{
    $instructors = Instructor::orderBy('name')->get();
    return view('workshops.create', compact('instructors'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'date' => 'required|date|after:yesterday',
        'capacity' => 'required|integer|min:1',
        'instructor_id' => 'required|exists:instructors,id',
    ]);

    Workshop::create($validated);
    return redirect()->route('workshops.index')->with('success', 'Workshop created.');
}
    // ... other methods

    public function show(Workshop $workshop)
    {
        // eager load instructor + registrations if needed
        $workshop->load('instructor', 'registrations');

        return view('workshops.show', compact('workshop'));
    }
      public function index()
    {
        // Get all workshops with their instructor
        $workshops = Workshop::with('instructor')->latest()->paginate(10);

        return view('workshops.index', compact('workshops'));
    }
     public function edit(Workshop $workshop)
    {
        // Load instructors so you can reassign if needed
        $instructors = Instructor::orderBy('name')->get();

        return view('workshops.edit', compact('workshop', 'instructors'));
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date|after:yesterday',
            'capacity' => 'required|integer|min:1',
            'instructor_id' => 'required|exists:instructors,id',
        ]);

        $workshop->update($validated);

        return redirect()->route('workshops.index')->with('success', 'Workshop updated.');
    }
      public function destroy(Workshop $workshop)
    {
        $workshop->delete();

        return redirect()->route('workshops.index')
                         ->with('success', 'Workshop deleted successfully.');
    }
}


