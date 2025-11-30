@extends('layout')

@section('title', 'Home')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')
<div class="container-fluid">
    <div class="welcome-section">

        <!-- Image Section (Left) -->
        <div class="text-section">
            <h1>Hi, I'm Princess!</h1>
            <p class="intro-text">
                A passionate BSIT student with a love for creating innovative solutions.
                Explore my journey, skills, and experiences through this site. Whether you're here to learn more about me or to connect,
                I'm excited to share my story!
            </p>

            <!-- ⭐ Social Links with Icons -->
            <div class="social-links">
                <a href="https://www.facebook.com/pprncsaa" target="_blank" class="social-icon">
                    <i class="fab fa-facebook"></i> Facebook
                </a>

                <a href="https://www.instagram.com/pprncsa/" target="_blank" class="social-icon">
                    <i class="fab fa-instagram"></i> Instagram
                </a>

                <a href="https://github.com/chocopie0916" target="_blank" class="social-icon">
                    <i class="fab fa-github"></i> GitHub
                </a>
            </div>

            <!-- Buttons -->
            <div class="btn-group">
                <a href="{{ route('aboutme') }}" class="btn btn-primary-custom">More About Me</a>
                <a href="/aboutme" class="btn btn-secondary-custom">Download CV</a>
            </div>
        </div>

        <!-- Text Section (Right) -->
        <div class="image-section">
            <img src="{{ asset('images/princess.png') }}" alt="Profile Picture" class="profile-img">
        </div>

    </div>
</div>
@endsection
