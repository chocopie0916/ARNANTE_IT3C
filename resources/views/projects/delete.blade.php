@extends('layout')

@section('title', 'Delete Project')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')

<h2>Delete Project</h2>

<p>Are you sure you want to delete the project: <strong>{{ $project->name }}</strong>?</p>

<form action="{{ route('projects.destroy', $project->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit" style="background:#dc3545; color:#fff; padding:8px 12px; border-radius:6px;">
        Yes, Delete
    </button>
</form>

<a href="{{ route('projects.index') }}" style="margin-left:10px;">Cancel</a>

@endsection
