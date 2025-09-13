<style>
.top-bar {
  background-color: #092139;   /* Dark navy */
  font-size: 14px;
  min-height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0 10px;
  position: relative;
  z-index: 1100;
}

.top-bar i { color: #ffc107; }
.top-bar span { color: #ffffff; }

/* Marquee */
.marquee {
  flex: 1;
  overflow: hidden;
  white-space: nowrap;
}
.marquee-content {
  display: inline-block;
  animation: marquee 20s linear infinite;
}
@keyframes marquee {
  0%   { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
</style>

<div class="top-bar">
  <!-- Only Marquee -->
  <div class="marquee">
    <div class="marquee-content d-flex align-items-center">
      <i class="fa fa-map-marker-alt me-2"></i>
      <span class="me-4">Head Office - Rainbow, Trichy Road - Coimbatore</span>
      <i class="fa fa-phone-alt me-2"></i>
      <span class="me-4">+91 98422 13399</span>
      <i class="fa fa-map-marker-alt me-2"></i>
      <span class="me-4">Branch - Malumichampatti, Pollachi road - Coimbatore</span>
      <i class="fa fa-phone-alt me-2"></i>
      <span class="me-4">+91 98422 34350</span>
    </div>
  </div>
</div>
