<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Navbar Include: includes/navbar.php -->
<!-- Load FontAwesome (remove if already in global header) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-light shadow-sm">
    <div class="container-fluid">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="assets\img\driving.png" alt="Logo" class="logo-img">
            <!-- <div class="brand-text ms-2">
                <span class="fw-bold d-block brand-title">JAYALAKSHME</span>
                <span class="fw-bold d-block brand-subtitle">HEAVY DRIVING SCHOOL</span>
            </div> -->
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse" aria-controls="navbarCollapse"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 nav-custom">
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'index.php') ? 'active' : '' ?>" href="index.php"><b>Home</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'about.php') ? 'active' : '' ?>" href="about.php"><b>About</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'courses.php') ? 'active' : '' ?>" href="courses.php"><b>Courses</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'gallery.php') ? 'active' : '' ?>" href="gallery.php"><b>Gallery</b></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage == 'contact.php') ? 'active' : '' ?>" href="contact.php"><b>Contact</b></a>
                </li>
            </ul>

            <!-- Social Icons -->
            <div class="navbar-social ms-3 d-flex">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="social-icon facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="social-icon instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://wa.me/1234567890" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="social-icon whatsapp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
/* ---------------------------
   NAVBAR POSITION & BEHAVIOR
   --------------------------- */
#mainNavbar {
  top: 34px; /* adjust if you have top-bar */
  position: fixed;
  width: 100%;
  background: #ffffff;
  transition: all 0.35s ease;
  z-index: 1050;
  padding: 8px 0;
}

/* When scrolled → move to very top and change bg */
#mainNavbar.scrolled {
  top: 0;
  background: #0d6efd !important;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

/* ---------------------------
   LINKS & BRAND COLORS
   --------------------------- */
#mainNavbar .nav-link {
  color: #000 !important;
  transition: color 0.25s ease, background 0.25s ease;
  padding: 6px 12px;
  border-radius: 4px;
  font-weight: 500;
}
#mainNavbar .nav-link:hover {
  color: #0d6efd !important;
  background: rgba(13,110,253,0.06);
}
#mainNavbar.scrolled .nav-link {
  color: #fff !important;
}
#mainNavbar.scrolled .nav-link:hover {
  color: #fff !important;
  background: rgba(255,255,255,0.12);
}

/* Brand text */
#mainNavbar .brand-title,
#mainNavbar .brand-subtitle {
  color: #000;
  transition: color 0.25s ease;
  line-height: 1.05;
}
#mainNavbar.scrolled .brand-title,
#mainNavbar.scrolled .brand-subtitle {
  color: #fff;
}

/* Force logo size everywhere */
.logo-img {
    height: 90px !important;   /* set your desired height */
    width: auto !important;     /* keep proportion */
    max-height: 120px !important;
    object-fit: contain !important;
    display: inline-block !important;
}

/* ---------------------------
   SOCIAL ICONS
   --------------------------- */
.navbar-social .social-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 38px;
  height: 38px;
  margin-left: 10px;
  border-radius: 50%;
  font-size: 16px;
  border: 2px solid currentColor;
  color: inherit;
  transition: all 0.22s ease;
  text-decoration: none;
  background: transparent;
}

/* Default brand colors */
.navbar-social .facebook  { color: #1877F2; }
.navbar-social .instagram { color: #E4405F; }
.navbar-social .whatsapp  { color: #25D366; }

/* Hover → filled circle */
.navbar-social .facebook:hover  { background: #1877F2; color: #fff; border-color: #1877F2; }
.navbar-social .instagram:hover { background: #E4405F; color: #fff; border-color: #E4405F; }
.navbar-social .whatsapp:hover  { background: #25D366; color: #fff; border-color: #25D366; }

/* When navbar scrolled → default white outline */
#mainNavbar.scrolled .navbar-social .social-icon {
  color: #fff !important;
  border-color: #fff !important;
  background: transparent !important;
}
/* ✅ Fix: Keep hover effect even when scrolled */
#mainNavbar.scrolled .navbar-social .facebook:hover  { 
  background: #1877F2 !important; 
  color: #fff !important; 
  border-color: #1877F2 !important; 
}
#mainNavbar.scrolled .navbar-social .instagram:hover { 
  background: #E4405F !important; 
  color: #fff !important; 
  border-color: #E4405F !important; 
}
#mainNavbar.scrolled .navbar-social .whatsapp:hover  { 
  background: #25D366 !important; 
  color: #fff !important; 
  border-color: #25D366 !important; 
}

/* Toggler styling */
.navbar-toggler { border: 1px solid rgba(0,0,0,0.08); }
#mainNavbar.scrolled .navbar-toggler { border-color: rgba(255,255,255,0.2); }

/* Responsive */
@media (max-width: 575.98px) {
  .navbar-social { gap: 6px; }
  .navbar-social .social-icon { width: 34px; height: 34px; font-size: 14px; }
}
</style>

<script>
/* Scroll detection with safety */
(function () {
  function toggleNavbarOnScroll() {
    const navbar = document.getElementById('mainNavbar');
    if (!navbar) return;
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  }
  document.addEventListener('DOMContentLoaded', toggleNavbarOnScroll);
  window.addEventListener('scroll', toggleNavbarOnScroll);
})();
</script>
