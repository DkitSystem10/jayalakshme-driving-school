<?php
// Future la dynamic data use panna header/footer include panna easy
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Drivin - Driving School Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<style>
  .color {
        color: #0d6efd !important;
    }
/* Gallery Card */
.gallery-card {
  position: relative;
  width: 100%;
  height: 220px;
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
  /* Main shadow */
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2),
              0 12px 25px rgba(0, 0, 0, 0.15);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Hover effect */
.gallery-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3),
              0 20px 40px rgba(0, 0, 0, 0.25);
}

/* Image */
.gallery-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  border-radius: 12px; /* match card */
}

/* Overlay text */
.gallery-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  padding: 10px;
  background: rgba(13, 110, 253, 0.9); /* bootstrap blue */
  color: #fff;
  text-align: center;
  transform: translateY(100%);
  transition: transform 0.3s ease;
  border-radius: 0 0 12px 12px;
}

/* Show text on hover */
.gallery-card:hover .gallery-overlay {
  transform: translateY(0);
}

/* Grid Layout */
.gallery-container {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

/* Tablet */
@media (max-width: 991px) {
  .gallery-container {
    grid-template-columns: repeat(2, 1fr);
  }
}

/* Mobile */
@media (max-width: 576px) {
  .gallery-container {
    grid-template-columns: 1fr;
  }
}
.whatsapp-float {
    width: 70px;
    height: 70px;
    background-color: #25D366;   /* WhatsApp green */
    border-radius: 50%;          /* Perfect circle */
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;              /* White icon */
    font-size: 40px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    border: none;
}

/* Hover effect with pop-up animation only */
.whatsapp-float:hover {
    transform: translateY(-8px) scale(1.15);  /* Jump + zoom */
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3); /* Glow/shadow */
}

/* hide original back-to-top if present */
.back-to-top { display: none !important; }

/* small-screen tweak (optional) */
@media (max-width: 480px) {
  .whatsapp-float { right: 14px; bottom: 14px; width: 50px; height: 50px; }
  .whatsapp-float i { font-size: 20px; }
}

</style>
<body>
     <!-- ========================
         SPINNER
    ======================== -->
    <?php include 'includes/header.php'; ?>

    <?php include 'includes/topbar.php'; ?>

   <!-- ========================
         NAVBAR
    ======================== -->
    <?php include 'includes/navbar.php'; ?>



    <!-- Page Header Start -->
    <div class="container-fluid page-header py-6 my-6 mt-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center">
            <h1 class="display-4 py-4 text-white animated slideInDown mb-4">Gallery</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                    <li class="color breadcrumb-item  active" aria-current="page">Gallery</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- ========================
        GALLERY SECTION
======================== -->
<div class="container my-3">
  <h3 class="color text-info text-uppercase mb-2 text-center">Gallery</h3>
  <h2 class="text-center mb-4">Our Driving School Moments</h2>

  <div class="gallery-container py-2">
    <!-- Card 1 -->
    <div class="gallery-card">
      <img src="assets/img/gallery_1.jpg" alt="Gallery 1">
      <div class="gallery-overlay">
        <h6>Driving Practice</h6>
        <p>Engine Mechanism Class</p>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="gallery-card">
      <img src="assets/img/gallery_2.jpg" alt="Gallery 2">
      <div class="gallery-overlay">
        <h6>Training</h6>
        <p>Flat Type Change Techniques</p>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="gallery-card">
      <img src="assets/img/gallery_3.jpg" alt="Gallery 3">
      <div class="gallery-overlay">
        <h6>Practice</h6>
        <p>Cut Section Engine Class</p>
      </div>
    </div>

    <!-- Card 4 -->
    <div class="gallery-card">
      <img src="assets/img/gallery_4.jpg" alt="Gallery 4">
      <div class="gallery-overlay">
        <h6>ClassRoom Training</h6>
        <p>Traffic Signal Class</p>
      </div>
    </div>

    <!-- Card 5 -->
    <div class="gallery-card">
      <img src="assets/img/gallery_5.jpg" alt="Gallery 5">
      <div class="gallery-overlay">
        <h6>Awareness Session</h6>
        <p>Accident Awareness in College</p>
      </div>
    </div>

    <!-- Card 6 -->
    <div class="gallery-card">
      <img src="assets/img/gallery_6.jpg" alt="Gallery 6">
      <div class="gallery-overlay">
        <h6>Road Safety Awareness</h6>
        <p>Awareness Today, Safety Tomorrow</p>
      </div>
    </div>

    <!-- Card 7 -->
    <div class="gallery-card">
      <img src="assets/img/gallery_7.jpg" alt="Gallery 7">
      <div class="gallery-overlay">
        <h6>Friendly Staff</h6>
        <p>Always Supportive</p>
      </div>
    </div>

    <!-- Card 8 -->
    <div class="gallery-card">
      <img src="assets/img/gallery_8.jpg" alt="Gallery 8">
      <div class="gallery-overlay">
        <h6>Guidance</h6>
        <p>Your Road to Safe Driving</p>
      </div>
    </div>
  </div>
</div>

<br>
        <!-- WhatsApp floating button -->
<a href="https://wa.me/REPLACE_WITH_NUMBER?text=Hello%20I%20need%20info" 
   class="whatsapp-float" 
   target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
  <i class="bi bi-whatsapp" aria-hidden="true"></i>
</a>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

       <?php include 'includes/footer.php'; ?>


   
    <!-- Back to Top -->
     
    <a href="#" class="btn btn-lg btn-info btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
