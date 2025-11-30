@extends('layout')

@section('title', 'Skills')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/skills.css') }}">
@endsection

@section('content')
<section class="clickable-boxes">
  <div class="box" onclick="window.location='#programming-section';">
    <div class="box-content" style="background-color: #E17564;">
      <p>Programming Languages</p>
    </div>
  </div>

  <div class="box" onclick="window.location='#tools-section';">
    <div class="box-content" style="background-color: #BE3144;">
      <p>Tools & <br>Applications</p>
    </div>
  </div>

  <div class="box" onclick="window.location='#design-section';">
    <div class="box-content" style="background-color: #872341;">
      <p>System Design & Implementation</p>
    </div>
  </div>

  <div class="box" onclick="window.location='#profession-section';">
    <div class="box-content" style="background-color: #09122C;">
      <p>Professional Competencies</p>
    </div>
  </div>
</section>

<!-- Programming Section -->
<div id="programming-section" class="programming-section">
  <h2>PROGRAMMING LANGUAGES</h2>
  <div class="skills-container">

    <div class="skill-box" style="background-color: #09122C;">
      <i class="fab fa-html5"></i>
      <p>HTML</p>
      <div class="skill-percent" data-percent="65%">
        <div class="skill-fill"></div>
       </div>
    </div>

    <div class="skill-box" style="background-color: #09122C;">
      <i class="fab fa-css3-alt"></i>
      <p>CSS</p>
      <div class="skill-percent" data-percent="50%">
        <div class="skill-fill"></div>
       </div>
    </div>

    <div class="skill-box" style="background-color: #09122C;">
      <i class="fab fa-java"></i>
      <p>Java</p>
      <div class="skill-percent" data-percent="40%">
        <div class="skill-fill"></div>
       </div>
    </div>

    <div class="skill-box" style="background-color: #09122C;">
      <i class="fab fa-js"></i>
      <p>JavaScript</p>
      <div class="skill-percent" data-percent="10%">
        <div class="skill-fill"></div>
       </div>
    </div>

    <div class="skill-box" style="background-color: #09122C;">
      <i class="fab fa-php"></i>
      <p>PHP</p>
      <div class="skill-percent" data-percent="45%">
        <div class="skill-fill"></div>
       </div>
    </div>

    <div class="skill-box" style="background-color: #09122C;">
      <i class="fas fa-code"></i>
      <p>C++</p>
      <div class="skill-percent" data-percent="70%">
        <div class="skill-fill"></div>
       </div>
    </div>

  </div>
</div>

<!-- Tools Section -->
<div id="tools-section" class="tools-section">
    <h2>TOOLS & APPLICATIONS</h2>

    <div class="tools-container">

        <div class="tool-box">
            <i class="fas fa-database"></i>
            <p class="tool-desc">A relational database management system used to store, organize, and retrieve data efficiently for web and software applications.</p>
            <div class="tool-name">MySQL</div>
        </div>

        <div class="tool-box">
            <i class="fab fa-github"></i>
            <p class="tool-desc">A platform for version control and collaboration that allows developers to manage code repositories, track changes, and work together on projects.</p>
            <div class="tool-name">GitHub</div>
        </div>

        <div class="tool-box">
            <i class="fas fa-database"></i>
            <p class="tool-desc">A visual tool for designing, modeling, and managing MySQL databases, making database structure easier to understand and implement.</p>
            <div class="tool-name">MySQL Workbench</div>
        </div>

        <div class="tool-box">
            <i class="fab fa-figma"></i>
            <p class="tool-desc">A web-based design tool for creating user interfaces, prototypes, and visual designs, helping plan and communicate UI/UX effectively.</p>
            <div class="tool-name">Figma</div>
        </div>

        <div class="tool-box">
            <i class="fas fa-code"></i>
            <p class="tool-desc">A versatile code editor with debugging, version control, and extensions for multiple programming languages, making coding more efficient and organized.</p>
            <div class="tool-name">Visual Studio Code</div>
        </div>

        <div class="tool-box">
            <i class="fas fa-server"></i>
            <p class="tool-desc">A local server environment that allows you to run PHP and MySQL applications on your computer for development and testing.</p>
            <div class="tool-name">XAMPP</div>
        </div>

    </div>
</div>

<!-- Design Section -->
<div id="design-section" class="design-section">
    <h2>SYSTEM DESIGN & IMPLEMENTATION</h2>

    <div class="design-container">
        <div class="design-box">
            <i class="fas fa-pencil-ruler design-icon"></i>
            <p class="design-desc">System planning and analysis</p>
        </div>
        <div class="design-box">
            <i class="fas fa-paint-brush design-icon"></i>
            <p class="design-desc">Front-end and back-end connectivity</p>
        </div>
        <div class="design-box">
            <i class="fas fa-object-ungroup design-icon"></i>
            <p class="design-desc">Designing system architecture and workflows</p>
        </div>
        <div class="design-box">
            <i class="fas fa-project-diagram design-icon"></i>
            <p class="design-desc">UI/UX design and prototyping with Figma</p>
        </div>
        <div class="design-box">
            <i class="fas fa-lightbulb design-icon"></i>
            <p class="design-desc">Database design and integration using MySQL</p>
        </div>
        <div class="design-box">
            <i class="fas fa-pencil-alt design-icon"></i>
            <p class="design-desc">Application testing, debugging, and 
deployment using XAMPP and GitHub</p>
        </div>
    </div>
</div>

<!-- Profession Section -->
<div id="profession-section" class="profession-section">
    <h2>PROFESSIONAL COMPETENCIES</h2>

    <div class="profession-container">

        <div class="profession-box">
            <i class="fas fa-brain profession-icon"></i>
            <p class="profession-desc">Problem-solving and analytical thinking</p>
        </div>

        <div class="profession-box">
            <i class="fas fa-user-circle profession-icon"></i>
            <p class="profession-desc">UI/UX awareness and user-centered design approach</p>
        </div>

        <div class="profession-box">
            <i class="fas fa-code profession-icon"></i>
            <p class="profession-desc">Code optimization and debugging</p>
        </div>

        <div class="profession-box">
            <i class="fas fa-project-diagram profession-icon"></i>
            <p class="profession-desc">System analysis and design thinking</p>
        </div>
    </div>
</div>

@endsection