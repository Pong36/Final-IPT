@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <h2>Edit Workshop</h2>

    <form method="POST" action="{{ route('workshops.update', $workshop) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="{{ old('title', $workshop->title) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $workshop->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ old('date', $workshop->date->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $workshop->capacity) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Instructor</label>
            <select name="instructor_id" class="form-select">
                @foreach ($instructors as $ins)
                    <option value="{{ $ins->id }}" @selected($ins->id == $workshop->instructor_id)>
                        {{ $ins->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
