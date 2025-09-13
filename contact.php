<?php include 'includes/header.php'; ?> 
<?php include 'includes/topbar.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- ✅ Bootstrap CSS -->
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/style.css">

<!-- ✅ Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
   .color { color: #0d6efd !important; }

/* ================================
   CONTACT SECTION BASE
   ================================ */
.contact-section {
  background: url("assets/img/footer-jeep.png") no-repeat center top;
  background-size: cover;
  padding: 60px 0;
  position: relative;
  z-index: 1;
}
.contact-section::before {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(255, 255, 255, 0.6);
  z-index: -1;
}

/* HEADER */
.contact-header {
  background: rgba(0, 0, 0, 0.6);
  padding: 40px 0;
  text-align: center;
  color: #fff;
}
.contact-header h1 { font-size: 36px; font-weight: bold; margin-bottom: 10px; }
.contact-header p { font-size: 18px; margin: 0; }

/* ADDRESS & MAP CARDS */
.address-card {
  background: rgba(255, 255, 255, 0.9);
  border-radius: 15px;
  padding: 20px;
  box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3), 0 12px 40px rgba(13, 110, 253, 0.2);
  backdrop-filter: blur(5px);
  transition: all 0.3s ease-in-out;
  display: flex;
  flex-direction: column;
  height: 100%;
}
.address-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(13, 110, 253, 0.4), 0 18px 45px rgba(13, 110, 253, 0.3);
}
.address-card iframe {
  width: 100%; height: 100%; min-height: 300px;
  border: none; border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}

/* CONTACT FORM */
.contact-form-card {
  background: #fff; border-radius: 15px; padding: 30px;
  box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3), 0 12px 40px rgba(13, 110, 253, 0.2);
  transition: all 0.3s ease-in-out;
}
.contact-form-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 25px rgba(13, 110, 253, 0.4), 0 18px 45px rgba(13, 110, 253, 0.3);
}
.contact-form-card input,
.contact-form-card select,
.contact-form-card textarea {
  border-radius: 10px; padding: 12px; margin-bottom: 15px;
  box-shadow: inset 0 3px 8px rgba(13, 110, 253, 0.2);
  border: 1px solid #ddd; transition: all 0.2s;
}
.contact-form-card input:focus,
.contact-form-card select:focus,
.contact-form-card textarea:focus {
  outline: none; border-color: #0d6efd;
  box-shadow: inset 0 3px 10px rgba(13, 110, 253, 0.4);
}

/* WHATSAPP BUTTON */
.whatsapp-float {
  width: 70px; height: 70px; background-color: #25D366;
  border-radius: 50%; display: flex; align-items: center; justify-content: center;
  color: #fff; font-size: 40px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  transition: all 0.3s ease;
  position: fixed; bottom: 20px; right: 20px;
  z-index: 9999; border: none;
}
.whatsapp-float:hover {
  transform: translateY(-8px) scale(1.15);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
}
.back-to-top { display: none !important; }

/* RESPONSIVE */
@media (max-width: 992px) {
  .contact-section { background-position: center top; padding: 40px 15px; }
  .contact-header h1 { font-size: 28px; }
  .address-card { margin-bottom: 20px; }
}
@media (max-width: 576px) {
  .contact-section { background-position: center top; background-size: contain; }
  .contact-header h1 { font-size: 24px; }
  .contact-header p { font-size: 16px; }
  .whatsapp-float { width: 55px; height: 55px; font-size: 28px; bottom: 15px; right: 15px; }
}
</style>

<!-- Page Header -->
<div class="container-fluid page-header py-6 my-6 mt-0 wow fadeIn" data-wow-delay="0.1s">
  <div class="container text-center">
    <h1 class="display-4 py-4 text-white animated slideInDown mb-4">Contact Us</h1>
    <nav aria-label="breadcrumb" class="animated slideInDown">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
        <li class="color breadcrumb-item active" aria-current="page">Contact</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Contact Section -->
<div class="container-xxl py-3 contact-section">
  <div class="container">

    <!-- Heading -->
    <div class="text-center wow fadeInUp mb-5" data-wow-delay="0.1s">
      <h3 class="color text-uppercase mb-2">Contact Us</h3>
      <h2 class="display-6 mb-3">We are happy to assist you</h2>
    </div>

    <!-- Office + Map -->
    <div class="row g-4 align-items-stretch mb-4">
      <div class="col-lg-6">
        <div class="address-card p-4 shadow rounded bg-white">
          <h4 class="mb-3">Head Office</h4>
          <p class="text-dark"><i class="fa fa-map-marker-alt color me-2"></i>
          <strong>Location:</strong><br>
          JAYALAKSHME HEAVY DRIVING SCHOOL<br>
          5, Sundaresa Layout, Trichy Road,<br>
          Coimbatore - 641045</p>
          <p class="text-dark"><i class="fa fa-phone-alt color me-2"></i>
          <strong>Mobile:</strong><br>0422 2301518 | 98422 13399 | 98422 13370</p>
          <p class="text-dark"><i class="fa fa-envelope color me-2"></i>
          <strong>Email:</strong><br>jhds1951@gmail.com</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="address-card">
          <iframe src="https://www.google.com/maps?q=JAYALAKSHME+HEAVY+DRIVING+SCHOOL+Coimbatore+641045&output=embed"></iframe>
        </div>
      </div>
    </div>

    <!-- Branch + Map -->
    <div class="row g-4 align-items-stretch mb-5">
      <div class="col-lg-6">
        <div class="address-card">
          <h4 class="mb-3">Branch</h4>
          <p class="text-dark"><i class="fa fa-map-marker-alt color me-2"></i>
          <strong>Location:</strong><br>
          JAYALAKSHME HEAVY DRIVING SCHOOL<br>
          Pollachi main road, near Honda showroom,<br>
          Malumichampatti, Coimbatore- 641050.</p>
          <p class="text-dark"><i class="fa fa-phone-alt color me-2"></i>
          <strong>Mobile:</strong><br>98422 34350 | 99652 13399</p>
          <p class="text-dark"><i class="fa fa-envelope color me-2"></i>
          <strong>Email:</strong><br>jhdsmp@gmail.com</p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="address-card">
          <iframe src="https://www.google.com/maps?q=JAYALAKSHME+HEAVY+DRIVING+SCHOOL+Malumichampatti+Coimbatore&output=embed"></iframe>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="row">
      <div class="col-lg-8 mx-auto wow fadeInUp" data-wow-delay="0.3s">
        <h3 class="text-center color mb-4">Contact Form</h3>
        <div id="form-messages" class="mb-3 text-center"></div>
        <form id="contact-form" class="contact-form-card">
          <input type="hidden" name="access_key" value="9bb44c5b-af66-493d-96cc-e778aacd46ec">
          <div class="row g-3">
            <div class="col-md-6"><input type="text" class="form-control" name="name" placeholder="Your Name" required></div>
            <div class="col-md-6"><input type="text" class="form-control" name="phone" placeholder="Your Phone Number" required></div>
            <div class="col-12"><input type="email" class="form-control" name="email" placeholder="Your Email ID" required></div>
            <div class="col-12">
              <select name="course" class="form-control" required>
                <option value="">-- Select Course --</option>
                <option value="Two Wheeler">Two Wheeler</option>
                <option value="Light Motor Vehicle">Light Motor Vehicle</option>
                <option value="LMV Refresher">LMV Refresher</option>
                <option value="Heavy Motor Vehicle">Heavy Motor Vehicle</option>
                <option value="HMV Refresher">HMV Refresher</option>
                <option value="First Aid Training">First Aid Training</option>
                <option value="Public Service Assistance">Public Service Assistance</option>
              </select>
            </div>
            <div class="col-12"><textarea class="form-control" name="remarks" placeholder="Remarks" rows="5"></textarea></div>
            <div class="col-12"><button class="bg_color btn text-white w-100 py-3" type="submit">Send Message</button></div>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<!-- ✅ JS for handling form -->
<script>
document.getElementById("contact-form").addEventListener("submit", async function(e) {
  e.preventDefault();
  let form = e.target;
  let formMessages = document.getElementById("form-messages");
  formMessages.innerHTML = "<p class='text-info'>Sending message...</p>";
  let formData = new FormData(form);
  let response = await fetch("https://api.web3forms.com/submit", {
    method: "POST", body: formData
  });
  let result = await response.json();
  if (result.success) {
    formMessages.innerHTML = "<p class='text-success'>✅ Thank you! Your message has been sent successfully.</p>";
    form.reset();
  } else {
    formMessages.innerHTML = "<p class='text-danger'>❌ Oops! Something went wrong. Please try again.</p>";
  }
});
</script>

<!-- WhatsApp Floating Button -->
<a href="https://wa.me/REPLACE_WITH_NUMBER?text=Hello%20I%20need%20info" 
   class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
  <i class="bi bi-whatsapp" aria-hidden="true"></i>
</a>

<!-- ✅ Bootstrap Bundle with Popper (needed for navbar toggle) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>  
