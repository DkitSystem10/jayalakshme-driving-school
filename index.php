<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>JAYALAKSHME HEAVY DRIVING SCHOOL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Driving School, Heavy Vehicle Training, LMV, HMV, Coimbatore">
    <meta name="description" content="Jayalakshme Heavy Driving School - Coimbatore's First Driving School, offering LMV, HMV, and refresher driving courses since 1951.">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Icon Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Bootstrap Stylesheet -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link href="assets/css/style.css" rel="stylesheet">
    <!-- Swiper Stylesheet -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>


    

    <style>
  
/* ========================
   SOCIAL MEDIA SIDEBAR
======================== */
.social-icons {
  position: fixed;
  top: 40%;
  right: 0;
  display: flex;
  flex-direction: column;
  gap: 12px;
  z-index: 9999;
}

.social-icons a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 45px;
  height: 45px;
  border-radius: 50%;
  background: #fff;        
  color: #333;             
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.social-icons a:hover {
  background: #007bff;     
  color: #fff;             
}

/* ========================
   MOBILE VIEW
======================== */
@media (max-width: 768px) {
  .social-icons {
    position: static;
    bottom: 0;
    right: 0;
    left: 0;
    width: 100%;
    flex-direction: row;
    justify-content: center;
    padding: 10px 0;
    background: #f8f9fa;
  }

  .social-icons a {
    width: 40px;
    height: 40px;
    margin: 0 6px;
    background: #fff;      
    color: #333;           
  }

  .social-icons a:hover {
    background: #007bff;
    color: #fff;
  }
}

/* ========================
   BRAND COLORS
======================== */
.social-icons a.facebook   { color: #1877F2; }
.social-icons a.facebook:hover   { background: #1877F2; color: #fff; }

.social-icons a.instagram  { color: #E4405F; }
.social-icons a.instagram:hover  { background: #E4405F; color: #fff; }

.social-icons a.linkedin   { color: #0A66C2; }
.social-icons a.linkedin:hover   { background: #0A66C2; color: #fff; }

.social-icons a.twitter    { color: #1DA1F2; }
.social-icons a.twitter:hover    { background: #1DA1F2; color: #fff; }

.social-icons a.youtube    { color: #FF0000; }
.social-icons a.youtube:hover    { background: #FF0000; color: #fff; }

.social-icons a.whatsapp   { color: #25D366; }
.social-icons a.whatsapp:hover   { background: #25D366; color: #fff; }

/* ========================
   UTILITY
======================== */
.justify-text {
  text-align: justify;
}

        /* ========================
           COURSE CARD STYLES
        ======================== */

        /* ================= COURSES CARD ================= */
.course-card {
  position: relative;
  overflow: hidden;
  border-radius: 12px;
  background: #fff;
  box-shadow: 0 4px 12px rgba(0, 123, 255, 0.25);  /* 🔹 Blue shadow */
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.course-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 8px 20px rgba(0, 123, 255, 0.45);  /* 🔹 Stronger on hover */
}

.course-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  display: block;
  border-radius: 12px;
}

/* ================= OVERLAY ================= */
.course-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  color: #fff;
  display: flex;
  flex-direction: column;
  justify-content: center;  
  align-items: center;     
  opacity: 0;
  transition: all 0.4s ease;
  text-align: center;
  padding: 15px;
  border-radius: 12px;
}

.course-card:hover .course-overlay {
  opacity: 1;
}

.course-overlay .btn {
  margin: 6px;
}

/* ================= OWL DOTS ================= */
.owl-dots {
  text-align: center;
  margin-top: 15px;
  display: flex;
  justify-content: center;
  flex-wrap: nowrap;
}

.owl-dot {
  display: inline-block;
}

.owl-dot span {
  width: 12px;
  height: 12px;
  margin: 5px;
  background: #ccc;
  display: block;
  border-radius: 50%;
  transition: 0.3s;
}

.owl-dot.active span {
  background: #007bff; /* 🔹 Blue for active */
}

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
  .course-card img {
    height: 180px;
  }
}

@media (max-width: 576px) {
  .course-card img {
    height: 150px;
  }
}
           
        * ------------------ Testimonial Responsive ------------------ */

.swiper {
  width: 100%;
  padding: 40px 0;
}

/* Default card look */
.testimonial-card {
  background: #fff;
  border-radius: 10px;
  padding: 20px;
  text-align: left;
  min-height: 260px;

  /* No shadow by default */
  box-shadow: none;
  transition: transform 0.3s ease, box-shadow 0.3s ease, opacity 0.3s ease;
}

/* Swiper slide effects */
.swiper-slide {
  transform: scale(0.9);
  opacity: 0.6;
  transition: transform 0.4s ease, opacity 0.4s ease;
}

/* Center active card → zoom in with shadow */




/* ------------------ Responsive Breakpoints ------------------ */

/* Tablets (2 cards per row) */
@media (max-width: 991.98px) {
  .testimonial-card {
    padding: 18px;
    min-height: 220px;
  }
  .testimonial-card p {
    font-size: 14px;
  }
  .swiper-slide-active {
    transform: scale(1.05);
  }
}

/* Mobiles (1 card per row) */
@media (max-width: 767.98px) {
  .testimonial-card {
    max-width: 90%;
    margin: 0 auto;
    padding: 16px;
    min-height: 200px;
  }
  .testimonial-card h4,
  .testimonial-card .author {
    font-size: 15px;
  }
  .testimonial-card p {
    font-size: 13px;
    line-height: 1.4;
  }
}

/* Very small phones */
@media (max-width: 479.98px) {
  .testimonial-card {
    max-width: 95%;
    padding: 12px;
    min-height: 180px;
  }
  .testimonial-card h4,
  .testimonial-card .author {
    font-size: 14px;
  }
  .testimonial-card p {
    font-size: 12px;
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
</head>
<body>
  


    <!-- ========================
     TOPBAR
======================== -->

<?php include 'includes/topbar.php'; ?>
   

    <!-- ========================
         NAVBAR
    ======================== -->
    <?php include 'includes/navbar.php'; ?>


    <!-- ========================
         HERO CAROUSEL
======================== -->
<div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="w-100" src="assets/img/carousel-1.jpg" alt="Learn Driving">

                <!-- Moving Car -->
                <img src="assets/img/Jayalakshme.png" class="moving-car" alt="Car" style="width:600px; height:auto;">


                <div class="carousel-caption">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-7">
                                <h1 class="display-2 text-light mb-5 animate__animated animate__bounce">
                                    Learn To Drive With Confidence
                                </h1>

                                <a href="contact.php" class="btn btn-primary py-sm-3 px-sm-5">Book Now</a>
                                <a href="#courses" class="btn btn-light py-sm-3 px-sm-5 ms-3">Our Courses</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img class="w-100" src="assets/img/carousel-2.jpg" alt="Safe Driving">

                <!-- Moving Car -->
                <!-- <img src="img/old.png" class="moving-car" alt="Car" style="width:180px; height:auto;"> -->

                <div class="carousel-caption">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-7">
                                <h1 class="display-2 text-light mb-5 animate__animated animate__bounce">
                                    Learn To Drive With Confidence
                                </h1>

                                <a href="contact.php" class="btn btn-primary py-sm-3 px-sm-5">Book Now</a>
                                <a href="#courses" class="btn btn-light py-sm-3 px-sm-5 ms-3">Our Courses</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ========================
         CSS for Moving Car
======================== -->
<style>
.moving-car {
    position: absolute;
    bottom: 10px;      /* adjust height from bottom */
    left: -200px;      /* start offscreen */
    width: 100px;       /* smaller car width */
    height: auto;      /* maintain proportion */
    z-index: 10;       /* ensure it appears above carousel image */
    animation: drive 8s linear infinite;
}
@keyframes drive {
    0% { left: -200px; }
    100% { left: 100%; } /* move across screen */
}
</style>


    <!-- ========================
         FACTS SECTION
    ======================== -->
    <div class="container-fluid facts py-5 pt-lg-0">
        <div class="container py-5 pt-lg-0">
            <div class="row gx-0">
                <!-- Fact 1 -->
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                    <div class="bg-white shadow d-flex align-items-center h-100 p-4" style="min-height:150px;">
                        <div class="d-flex align-items-start">
                            <div class="bg_color flex-shrink-0 btn-lg-square   d-flex align-items-center justify-content-center" style="width:56px;height:56px;border-radius:8px;">
                                <i class="fa fa-car text-white"></i>
                            </div>
                            <div class="ps-4">
                                <h5>Easy Driving Learn</h5>
                                <span>Step-by-step driving lessons with flexible timings.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Fact 2 -->
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="bg-white shadow d-flex align-items-center h-100 p-4" style="min-height:150px;">
                        <div class="d-flex align-items-start">
                            <div class="bg_color flex-shrink-0 btn-lg-square  d-flex align-items-center justify-content-center" style="width:56px;height:56px;border-radius:8px;">
                                <i class="fa fa-users text-white"></i>
                            </div>
                            <div class="ps-4">
                                <h5>Professional Instructors</h5>
                                <span>Certified instructors guiding with practical & theory knowledge.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Fact 3 -->
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.5s">
                    <div class="bg-white shadow d-flex align-items-center h-100 p-4" style="min-height:150px;">
                        <div class="d-flex align-items-start">
                            <div class="bg_color flex-shrink-0 btn-lg-square d-flex align-items-center justify-content-center" style="width:56px;height:56px;border-radius:8px;">
                                <i class="fa fa-file-alt text-white"></i>
                            </div>
                            <div class="ps-4">
                                <h5>Get Licence</h5>
                                <span>We assist in training + documentation till you get license.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- ========================
         ABOUT SECTION
    ======================== -->
<div class="container-xxl py-3" id="about">
    <div class="container">
        <!-- Centered Title -->
        <div class="text-center mb-3"> <!-- changed mb-5 → mb-3 -->
             <h3 class="color text-uppercase fw-bold">
    About Us
  </h3>
        </div>
        
        <div class="row g-5 align-items-center">
            <!-- About Image -->
            <div class="col-lg-6">
                <div style="height:500px;min-height:400px;max-height:700px;">
                    <img src="assets/img/FIRST-CAR-1.png" alt="Car Training" class="img-fluid w-100 h-100 rounded" style="object-fit:cover;">
                </div>
            </div>
            
            <!-- About Text -->
            <div class="col-lg-6 justify-text">
    <h2 class="display-6 mb-4">Established in 1951 - Coimbatore's First Driving School</h2>
    
    <p class="text-dark">Founded by <b>Mr. Veerapapillai</b> in 1951, Jayalakshme Heavy Driving School is Coimbatore's first driving school. In 1979, his son <b>Mr. C.V. Sundareswaran</b> expanded it to include heavy vehicle training and today serves as the State Secretary of the Tamil Nadu Light & Heavy Driving Schools Association.</p>
    
    <p class="text-dark">Under his leadership, along with his sons <b>Mr. S. Chakravarthy and Mr. S. Manoj Kumar</b>, the school has grown into one of the most trusted names in driving education. With the launch of <b>Society for Safe Roads (SSR)</b>, the institution actively promotes road safety awareness.</p>
    
    <p class="mb-4 text-dark">To date, the school has trained over 2,00,000 drivers, producing responsible and professional motorists.</p>

    <div class="row g-2 mb-4 pb-2 text-dark">
        <div class="col-sm-6"><i class="color fa fa-check  me-2"></i>Fully Licensed</div>
        <div class="col-sm-6"><i class="color fa fa-check  me-2"></i>Online Tracking</div>
        <div class="col-sm-6"><i class="color fa fa-check  me-2"></i>Affordable Fee</div>
        <div class="col-sm-6"><i class="color fa fa-check  me-2"></i>Best Trainers</div>
    </div>
</div>

        </div>
    </div>
</div>



    <!-- ========================
     COURSES SECTION (Owl Carousel)
======================== -->
<div class="container py-6" id="courses">
  <div class="text-center mb-5">
    <h3 class="color text-uppercase">Our Signature Training Programs</h3>
    <h1 class="display-6">Choose the path that suits your journey</h1>
  </div>

  <!-- Owl Carousel -->
  <div class="owl-carousel course-carousel">
    
    <!-- Course Item -->
    <div class="course-card h-100">
      <img src="assets/img/Bike.png" alt="Two Wheeler">
      <div class="bg-light text-center p-3"><h5 class="mt-2">Two Wheeler Training</h5></div>
      <div class="course-overlay text-center">
        <h5 class="text-warning">Two Wheeler Training</h5>
        <p>Scooter & Bike Licence</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#course1">Know More</button>
          <!-- <a href="appointment.php" class="btn btn-info btn-sm">Book Now</a> -->
        </div>
      </div>
    </div>

    <!-- Course Item -->
    <div class="course-card h-100">
      <img src="assets/img/car.png" alt="Light Motor Vehicle">
      <div class="bg-light text-center p-3"><h5 class="mt-2">Light Motor Vehicle</h5></div>
      <div class="course-overlay text-center">
        <h5 class="text-warning">Light Motor Vehicle</h5>
        <p>LMV Training & Licence</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#course2">Know More</button>
          <!-- <a href="appointment.php" class="btn btn-info btn-sm">Book Now</a> -->
        </div>
      </div>
    </div>

    <!-- Course Item -->
    <div class="course-card h-100">
      <img src="assets/img/lmv.png" alt="LMV Refresher">
      <div class="bg-light text-center p-3"><h5 class="mt-2">LMV Refresher</h5></div>
      <div class="course-overlay text-center">
        <h5 class="text-warning">LMV Refresher</h5>
        <p>Short-term refresher course</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#course3">Know More</button>
          <!-- <a href="appointment.php" class="btn btn-info btn-sm">Book Now</a> -->
        </div>
      </div>
    </div>

    <!-- Course Item -->
    <div class="course-card h-100">
      <img src="assets/img/Bus.png" alt="Heavy Motor Vehicle">
      <div class="bg-light text-center p-3"><h5 class="mt-2">Heavy Motor Vehicle</h5></div>
      <div class="course-overlay text-center">
        <h5 class="text-warning">Heavy Motor Vehicle</h5>
        <p>HMV Training & Licence</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#course4">Know More</button>
          <!-- <a href="appointment.php" class="btn btn-info btn-sm">Book Now</a> -->
        </div>
      </div>
    </div>

    <!-- Course Item -->
    <div class="course-card h-100">
      <img src="assets/img/first-aid.png" alt="First Aid Training">
      <div class="bg-light text-center p-3"><h5 class="mt-2">First Aid Training</h5></div>
      <div class="course-overlay text-center">
        <h5 class="text-warning">First Aid Training</h5>
        <p>First Aid Training & Licence</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#course5">Know More</button>
          <!-- <a href="appointment.php" class="btn btn-info btn-sm">Book Now</a> -->
        </div>
      </div>
    </div>

    <!-- Course Item -->
    <div class="course-card h-100">
      <img src="assets/img/Eicher.png" alt="HMV Refresher">
      <div class="bg-light text-center p-3"><h5 class="mt-2">HMV Refresher</h5></div>
      <div class="course-overlay text-center">
        <h5 class="text-warning">HMV Refresher Courses</h5>
        <p>HMV Refresher Training</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#course6">Know More</button>
          <!-- <a href="appointment.php" class="btn btn-info btn-sm">Book Now</a> -->
        </div>
      </div>
    </div>
    <!-- Course Item -->
    <div class="course-card h-100">
      <img src="assets/img/psv.png" alt="HMV Refresher">
      <div class="bg-light text-center p-3"><h5 class="mt-2">Public Service Vehicle</h5></div>
      <div class="course-overlay text-center">
        <h5 class="text-warning">Public Service Vehicle (PSV)</h5>
        <p>Public Service Vehicle (PSV) Badge Assistance</p>
        <div class="d-flex justify-content-center gap-2">
          <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#course7">Know More</button>
          <!-- <a href="appointment.php" class="btn btn-info btn-sm">Book Now</a> -->
        </div>
      </div>
    </div>
  </div>
  <!-- Modals -->
    <!-- Course 1 -->
    <div class="modal fade" id="course1" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">
               Motorcycle Training Courses  </h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
          </div>
          <div class="modal-body">
            <ul class="row">
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Moving</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Stopping</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Gear Changing</li>
              <li class="color col-md-6"> <i class="color fa fa-check  me-2"></i>Clutch Control</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> On-road Safety</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Pillion drive explanation</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Traffic Rules</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Overtaking</li>
              <li class="color col-md-6"> <i class="color fa fa-check  me-2"></i> Handling of curves</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Course 2 -->
    <div class="modal fade" id="course2" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">Light Motor Vehicle (LMV) Training and Licence</h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
          </div>
          <div class="modal-body">
            <ul class="row">
              <li class="color col-md-6"> Practical driving practice</li>
              <li class="color col-md-6"> Vehicle controls & pre driving check</li>
              <li class="color col-md-6"> Gear Changing</li>
              <li class="color col-md-6"> Road sense & manners</li>
              <li class="color col-md-6"> Over Taking</li>
              <li class="color col-md-6"> Uphill & Downhill driving</li>
              <li class="color col-md-6"> Skill Test</li>
              <li class="color col-md-6"> Traffic Driving</li>
              <li class="color col-md-6"> Reversing</li>
              <li class="color col-md-6"> Emergency stopping</li>
              <li class="color col-md-6"> Rules & Regulations</li>
              <li class="color col-md-6"> Driving Regulations</li>
              <li class="color col-md-6"> Control of Traffic</li>
              <li class="color col-md-6"> Offence & Penalties</li>
              <li class="color col-md-6"> Traffic Signal & Road Marking</li>
              <li class="color col-md-6"> Vehicle Mechanism</li>
              <li class="color col-md-6"> Traffic education</li>
              <li class="color col-md-6"> Prevention of accidents</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Course 3 -->
    <div class="modal fade" id="course3" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">LMV Refresher Course</h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
          </div>
          <div class="modal-body">
              <ul class="row">
          <li class="color col-md-6"> Practical driving practice</li>
          <li class="color col-md-6"> Gear Changing</li>
          <li class="color col-md-6"> Road sense & manners</li>
          <li class="color col-md-6"> Over Taking</li>
          <li class="color col-md-6"> Traffic Driving</li>
          <li class="color col-md-6"> Reversing</li>
          <li class="color col-md-6"> Emergency stopping</li>
          <li class="color col-md-6"> Rules & Regulations</li>
          <li class="color col-md-6"> Driving Regulations</li>
          <li class="color col-md-6"> Control of Traffic</li>
          <li class="color col-md-6"> Offence & Penalties</li>
          <li class="color col-md-6"> Traffic Signal & Road Marking</li>
          <li class="color col-md-6"> Vehicle Mechanism</li>
          <li class="color col-md-6"> Traffic education</li>
          <li class="color col-md-6"> Prevention of accidents</li>
        </ul>
        </div>
        </div>
      </div>
    </div>
    <!-- Course 4 -->
    <div class="modal fade" id="course4" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">Heavy Motor Vehicle (HMV) Training and licence </h5>
           <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
          </div>
          <div class="modal-body">
              <ul class="row">
          <li class="color col-md-6"> Vehicle controls & pre driving check-At our own Dedicated Scientific Range</li>
          <li class="color col-md-6"> Gear Changing</li>
          <li class="color col-md-6"> Over taken & taking procedures</li>
          <li class="color col-md-6">Junction approach</li>
          <li class="color col-md-6"> Handling of curves</li>
          <li class="color col-md-6">Lane Practice</li>
          <li class="color col-md-6">Uphill & Downhill driving</li>
          <li class="color col-md-6">Vehicle Mechanism</li>
          <li class="color col-md-6"> Traffic Education</li>
          <li class="color col-md-6"> Prevention of accidents</li>
        </ul>
        </div>
        </div>
      </div>
    </div>
    <!-- Course 5 -->
    <div class="modal fade" id="course5" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">HMV Refresher Course</h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
          </div>
          <div class="modal-body">
              <ul class="row">
          <li class="color col-md-6"> Practical driving practice</li>
          <li class="color col-md-6"> Gear Changing</li>
          <li class="color col-md-6"> Road sense & manners</li>
          <li class="color col-md-6">  Over Taking</li>
          <li class="color col-md-6"> Traffic Driving</li>
          <li class="color col-md-6"> Reversing</li>
          <li class="color col-md-6"> Emergency stopping</li>
          <li class="color col-md-6"> Rules & Regulations</li>
          <li class="color col-md-6"> Driving Regulations</li>
          <li class="color col-md-6"> Control of Traffic</li>
          <li class="color col-md-6"> Offence & Penalties</li>
          <li class="color col-md-6"> Traffic Signal & Road Marking</li>
          <li class="color col-md-6"> Vehicle Mechanism</li>
          <li class="color col-md-6"> Traffic education</li>
          <li class="color col-md-6"> Prevention of accidents</li>
        </ul>
        </div>
        </div>
      </div>
    </div>
    <!-- Course 6 -->
    <div class="modal fade" id="course6" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">First Aid Training</h5>
           <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
          </div>
          <div class="modal-body">
              <ul class="row">
          <li class="color col-md-6">Junction approach</li>
          <li class="color col-md-6">Handling of curves</li>
          <li class="color col-md-6">Over Taking & Taken</li>
          <li class="color col-md-6">Traffic education</li>
          <li class="color col-md-6">Prevention of accidents</li>
        </ul>
        </div>
        </div>
      </div>
    </div>
     <!-- Course 7 -->
    <div class="modal fade" id="course7" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-danger">Public Service Vehicle (PSV) Badge Assistance</h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
          </div>
          <div class="modal-body">
              <ul class="row">
          <li class="color col-md-6"> Guidance for PSV application process</li>
          <li class="color col-md-6"> Document verification support</li>
          <li class="color col-md-6"> Medical fitness certificate assistance</li>
          <li class="color col-md-6"> Traffic police clearance guidance</li>
          <li class="color col-md-6"> RTO application form filling</li>
          <li class="color col-md-6"> Badge issuance follow-up</li>
          <li class="color col-md-6"> Renewal & revalidation support</li>
          <li class="color col-md-6">Rules & regulations briefing</li>
          <li class="color col-md-6"> End-to-end process assistance</li>
        </ul>
        </div>
        </div>
      </div>
    </div>
</div>



    <!-- ========================
         FEATURES SECTION
    ======================== -->
    <div class="container-xxl py-3" id="features">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <h4 class="color text-uppercase mb-2">Why Choose Us!</h4>
                    <h1 class="display-6 mb-4 text-dark">Where Experience Meets Confidence on the Road</h1>
                    <p class="mb-5 text-dark">With more than 70 years of expertise, our institution is a driving education landmark that has been relied upon for heavy vehicle training and RTO supervision by generations.  Our qualified instructors are renowned for their professionalism, patience, and sincere warmth.</p>
                    <div class="row gy-3 gx-4">
                        <div class="col-sm-6 text-dark"><i class="color fa fa-check  me-2"></i>Decades of Experience</div>
                        <div class="col-sm-6 text-dark"><i class="color fa fa-check  me-2"></i>Patient, Certified Trainers</div>
                        <div class="col-sm-6 text-dark"><i class="color fa fa-check  me-2"></i>Prime Locations & Flexibility</div>
                        <div class="col-sm-6 text-dark"><i class="color fa fa-check me-2"></i>Quality & RTO Expertise</div>
                        <div class="col-sm-6 text-dark"><i class="color fa fa-check  me-2"></i>Trusted by Learners</div>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
  <div class="position-relative overflow-hidden pe-lg-5 pt-lg-5 h-100" style="min-height:400px;">
    
    <!-- Background Image -->
    <img class="position-absolute w-100 h-100 img-fluid" 
         src="assets/img/vechile1.png" 
         alt="About" 
         style="object-fit:cover;">
    
    <!-- Small Overlay Image -->
    <img class="position-absolute top-0 end-0 bg-white p-2 img-fluid overlay-img" 
         src="assets/img/about-2.jpg" 
         alt="Trainer">
  
  </div>
</div>

            </div>
        </div>
    </div>
<style>
/* Overlay image style */
.overlay-img {
  width: 200px;
  height: 200px;
  object-fit: cover;
}

/* Tablet view */
@media (max-width: 991px) {
  .overlay-img {
    width: 150px;
    height: 150px;
    top: 10px;
    right: 10px;
  }
}

/* Mobile view */
@media (max-width: 576px) {
  .overlay-img {
    width: 100px;
    height: 100px;
    top: 10px;
    right: 10px;
  }
}
</style>
    <!-- Team Start -->
    <div class="container-xxl py-6">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 700px;">
                <h4 class="color text-uppercase mb-2">Built on Trust, Driven by Experience</h4>
                <h4 class="display-6 mb-4">A family legacy shaping confident drivers since 1951</h4>
            </div>
            <div class="row g-0 team-items">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item position-relative">
                        <div class="position-relative">
                            <img class="img-fluid" src="assets\img\Veerapapillai.png" alt="">
                        </div>
                        <div class="bg-light text-center p-4">
                            <h5 class="mt-2">C.Veerapapillai(Late) </h5>
                            <span class="fw-bolder">Founder</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item position-relative">
                        <div class="position-relative">
                            <img class="img-fluid" src="assets\img\Sundareswaran.png" alt="">
                            
                        </div>
                        <div class="bg-light text-center p-4">
                            <h5 class="mt-2">C.V.Sundareswaran</h5>
                            <span class="fw-bolder">Chairman</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item position-relative">
                        <div class="position-relative">
                            <img class="img-fluid" src="assets\img\Chakravarthy.png" alt="">
                            
                        </div>
                        <div class="bg-light text-center p-4">
                            <h5 class="mt-2">S.Chakravarthy</h5>
                            <span class="fw-bolder">Executive Manager</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item position-relative">
                        <div class="position-relative">
                            <img class="img-fluid" src="assets\img\ManojKumar.png" alt="">
                            
                        </div>
                        <div class="bg-light text-center p-4">
                            <h5 class="mt-2">S.ManojKumar</h5>
                            <span class="fw-bolder">Executive Manager</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->

    <!-- Testimonial Section Start -->
    <div class="container my-3">
      
      <h4 class="color text-uppercase text-center  mb-2">Tesimonial</h4>
        <h2 class="text-center mb-4">Journeys of Our Learners</h2>

        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                <!-- Testimonial 1 -->
              <div class="swiper-slide">
  <div class="testimonial-card">
    <div class="author-info">
      <img src="assets/img/author.png" alt="author" class="author-photo">
      <span class="author">Nandhitha</span>
    </div>
    <div class="rating-time">
      <div class="stars">★★★★★</div>
      <span class="time">8 months ago</span>
    </div>

    <p><strong>The staff is polite and the location is convenient</strong></p>
    <p>Highly recommended for anyone wanting to learn driving skills!</p>

    
  </div>
</div>

    <!-- Testimonial 2 -->
        <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="author-info">
                        <img src="assets/img/author.png" alt="author" class="author-photo">

                        <span class="author">Sinraj</span>
                      </div>
                      <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">1 year ago</span>
                        </div>
                        <p><strong>"It was a nice experience and the training was very good."</strong></p>
                      <p>I learned driving within 10 days and got my licence without any trouble. 
                        Thanks to Jayalakshmi Heavy Driving School!</p>              
                        
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="author-info">
                        <img src="assets/img/ajith.png" alt="author" class="author-photo">

                        <span class="author">Ajith Kumar</span>
                      </div>
                      <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">1 month ago</span>
                        </div>

                        <p><strong>"I had a great experience at Jayalakshmi Driving School."</strong></p>
                        <p>The instructors were friendly and helpful, and I gained confidence in driving through their clear guidance.</p>
                          
                        
                    </div>
                </div>

                <!-- Testimonial 4 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                      <div class="author-info">
                        <img src="assets/img/praveen.png" alt="author" class="author-photo">

                        <span class="author">Praveen Kumar M</span>
                        </div>
                        <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">1 Year ago</span>
                        </div>

                          <p><strong>"Wonderful teaching from experienced staff."</strong></p>
                          <p>I gained more and more knowledge about driving. ✨ Worthwhile payment for quality 💯</p>
                        
                        
                    </div>
                </div>

                <!-- Testimonial 5 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="author-info">
                        <img src="assets/img/vengat.png" alt="author" class="author-photo">

                        <span class="author">Vengat Periyasamy</span>
                        </div>
                        <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">1 Year ago</span>
                        </div>
                        <p><strong>"Excellent driving coaching and super guidance."</strong></p>
                        <p>It was a nice experience, and I got trained effectively. Join now and experience your driving journey!</p>
                        
                        
                    </div>
                </div>

                <!-- Testimonial 6 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="author-info">
                        <img src="assets/img/shima.png" alt="author" class="author-photo">

                        <span class="author">Shimna Padmanabhan</span>
                      </div>
                      <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">4 years ago</span>
                        </div>
                        <p><strong>"One of the best driving schools in town."</strong></p>
                        <p>Very professional, and I highly recommend this institute for all beginners.</p>
                        
                        
                    </div>
                </div>

                <!-- Testimonial 7 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="author-info">
                        <img src="assets/img/nancy.png" alt="author" class="author-photo">

                        <span class="author">Nancy Immaculate</span>
                        </div> 
                        <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">4 Years ago</span>
                        </div>
                        <p><strong>"Right place to learn driving."</strong></p>
                        <p>Professional way of teaching with good business etiquettes.</p>
                          
                        
                    </div>
                </div>

                <!-- Testimonial 8 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="author-info">
                        <img src="assets/img/janani.png" alt="author" class="author-photo">

                        <span class="author">Janani Prabakaran</span>
                        </div>
                        <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">8 years ago</span>
                        </div>
                        <p><strong>"Excellent driving school, best in cost and training."</strong></p>
                        <p>They made me confident and skilled in driving. Thank you, Jayalakshmi Driving School!</p>
                          
                        
                    </div>
                </div>

                <!-- Testimonial 9 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="author-info">
                        <img src="assets/img/sunil.png" alt="author" class="author-photo">

                        <span class="author">Sunil kumar Natrajan</span>
                        </div>
                        <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">1 year ago</span>
                        </div>
                        <p><strong>"Got all the support from the teaching staff."</strong></p>
                      <p>I received my license without any hurdles.</p>
                        
                        
                    </div>
                </div>

                <!-- Testimonial 10 -->
                <div class="swiper-slide">
                    <div class="testimonial-card">
                        <div class="author-info">
                        <img src="assets/img/sangeetha.png" alt="author" class="author-photo">

                        <span class="author">Sangeetha S</span>
                                          </div>
                    <div class="rating-time">
                          <div class="stars">★★★★★</div>
                          <span class="time">1 Year ago</span>
                        </div>
                        <p><strong>"Excellent instructor and polite staff."</strong></p>
                        <p>Training is worth the money.</p>
                     </div>
                    </div>
                  </div>
                 </div>
              
                 </div>
                   <!-- WhatsApp floating button -->
<a href="https://wa.me/REPLACE_WITH_NUMBER?text=Hello%20I%20need%20info" 
   class="whatsapp-float" 
   target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
  <i class="bi bi-whatsapp" aria-hidden="true"></i>
</a>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

       <?php include 'includes/footer.php'; ?>

    <!-- Back to Top -->
    <!-- <a href="#" class="btn btn-lg btn-info btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a> -->


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

     
    <script src="js/main.js"></script> 
    
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- jQuery + Bootstrap + Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
 <script>
    window.addEventListener("load", function(){
      document.getElementById("loader").style.display = "none";
      document.getElementById("content").style.display = "block";
    });
  </script>

<!-- Swiper CSS -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Scripts -->
 
<script>

  
  

$(document).ready(function(){
  // Owl Carousel (if used elsewhere)
  $(".course-carousel").owlCarousel({
    loop: true,
    margin: 20,
    autoplay: true,
    autoplayTimeout: 3000,
    autoplayHoverPause: true,
    dots: true,
    nav: false,
    navText: [
      '<span class="carousel-control-prev-icon"></span>',
      '<span class="carousel-control-next-icon"></span>'
    ],
    responsive:{
      0:{ items:1 },
      576:{ items:2 },
      768:{ items:2 },
      992:{ items:3 },
      1200:{ items:4 }
    }
  });
});

var swiper = new Swiper(".mySwiper", {
  loop: true,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },
  centeredSlides: true,   // Keep center focus
  slidesPerView: 3,       // Default (desktop)
  spaceBetween: 20,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },


  // 🔹 Responsive breakpoints
  breakpoints: {
    0: { // Mobile
      slidesPerView: 1,
      spaceBetween: 10,
    },
    576: { // Tablet
      slidesPerView: 2,
      spaceBetween: 15,
    },
    992: { // Desktop
      slidesPerView: 3,
      spaceBetween: 20,
    }
  },

  on: {
    slideChangeTransitionEnd: function () {
      document.querySelectorAll(".swiper-slide").forEach((el) => {
        el.style.transform = "scale(0.9)";
        el.style.boxShadow = "none";
        el.style.border = "1px solid #ddd";
      });

      let active = document.querySelector(".swiper-slide-active");
      if (active) {
        active.style.transform = "scale(1.05)";
        active.style.boxShadow = "0 6px 20px rgba(0,0,0,0.2)";
      }
    },
  },
});

// Initial zoom for first slide
window.addEventListener("load", () => {
  let active = document.querySelector(".swiper-slide-active");
  if (active) {
    active.style.transform = "scale(1.05)";
    active.style.boxShadow = "0 6px 20px rgba(0,0,0,0.2)";
  }
});


</script>
<script>
  window.addEventListener("load", function() {
    const loader = document.getElementById("car-loader");
    setTimeout(() => {
      loader.classList.add("hide");
    }, 15000); // same as animation time
  });
</script>

</html>
