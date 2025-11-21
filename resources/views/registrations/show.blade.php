@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <h2>Registration Details</h2>

    <p><strong>Attendee:</strong> {{ $registration->attendee_name }}</p>
    <p><strong>Email:</strong> {{ $registration->attendee_email }}</p>
    <p><strong>Status:</strong> {{ $registration->status }}</p>
    <p><strong>Workshop:</strong> {{ $registration->workshop->title }}
        ({{ $registration->workshop->date->format('M d, Y') }})
    </p>
    <p><strong>Notes:</strong> {{ $registration->notes ?? 'None' }}</p>

    <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" onclick="return confirm('Delete this registration?')">Delete</button>
    </form>
</div>
@endsection
