<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Professional Website</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="assets/images/logo.png" type="image/png" sizes="32x32">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="apple-touch-icon" href="assets/images/logo.png">
  <link rel="shortcut icon" href="assets/images/logo.png">

  <!-- Google Fonts -->
  <!-- Google Font: Montserrat -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <!-- Font Awesome for Arrow -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/styles.css">
</head>
<style>
  /* Sidebar styling */
  :root {
    --brand-red: #f20402;   /* your brand red */
    --muted: #6c757d;
  }
.sidebar-btn {
    background: transparent;
    border: none;
    padding: 0.6rem 1rem;
    border-radius: 8px;
    color: #222;
    text-decoration: none;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    transition: background 0.25s ease, color 0.25s ease, transform 0.08s;
  }

  .sidebar-btn:hover {
    background: #f5f5f5;
    color: var(--brand-red);
  }

  .sidebar-btn:focus {
    outline: none;
    box-shadow: none;
  }

  /* chevron */
  .sidebar-btn .bi-chevron-down {
    transition: transform 0.25s ease;
    color: var(--muted);
  }
  .sidebar-btn:not(.collapsed) .bi-chevron-down {
      transform: rotate(180deg);
    }

  /* When button is not collapsed (i.e. section open) rotate chevron 180deg */
  .sidebar-btn:not(.collapsed) .bi-chevron-down {
    transform: rotate(180deg);
    color: var(--brand-red);
  }

  /* sub-list items */
  #sidebarMenu .collapse li {
    padding: .28rem 0;
    color: #444;
    font-weight: 500;
  }

  /* subtle sliding feel */
  .collapse {
    transition: height 0.28s ease;
  }

  /* responsive tweaks */
  @media (max-width: 767.98px) {
    .sidebar-btn { padding: .5rem .75rem; font-size: .95rem; }
  }
</style>
<body>
  
  <!-- NAVBAR (updated brand writeup only) -->
<header>
  <nav class="navbar navbar-expand-lg fixed-top custom-navbar">
    <div class="container-fluid px-lg-5">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="assets/images/logo.png" class="brand-logo me-3" alt="Horizon Segment logo">
        <div class="brand-text">
          <div class="brand-name">Horizon Segment LLC</div>
          <div class="brand-tagline">Always a Step Beyond</div>
        </div>
      </a>

      <!-- Custom Hamburger -->
      <button class="navbar-toggler custom-toggler collapsed" type="button"
              data-bs-toggle="collapse" data-bs-target="#mainNav"
              aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="toggler-icon"></span>
        <span class="toggler-icon"></span>
        <span class="toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 ">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Industry</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Project</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Clients</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>

        <!-- Sidebar Toggle Button -->
        <button class="sidebar-toggle d-none d-lg-block" type="button" data-bs-toggle="offcanvas" data-bs-target="#infoSidebar" aria-controls="infoSidebar">
          ☰
        </button>

      </div>
    </div>
  </nav>

  <!-- Right Sidebar Offcanvas -->
  <div class="offcanvas offcanvas-end custom-sidebar" tabindex="-1" id="infoSidebar" aria-labelledby="infoSidebarLabel">
    <div class="offcanvas-header border-0">
      <h3 class="offcanvas-title fw-bold text-white" id="infoSidebarLabel">Our Solutions</h3>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <nav class="flex-grow-1">
  <ul class="list-unstyled fs-5 fw-semibold" id="sidebarMenu">

  <!-- Oil & Gas -->
  <li>
    <button class="sidebar-btn collapsed w-100 d-flex justify-content-between align-items-center" 
            type="button" data-bs-toggle="collapse" data-bs-target="#oilGasMenu"
            aria-expanded="false" aria-controls="oilGasMenu">
      <span><i class="bi bi-fuel-pump me-2"></i> Oil & Gas Support Services</span>
      <i class="bi bi-chevron-down"></i>
    </button>
    <ul id="oilGasMenu" class="collapse list-unstyled ms-4 fw-normal" data-bs-parent="#sidebarMenu">
      <li>- Hydraulic workover unit operation</li>
      <li>- Well bore cleanup and coordination</li>
      <li>- Drilling fluid, solvent and chemical supplies</li>
      <li>- Spill management, containment & waste solutions</li>
      <li>- Tubular running service</li>
      <li>- Pumping service</li>
      <li>- Fishing operation and supplies</li>
    </ul>
  </li>

  <!-- Process Safety -->
  <li>
    <button class="sidebar-btn collapsed w-100 d-flex justify-content-between align-items-center" 
            type="button" data-bs-toggle="collapse" data-bs-target="#safetyMenu"
            aria-expanded="false" aria-controls="safetyMenu">
      <span><i class="bi bi-cpu me-2"></i> Process Safety Solutions</span>
      <i class="bi bi-chevron-down"></i>
    </button>
    <ul id="safetyMenu" class="collapse list-unstyled ms-4 fw-normal" data-bs-parent="#sidebarMenu">
      <li>- Gas detection systems</li>
      <li>- Fire and smoke alarm systems</li>
      <li>- Water treatment and analysis</li>
      <li>- Environmental monitoring</li>
      <li>- Instrumentation and automation</li>
    </ul>
  </li>

  <!-- Industrial Procurement -->
  <li>
    <button class="sidebar-btn collapsed w-100 d-flex justify-content-between align-items-center" 
            type="button" data-bs-toggle="collapse" data-bs-target="#procurementMenu"
            aria-expanded="false" aria-controls="procurementMenu">
      <span><i class="bi bi-tools me-2"></i> Industrial Procurement</span>
      <i class="bi bi-chevron-down"></i>
    </button>
    <ul id="procurementMenu" class="collapse list-unstyled ms-4 fw-normal" data-bs-parent="#sidebarMenu">
      <li>- Machinery supplies</li>
      <li>- PPE supply</li>
    </ul>
  </li>

  <!-- Smart Solutions -->
  <li>
    <button class="sidebar-btn collapsed w-100 d-flex justify-content-between align-items-center" 
            type="button" data-bs-toggle="collapse" data-bs-target="#smartMenu"
            aria-expanded="false" aria-controls="smartMenu">
      <span><i class="bi bi-lightning-charge me-2"></i> Smart Solutions</span>
      <i class="bi bi-chevron-down"></i>
    </button>
    <ul id="smartMenu" class="collapse list-unstyled ms-4 fw-normal" data-bs-parent="#sidebarMenu">
      <li>- Smart energy & surveillance</li>
      <li>- Solar systems</li>
      <li>- Smart inverters</li>
    </ul>
  </li>

  <!-- Surveillance -->
  <li>
    <button class="sidebar-btn collapsed w-100 d-flex justify-content-between align-items-center" 
            type="button" data-bs-toggle="collapse" data-bs-target="#surveillanceMenu"
            aria-expanded="false" aria-controls="surveillanceMenu">
      <span><i class="bi bi-shield-lock me-2"></i> Surveillance</span>
      <i class="bi bi-chevron-down"></i>
    </button>
    <ul id="surveillanceMenu" class="collapse list-unstyled ms-4 fw-normal" data-bs-parent="#sidebarMenu">
      <li>- AI-powered surveillance / CCTV</li>
      <li>- Perimeter sensors & drones</li>
      <li>- Highly trained security personnel</li>
    </ul>
  </li>

</ul>

</nav>


      <div>
        <a href="#" class="btn btn-cta w-100 mb-3 fw-bold">Request a Quote</a>
        <p class="text-white small text-center">© <?php echo date("Y"); ?> Horizon Segment</p>
      </div>
    </div>
  </div>
</header>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Page Content Starts -->
  <main class="pt-5 mt-5">
