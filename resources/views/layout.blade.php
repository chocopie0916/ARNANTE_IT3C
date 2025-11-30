<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Princess Arnante')</title>

  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Croissant+One&display=swap" rel="stylesheet">

  <!-- Custom Styles -->
  <link rel="stylesheet" href="{{ asset('css/layout.css') }}">

  <!-- Additional CSS from child views -->
  @yield('extra-css')
</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openModal(img) {
    document.getElementById("imgModal").style.display = "block";
    document.getElementById("modalImg").src = img.src;
}

function closeModal() {
    document.getElementById("imgModal").style.display = "none";
}
</script>



<body>
  
  <!-- Header -->
  <header>
    <nav>
      <a href="{{ route('home') }}">Home</a>
      <a href="{{ route('aboutme') }}">About Me</a>
      <a href="{{ route('skills') }}">Skills</a>
      <a href="{{ route('education') }}">Education</a>
      <a href="{{ route('projects.index') }}">Projects</a>
    </nav>
  </header>

  <!-- Main content -->
  <div class="container-fluid p-4">
      @yield('content')
  </div>

  <!-- Footer -->
  <footer>
    All Rights Reserved © {{ date('Y') }}
  </footer>


  <script>
  document.addEventListener('DOMContentLoaded', () => {
      const skillBoxes = document.querySelectorAll('.skill-box');

      const observer = new IntersectionObserver(entries => {
          entries.forEach(entry => {
              if(entry.isIntersecting){
                  const fill = entry.target.querySelector('.skill-fill');
                  const percent = entry.target.querySelector('.skill-percent').dataset.percent;
                  
                  // Animate width
                  fill.style.width = percent;
                  
                  // Animate number counting up
                  let current = 0;
                  const target = parseInt(percent);
                  const interval = setInterval(() => {
                      if(current >= target){
                          clearInterval(interval);
                      } else {
                          current++;
                          fill.textContent = current + '%';
                      }
                  }, 20);
              }
          });
      }, { threshold: 0.5 });

      skillBoxes.forEach(box => observer.observe(box));
  });
  </script>

</body>
</html>
