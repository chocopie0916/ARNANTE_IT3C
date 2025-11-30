@extends('layout')

@section('title', 'Projects')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endsection

@section('content')
<a href="{{ route('projects.create') }}" class="btn mb-3" 
   style="background:#007bff; color:#fff; padding:10px 15px; border-radius:5px; text-decoration:none;">
   + Add Project
</a>

<div class="project-grid">
    @foreach($projects as $project)
        <div class="project-card">

            <!-- Dropdown for edit/delete -->
            <div class="dropdown project-dropdown">
                <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('projects.edit', $project->id) }}">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="dropdown-item">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- Clickable card -->
            <a href="" style="text-decoration:none; color:inherit; display:block;">
                <img src="{{ asset('storage/projects/' . $project->image) }}" alt="{{ $project->name }}">
                <div class="project-card-body">
                    <div class="project-card-title">{{ $project->name }}</div>
                    <div class="project-card-description">{{ Str::limit($project->description, 80) }}</div>
                </div>
            </a>
        </div>
    @endforeach
</div>
@endsection
