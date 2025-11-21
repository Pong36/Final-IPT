@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Workshops</h2>
    <a href="{{ route('workshops.create') }}" class="btn btn-primary">Add Workshop</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped bg-white">
    <thead>
        <tr>
            <th>Title</th>
            <th>Date</th>
            <th>Instructor</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($workshops as $ws)
            <tr>
                <td>{{ $ws->title }}</td>
                <td>{{ $ws->date->format('M d, Y') }}</td>
                <td>{{ $ws->instructor->name }}</td>
                <td>
                    <a href="{{ route('workshops.show', $ws) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('workshops.edit', $ws) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('workshops.destroy', $ws) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $workshops->links() }}
@endsection
