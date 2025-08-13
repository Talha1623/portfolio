{{-- resources/views/dashboard/projects/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Project</h1>

    <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $project->title }}" required>
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-control" required>
                <option value="web" {{ $project->category == 'web' ? 'selected' : '' }}>Web</option>
                <option value="graphic" {{ $project->category == 'graphic' ? 'selected' : '' }}>Graphic</option>
                <option value="print" {{ $project->category == 'print' ? 'selected' : '' }}>Print</option>
            </select>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ $project->description }}</textarea>
        </div>

        {{-- Image --}}
        <div class="mb-3">
            <label class="form-label">Project Image</label>
            <input type="file" name="image" class="form-control">
            @if($project->image)
                <p>Current Image:</p>
                <img src="{{ asset('storage/'.$project->image) }}" width="120">
            @endif
        </div>

        {{-- Badge --}}
        <div class="mb-3">
            <label class="form-label">Badge</label>
            <input type="text" name="badge" class="form-control" value="{{ $project->badge }}">
        </div>

        {{-- Link --}}
        <div class="mb-3">
            <label class="form-label">Project Link</label>
            <input type="url" name="link" class="form-control" value="{{ $project->link }}">
        </div>

        {{-- Tags --}}
        <div class="mb-3">
            <label class="form-label">Tags (comma separated)</label>
            <input type="text" name="tags" class="form-control" value="{{ implode(',', json_decode($project->tags, true) ?? []) }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Project</button>
    </form>
</div>
@endsection
