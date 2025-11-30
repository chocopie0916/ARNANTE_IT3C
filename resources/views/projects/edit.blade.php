@extends('layout')

@section('title', 'Edit Project')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endsection

@section('content')
<div class="form-container">
    <h2>Edit Project</h2>

    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label class="form-label">Project Name:</label>
        <input type="text" name="name" value="{{ $project->name }}" class="form-control" required>

        <label class="form-label">Description:</label>
        <textarea name="description" class="form-control" rows="5" required>{{ $project->description }}</textarea>

        <label class="form-label">Image (optional):</label>
        <input type="file" name="image" class="form-control">

        <button type="submit" class="btn btn-submit">Update Project</button>
    </form>
</div>
@endsection
