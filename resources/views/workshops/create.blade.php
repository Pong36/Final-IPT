@extends('layouts.app')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <h2>Create Workshop</h2>
    @if($instructors->isEmpty())
        <div class="alert alert-warning">
            No instructors found. Please <a href="{{ route('instructors.create') }}">create an instructor</a> before adding a workshop.
        </div>
    @else
    <form method="POST" action="{{ route('workshops.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" value="{{ old('title') }}">
            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
            @error('description') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ old('date') }}">
            @error('date') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-control" min="1" value="{{ old('capacity', 1) }}">
            @error('capacity') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Instructor</label>
            <select name="instructor_id" class="form-select">
                <option value="">-- select instructor --</option>
                @foreach ($instructors as $ins)
                    <option value="{{ $ins->id }}" {{ old('instructor_id') == $ins->id ? 'selected' : '' }}>{{ $ins->name }}</option>
                @endforeach
            </select>
            @error('instructor_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('workshops.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
    @endif
</div>
@endsection
