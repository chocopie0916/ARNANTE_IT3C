@extends('layout')

@section('title', 'About Me')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/aboutme.css') }}">
@endsection

@section('content')

 
<section class="interests-section">
  <h2>INTERESTS</h2>
    <div class="interests-container">
        <div class="interest-box" style="background-color: #E17564;">
            <div class="inner-box">
                <img src="images/taylor.png" alt="Taylor Swift">
            </div>
            <div class="interest-text">
                <h3>Taylor Swift</h3>
            </div>
        </div>
        <div class="interest-box" style="background-color: #BE3144;">
            <div class="inner-box">
                <img src="images/music.png" alt="Music">
            </div>
            <div class="interest-text">
                <h3>Music</h3>
            </div>
        </div>
        <div class="interest-box" style="background-color: #872341;">
            <div class="inner-box">
                <img src="images/video.png" alt="Movies and Series">
            </div>
            <div class="interest-text">
                <h3>Movies / Series</h3>
            </div>
        </div>
    </div>
</section>


<section class="gallery-section">
    <h2>GALLERY</h2>

    <div class="gallery-container">
        <div class="gallery-item"><img src="images/gallery1.jpg" alt="Gallery Image 1" onclick="openModal(this)"></div>
        <div class="gallery-item"><img src="images/gallery2.jpeg" alt="Gallery Image 2" onclick="openModal(this)"></div>
        <div class="gallery-item"><img src="images/gallery3.jpg" alt="Gallery Image 3" onclick="openModal(this)"></div>
        <div class="gallery-item"><img src="images/gallery4.jpg" alt="Gallery Image 4" onclick="openModal(this)"></div>
        <div class="gallery-item"><img src="images/gallery5.jpeg" alt="Gallery Image 5" onclick="openModal(this)"></div>
        <div class="gallery-item"><img src="images/gallery6.jpg" alt="Gallery Image 6" onclick="openModal(this)"></div>
        <div class="gallery-item"><img src="images/gallery7.jpg" alt="Gallery Image 7" onclick="openModal(this)"></div>
        <div class="gallery-item"><img src="images/gallery8.jpg" alt="Gallery Image 8" onclick="openModal(this)"></div>
        <div class="gallery-item"><img src="images/gallery9.jpeg" alt="Gallery Image 9" onclick="openModal(this)"></div>
    </div>
</section>

<div id="imgModal" class="modal" onclick="closeModal()">
    <span class="close">&times;</span>
    <img class="modal-content" id="modalImg">
</div>





@endsection