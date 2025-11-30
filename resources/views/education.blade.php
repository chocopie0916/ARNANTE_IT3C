@extends('layout')

@section('title', 'Education')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/educ.css') }}">
@endsection

@section('content')
<!-- Education Section -->
<div id="education-section" class="education-section">
    <div class="education-container">

        <!-- Elementary -->
        <div class="education-box" onclick="window.location='#elem-section';">
            <img src="{{ asset('images/elementary.jpg') }}" alt="Elementary">
            <div class="education-name-container">
                <p class="education-name">Tiriktirikan Elementary School</p>
            </div>
        </div>

        <!-- High School -->
        <div class="education-box" onclick="window.location='#high-section';">
            <img src="{{ asset('images/high-school.jpg') }}" alt="High School">
            <div class="education-name-container">
                <p class="education-name">Sto Nino National High School</p>
            </div>
        </div>

        <!-- College -->
        <div class="education-box" onclick="window.location='#college-section';">
            <img src="{{ asset('images/college.jpg') }}" alt="College">
            <div class="education-name-container">
                <p class="education-name">Camarines Sur Polytechnic Colleges</p>
            </div>
        </div>

    </div>
</div>

<!-- Elementary Section -->
<div id="elem-section" class="elem-section">
    <h2>ELEMENTARY EDUCATION</h2>
    
    <div class="elem-container">
        <!-- Kinder -->
        <div class="elem-box">
            <i class="fas fa-child elem-icon"></i>
            <div class="elem-name-container">
                <p>Kinder - With Honors</p>
            </div>
        </div>

        <!-- Grade 1 -->
        <div class="elem-box">
            <i class="fas fa-book-reader elem-icon"></i>
            <div class="elem-name-container">
                <p>Grade 1 - With Honors</p>
            </div>
        </div>

        <!-- Grade 2 -->
        <div class="elem-box">
            <i class="fas fa-graduation-cap elem-icon"></i>
            <div class="elem-name-container">
                <p>Grade 2 - With Honors</p>
            </div>
        </div>

        <!-- Grade 3 -->
        <div class="elem-box">
            <i class="fas fa-pencil-alt elem-icon"></i>
            <div class="elem-name-container">
                <p>Grade 3 - With Honors</p>
            </div>
        </div>

        <!-- Grade 4 -->
        <div class="elem-box">
            <i class="fas fa-lightbulb elem-icon"></i>
            <div class="elem-name-container">
                <p>Grade 4 - With Honors</p>
            </div>
        </div>

        <!-- Grade 5 -->
        <div class="elem-box">
            <i class="fas fa-brain elem-icon"></i>
            <div class="elem-name-container">
                <p>Grade 5 - With Honors</p>
            </div>
        </div>

        <!-- Grade 6 -->
        <div class="elem-box">
            <i class="fas fa-award elem-icon"></i>
            <div class="elem-name-container">
                <p>Grade 6 - With Honors</p>
            </div>
        </div>
    </div>
</div>

<!-- High School Section -->
<div id="high-section" class="high-section">
    <h2>HIGH SCHOOL EDUCATION</h2>
    
    <div class="elem-container">
        <!-- Grade 7 -->
        <div class="high-box">
            <i class="fas fa-child high-icon"></i>
            <div class="high-name-container">
                <p>Grade 7 - With Honors</p>
            </div>
        </div>

        <!-- Grade 8 -->
        <div class="high-box">
            <i class="fas fa-book-reader high-icon"></i>
            <div class="high-name-container">
                <p>Grade 8 - With Honors</p>
            </div>
        </div>

        <!-- Grade 9 -->
        <div class="high-box">
            <i class="fas fa-graduation-cap high-icon"></i>
            <div class="high-name-container">
                <p>Grade 9 - With Honors</p>
            </div>
        </div>

        <!-- Grade 10 -->
        <div class="high-box">
            <i class="fas fa-pencil-alt high-icon"></i>
            <div class="high-name-container">
                <p>Grade 10 - With Honors</p>
            </div>
        </div>

        <!-- Grade 11 -->
        <div class="high-box">
            <i class="fas fa-lightbulb high-icon"></i>
            <div class="high-name-container">
                <p>Grade 11 (STEM) - <br>With Honors</p>
            </div>
        </div>

        <!-- Grade 12 -->
        <div class="high-box">
            <i class="fas fa-brain high-icon"></i>
            <div class="high-name-container">
                <p>Grade 12 (STEM) - <br>With Honors</p>
            </div>
        </div>
    </div>
</div>

<!-- College Section -->
<div id="college-section" class="college-section">
    <h2>COLLEGE EDUCATION</h2>
    
    <div class="college-container">
        
        <div class="college-box">
            <i class="fas fa-child college-icon"></i>
            <div class="college-name-container">
                <p>Bachelor of Science in Information Technology (1C)</p>
            </div>
        </div>

        <div class="college-box">
            <i class="fas fa-lightbulb college-icon"></i>
            <div class="college-name-container">
                <p>Bachelor of Science in Information Technology (2C)</p>
            </div>
        </div>

        <div class="college-box">
            <i class="fas fa-pencil college-icon"></i>
            <div class="college-name-container">
                <p>Bachelor of Science in Information Technology (3C)</p>
            </div>
        </div>
    </div>
</div>


@endsection
