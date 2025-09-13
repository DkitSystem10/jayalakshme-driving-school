<?php
// courses.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Courses - JAYALAKSHME HEAVY DRIVING SCHOOL</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap & Custom CSS -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- Inline Custom Styling -->
    <style>
        .color { color: #0d6efd !important; }
        /* Navbar sticky + scroll effect */
        .navbar {
          transition: all 0.3s ease-in-out;
        }
        .navbar.scrolled {
          background: #0d6efd !important;
          box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .navbar.scrolled .nav-link,
        .navbar.scrolled .navbar-brand {
          color: #fff !important;
        }
       /* ========================
   

        /* .syllabus-img { max-width: 80%; }
        @media (min-width: 768px) { .syllabus-img { max-width: 100%; } }
        .modal-footer { display: flex; justify-content: flex-end; padding: 10px; }
        .book-now { background-color: #ff4d4d; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .book-now:hover { background-color: #e60000; } */

        /* Footer */
        .footer {
          background-color: #092139;
          padding: 15px 0;
        }
        .footer p, .footer span {
          margin: 0;
          font-size: 14px;
          color: #ffffff;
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
    <style>
       .color {
  color: #0d6efd !important;
}

/* Course Card */
.course-card {
  perspective: 1000px;
  border-radius: 12px;
  position: relative;
  width: 100%;
  min-height: 320px; /* allow expansion */
  background: #fff;
  box-shadow: 0 8px 20px rgba(13, 110, 253, 0.4);
  transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
  overflow: visible; /* so text not clipped */
}

/* Hover lift */
.course-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 28px rgba(13, 110, 253, 0.6);
}

/* Inner flip wrapper */
.course-card-inner {
  position: relative;
  width: 100%;
  min-height: 100%;
  transition: transform 0.8s;
  transform-style: preserve-3d;
}

/* Flip */
.course-card:hover .course-card-inner {
  transform: rotateX(180deg);
}

/* Front & Back common */
.course-card-front,
.course-card-back {
  position: absolute;
  width: 100%;
  min-height: 100%;
  backface-visibility: hidden;
  border-radius: 12px;
  overflow: hidden;
  top: 0;
  left: 0;
}

/* Front side */
.course-card-front {
  display: flex;
  flex-direction: column;
  justify-content: space-between; /* pushes text down */
  height: 100%; /* ensures full height */
  background: #fff;
}

.course-card-front img {
  width: 100%;
  height: 240px; /* fixed height */
  object-fit: cover; /* fills without white space */
}

.course-card-front .bg-light {
  padding: 12px;
  text-align: center;
  flex-grow: 1; /* makes sure this part expands if needed */
}

/* Back side */
.course-card-back {
  transform: rotateX(180deg);
  background: #0d6efd;
  color: #fff;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 16px;
}

/* Responsive */
@media (max-width: 768px) {
  .course-card {
    min-height: 280px;
  }
  .course-card-front img {
    max-height: 150px;
  }
}

@media (max-width: 576px) {
  .course-card {
    min-height: 240px;
  }
  .course-card-front img {
    max-height: 120px;
  }
  .course-card-back h5 {
    font-size: 14px;
  }
  .course-card-back p {
    font-size: 12px;
  }
}


/* Extra Styling */
.syllabus-img {
  max-width: 80%;
}
@media (min-width: 768px) {
  .syllabus-img {
    max-width: 100%;
  }
}
.modal-footer {
  display: flex;
  justify-content: flex-end; /* aligns button to right */
  padding: 10px;
}

.book-now {
  background-color: #ff4d4d;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: bold;
}

.book-now:hover {
  background-color: #e60000;
}

    </style>
</head>

<body>
  <?php include 'includes/topbar.php'; ?>
  <?php include 'includes/navbar.php'; ?>

  <!-- Page Header -->
  <div class="container-fluid page-header py-6 my-6 mt-0 text-center bg-dark text-white">
      <h1 class="display-4 py-4 text-white animated slideInDown mb-4">Courses</h1>
      <nav aria-label="breadcrumb">
          <ol class="breadcrumb justify-content-center mb-0">
              <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
              <li class="color breadcrumb-item active">Courses</li>
          </ol>
      </nav>
  </div>
  <!-- Page Header End -->
<!-- Courses Section Start -->
<div class="container py-3">
  <div class="text-center mb-5">
    <h3 class="color text-uppercase">Trending Courses</h3>
    <h1 class="display-6">Choose Your Training Program</h1>
  </div>

  <div class="row g-4">
    <!-- Course 1 -->
    <div class="col-lg-4 col-md-6">
      <div class="course-card">
        <div class="course-card-inner">
          <!-- Front -->
          <div class="course-card-front">
            <img src="assets/img/bike.png" alt="Bike">
            <div class="bg-light text-center p-3">
              <h5 class="mt-2">Two Wheeler Training</h5>
            </div>
          </div>
          <!-- Back -->
          <div class="course-card-back">
            <h5 class="text-light fw-bold">Two Wheeler Training</h5>
            <p>Duration: (10 Days)</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#course1">Know More</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Course 2 -->
    <div class="col-lg-4 col-md-6">
      <div class="course-card">
        <div class="course-card-inner">
          <!-- Front -->
          <div class="course-card-front">
            <img src="assets/img/car.png" alt="LMV">
            <div class="bg-light text-center p-3">
              <h5 class="mt-2">Light Motor Vehicle</h5>
            </div>
          </div>
          <!-- Back -->
          <div class="course-card-back">
            <h5 class="text-light fw-bold">Light Motor Vehicle (LMV)</h5>
            <p>Duration: (15 Days)</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#course2">Know More</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Course 3 -->
    <div class="col-lg-4 col-md-6">
      <div class="course-card">
        <div class="course-card-inner">
          <!-- Front -->
          <div class="course-card-front">
            <img src="assets/img/lmv.png" alt="LMV Refresher">
            <div class="bg-light text-center p-3">
              <h5 class="mt-2">LMV / HMV Refresher</h5>
            </div>
          </div>
          <!-- Back -->
          <div class="course-card-back">
            <h5 class="text-light fw-bold">LMV / HMV Refresher</h5>
            <p>Refresher Course</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#course3">Know More</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Next Row -->
  <div class="row mt-4 g-4">
    <!-- Course 4 -->
    <div class="col-lg-4 col-md-6">
      <div class="course-card">
        <div class="course-card-inner">
          <!-- Front -->
          <div class="course-card-front">
            <img src="assets/img/Bus.png" alt="HMV">
            <div class="bg-light text-center p-3">
              <h5 class="mt-2">Heavy Motor Vehicle</h5>
            </div>
          </div>
          <!-- Back -->
          <div class="course-card-back">
            <h5 class="text-light fw-bold">Heavy Motor Vehicle (HMV)</h5>
            <p>Training & License</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#course4">Know More</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Course 5 -->
    <div class="col-lg-4 col-md-6">
      <div class="course-card">
        <div class="course-card-inner">
          <!-- Front -->
          <div class="course-card-front">
            <img src="assets/img/first-aid.png" alt="LMV">
            <div class="bg-light text-center p-3">
              <h5 class="mt-2">First Aid Training</h5>
            </div>
          </div>
          <!-- Back -->
          <div class="course-card-back">
            <h5 class="text-light fw-bold">First Aid Training</h5>
            <p>Duration: (15 Days)</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#course5">Know More</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Course 6 -->
    <div class="col-lg-4 col-md-6">
      <div class="course-card">
        <div class="course-card-inner">
          <!-- Front -->
          <div class="course-card-front">
            <img src="assets/img/psv.png" alt="LMV">
            <div class="bg-light text-center p-3">
              <h5 class="mt-2">Public Service Vehicle (PSV) </h5>
            </div>
          </div>
          <!-- Back -->
          <div class="course-card-back">
            <h5 class="text-light fw-bold">Public Service Vehicle (PSV) Badge Assistance </h5>
            <p>Duration: (15 Days)</p>
            <div class="d-flex justify-content-center gap-2">
              <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#course6">Know More</button>
            </div>
          </div>
        </div>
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
            <h5 class="modal-title text-danger"> Motorcycle Training Courses  </h5>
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
            <h5 class="modal-title text-danger"> Light Motor Vehicle (LMV) Training </h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
            
          </div>
          <div class="modal-body">
            <ul class="row">
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Practical driving practice</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Vehicle controls & pre driving check</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Gear Changing</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Road sense & manners</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Over Taking</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Uphill & Downhill driving</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Skill Test</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Traffic Driving</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Reversing</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Emergency stopping</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Rules & Regulations</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Driving Regulations</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Control of Traffic</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Offence & Penalties</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Traffic Signal & Road Marking</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Vehicle Mechanism</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Traffic education</li>
              <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Prevention of accidents</li>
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
            <h5 class="modal-title text-danger"> LMV / HMV Refresher Course</h5>

           <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
            
          </div>
          <div class="modal-body">
              <ul class="row">
         <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Practical driving practice</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Gear Changing</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Road sense & manners</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Over Taking</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Traffic Driving</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Reversing</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Emergency stopping</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Rules & Regulations</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Driving Regulations</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Control of Traffic</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Offence & Penalties</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Traffic Signal & Road Marking</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Vehicle Mechanism</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Traffic education</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Prevention of accidents</li>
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
            <h5 class="modal-title text-danger"> Heavy Motor Vehicle (HMV) Training </h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
            
          </div>
          <div class="modal-body">
              <ul class="row">
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Vehicle Controls & Pre-Drive Check </li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Gear Changing & Handling</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Overtaking & Lane Procedures</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Junction Approach & Traffic Education</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Handling Curves, Uphill & Downhill Driving</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Vehicle Mechanism Awareness</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Accident Prevention & Safety Practices</li>
          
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
            <h5 class="modal-title text-danger"> First Aid Training</h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
            
          </div>
          <div class="modal-body">
              <ul class="row">
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Basic life support (CPR techniques)</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Controlling bleeding & applying bandages</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Managing fractures & sprains</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Handling burns & electric shocks</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Safe shifting of accident victims</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i>Emergency response for road accidents</li>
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
            <h5 class="modal-title text-danger"> Public Service Vehicle (PSV) Badge Assistance</h5>
            <div class="d-flex align-items-center gap-2">
          <!-- Book Now Button -->
          <a href="contact.php#contact-form" class="btn btn-sm btn-danger">Book Now</a>
          
          <!-- Close Button -->
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
            
          </div>
          <div class="modal-body">
              <ul class="row">
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Guidance on eligibility criteria</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Required RTO forms and documents</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Medical fitness certificate assistance</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Police verification guidance</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> Training on passenger safety & traffic rules</li>
          <li class="color col-md-6"><i class="color fa fa-check  me-2"></i> End-to-end follow-up until badge issuance</li>
          
        </ul>
        </div>
        </div>
      </div>
    </div>
</div>

  <!-- Training Syllabus Section -->
  <div class="container my-5">
    <div class="row">
      <div class="col-12 text-center mb-4">
        <h2 class="fw-bold text-dark">Our Training Syllabus</h2>
      </div>
    </div>
    <div class="row align-items-center">
      <div class="col-12 col-md-6 text-center mb-4 mb-md-0">
        <img src="assets/img/course-4.png" alt="Course Roadmap" class="img-fluid rounded shadow syllabus-img">
      </div>
      <div class="col-12 col-md-6">
        <p class="mb-3">The institute follows a structured syllabus with balanced sessions on:</p>
        <ul class="list-unstyled">
          <li><i class="fa fa-check color me-2"></i> Classroom theoretical lessons</li>
          <li><i class="fa fa-check color me-2"></i> Practical on-road training</li>
          <li><i class="fa fa-check color me-2"></i> Simulator-based practice</li>
          <li><i class="fa fa-check color me-2"></i> Traffic rules & safety awareness</li>
          <li><i class="fa fa-check color me-2"></i> License preparation guidance</li>
        </ul>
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


  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Navbar scroll effect
    document.addEventListener("scroll", function () {
      const navbar = document.querySelector(".navbar");
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled","fixed-top");
      } else {
        navbar.classList.remove("scrolled","fixed-top");
      }
    });
  </script>
</body>
</html>
