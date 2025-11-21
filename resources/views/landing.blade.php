@extends('layouts.app')

@section('content')
<div class="p-5 bg-white shadow-sm rounded">
    <h1 class="mb-3">Community Workshop Hub</h1>
    <p class="text-muted">Learn, teach, and grow with local sessions.</p>
    <a class="btn btn-primary" href="{{ route('workshops.index') }}">Browse Workshops</a>
</div>

<h3 class="mt-4">Featured Workshops</h3>
<div class="row">
    @forelse ($featured as $ws)
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $ws->title }}</h5>
                    <p class="card-text">{{ \Illuminate\Support\Str::limit($ws->description, 100) }}</p>
                    <span class="badge bg-info">{{ $ws->date->format('M d, Y') }}</span>
                    <p class="mt-2 mb-0">By {{ $ws->instructor->name }}</p>
                    <a href="{{ route('workshops.show', $ws) }}" class="btn btn-sm btn-outline-primary mt-2">Details</a>
                </div>
            </div>
        </div>
    @empty
        <p>No workshops yet.</p>
    @endforelse
</div>
@endsection
