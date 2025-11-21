@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <h2>Register Attendee</h2>
    <form method="POST" action="{{ route('registrations.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Attendee Name</label>
            <input name="attendee_name" class="form-control" value="{{ old('attendee_name') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Attendee Email</label>
            <input type="email" name="attendee_email" class="form-control" value="{{ old('attendee_email') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option>confirmed</option>
                <option>pending</option>
                <option>cancelled</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Workshop</label>
            <select name="workshop_id" class="form-select">
                @foreach ($workshops as $ws)
                    <option value="{{ $ws->id }}">{{ $ws->title }} ({{ $ws->date->format('M d') }})</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
