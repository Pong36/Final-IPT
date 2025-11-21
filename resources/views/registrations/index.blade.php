@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Registrations</h2>
    <a href="{{ route('registrations.create') }}" class="btn btn-primary">Add Registration</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped bg-white">
    <thead>
        <tr>
            <th>Attendee</th>
            <th>Email</th>
            <th>Status</th>
            <th>Workshop</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($registrations as $r)
            <tr>
                <td>{{ $r->attendee_name }}</td>
                <td>{{ $r->attendee_email }}</td>
                <td>{{ $r->status }}</td>
                <td>{{ $r->workshop->title }}</td>
                <td>
                    <a href="{{ route('registrations.show', $r) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('registrations.edit', $r) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('registrations.destroy', $r) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $registrations->links() }}
@endsection
