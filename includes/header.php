<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Drivin - Jeyalakshme Heavy Driving School</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- CSS Libraries -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Bootstrap & Custom CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body>
  
    <!-- SPINNER -->
    <div id="spinner" aria-hidden="true">
      <div class="spinner-content">
        <img src="assets/img/stree.png" alt="Steering Wheel" class="steering" width="170" height="170">
      </div>
    </div>

    <style>
      /* ensure full-height and no default body margin */
      html, body {
        height: 100%;
        margin: 0;
      }

      /* Fullscreen spinner overlay (centered) */
      #spinner {
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
       background: rgba(255, 255, 255, 0);
        backdrop-filter: blur(2px);          /* blur background */
        -webkit-backdrop-filter: blur(2px);  /* Safari support */
        transition: opacity 0.5s ease;       /* smooth fade */
      }

      /* Spinner inner box */
      .spinner-content {
        text-align: center;
        pointer-events: none;
      }

      /* Steering animation (rotate continuously until removed) */
      .steering {
        animation: steer 0.6s ease-in-out infinite;
        transform-origin: center;
      }
      @keyframes steer {
        0%   { transform: rotate(0deg); }
        25%  { transform: rotate(-25deg); }
        50%  { transform: rotate(0deg); }
        75%  { transform: rotate(25deg); }
        100% { transform: rotate(0deg); }
      }

      /* smooth hide */
      #spinner.hide {
        opacity: 0;
        pointer-events: none;
      }

      /* responsive */
      @media (max-width: 992px) {
        .steering { width: 120px; }
      }
      @media (max-width: 576px) {
        .steering { width: 90px; }
      }
    </style>

    <script>
      window.addEventListener("DOMContentLoaded", function() {
        // after 2s hide spinner
        setTimeout(function() {
          const spinner = document.getElementById("spinner");
          spinner.classList.add("hide");

          setTimeout(function() {
            spinner.style.display = "none";
          }, 300); // wait for fade-out transition
        }, 550); // spinner visible for 2s
      });
    </script>
</body>
</html>
