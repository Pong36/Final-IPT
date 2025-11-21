<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\Workshop;

class RegistrationController extends Controller
{
  public function create()
{
    $workshops = Workshop::orderBy('date')->get();
    return view('registrations.create', compact('workshops'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'attendee_name' => 'required|string|max:255',
        'attendee_email' => 'required|email',
        'status' => 'required|in:confirmed,pending,cancelled',
        'notes' => 'nullable|string',
        'workshop_id' => 'required|exists:workshops,id',
    ]);

    Registration::create($validated);
    return redirect()->route('registrations.index')->with('success', 'Registration added.');
}
 public function index()
    {
        // Load registrations with their workshop relationship
        $registrations = Registration::with('workshop')->latest()->paginate(10);

        return view('registrations.index', compact('registrations'));
    }

    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()->route('registrations.index')
                         ->with('success', 'Registration deleted successfully.');
    }
       public function edit(Registration $registration)
    {
        // Load workshops so you can reassign if needed
        $workshops = Workshop::orderBy('date')->get();

        return view('registrations.edit', compact('registration', 'workshops'));
    }

    public function update(Request $request, Registration $registration)
    {
        $validated = $request->validate([
            'attendee_name' => 'required|string|max:255',
            'attendee_email' => 'required|email',
            'status' => 'required|in:confirmed,pending,cancelled',
            'notes' => 'nullable|string',
            'workshop_id' => 'required|exists:workshops,id',
        ]);

        $registration->update($validated);

        return redirect()->route('registrations.index')
                         ->with('success', 'Registration updated successfully.');
    }
      public function show(Registration $registration)
    {
        // Load the related workshop so you can display it
        $registration->load('workshop');

        return view('registrations.show', compact('registration'));
    }

}
