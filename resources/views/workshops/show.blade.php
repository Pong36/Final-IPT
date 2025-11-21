@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <h2>{{ $workshop->title }}</h2>
    <p class="text-muted">
        By {{ $workshop->instructor->name }} • {{ $workshop->date->format('M d, Y') }}
    </p>
    <p>{{ $workshop->description }}</p>
    <p><strong>Capacity:</strong> {{ $workshop->capacity }}</p>
</div>

<h4 class="mt-4">Registrations</h4>
<ul class="list-group">
    @forelse ($workshop->registrations as $r)
        <li class="list-group-item">
            {{ $r->attendee_name }} ({{ $r->status }})
        </li>
    @empty
        <li class="list-group-item">No registrations yet.</li>
    @endforelse
</ul>
@endsection

