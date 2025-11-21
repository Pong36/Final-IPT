@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <h2>Edit Registration</h2>

    <form method="POST" action="{{ route('registrations.update', $registration) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Attendee Name</label>
            <input name="attendee_name" class="form-control"
                   value="{{ old('attendee_name', $registration->attendee_name) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Attendee Email</label>
            <input type="email" name="attendee_email" class="form-control"
                   value="{{ old('attendee_email', $registration->attendee_email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="confirmed" @selected($registration->status === 'confirmed')>Confirmed</option>
                <option value="pending" @selected($registration->status === 'pending')>Pending</option>
                <option value="cancelled" @selected($registration->status === 'cancelled')>Cancelled</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Workshop</label>
            <select name="workshop_id" class="form-select">
                @foreach ($workshops as $ws)
                    <option value="{{ $ws->id }}" @selected($ws->id == $registration->workshop_id)>
                        {{ $ws->title }} ({{ $ws->date->format('M d, Y') }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control">{{ old('notes', $registration->notes) }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
