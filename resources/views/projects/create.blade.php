@extends('layout')

@section('title', 'Add Project')

@section('extra-css')
<style>
    .form-container {
        max-width: 600px;
        margin: 40px auto;
        padding: 30px;
        border: 1px solid #ddd;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        background: #fff;
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .form-label {
        font-weight: 500;
        margin-top: 15px;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px;
        margin-top: 5px;
    }

    .btn-submit {
        margin-top: 20px;
        width: 100%;
        background-color: #007bff;
        color: #fff;
        font-weight: 500;
    }

    .btn-submit:hover {
        background-color: #0056b3;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <h2>Add New Project</h2>

    <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="form-label">Project Name:</label>
        <input type="text" name="name" class="form-control" required>

        <label class="form-label">Description:</label>
        <textarea name="description" class="form-control" rows="5" required></textarea>

        <label class="form-label">Image:</label>
        <input type="file" name="image" class="form-control" required>

        <button type="submit" class="btn btn-submit">Save Project</button>
    </form>
</div>
@endsection
