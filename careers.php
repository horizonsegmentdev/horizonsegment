<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Careers Portal</title>

  <!-- Favicons -->
  <link rel="icon" href="assets/images/logo.png" type="image/png" sizes="32x32">
  <link rel="apple-touch-icon" href="assets/images/logo.png">

  <!-- Preconnect & Preload -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="image" href="assets/images/logo.png">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons & UI -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

  <!-- Swiper (if used elsewhere) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <!-- Your CSS (keeps all your visual rules intact) -->
  <link rel="stylesheet" href="/css/styles.css">

  <!-- Structured data -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@graph":[
      {"@type":"Organization","@id":"https://www.horizonsegment.com/#org","name":"HorizonSegment","url":"https://www.horizonsegment.com/","logo":"https://www.horizonsegment.com/assets/images/logo.png","contactPoint":[{"@type":"ContactPoint","telephone":"+234-708-433-1576","contactType":"customer service","areaServed":"NG"}]},
      {"@type":"WebSite","@id":"https://www.horizonsegment.com/#website","url":"https://www.horizonsegment.com/","name":"HorizonSegment","publisher":{"@id":"https://www.horizonsegment.com/#org"}}
    ]
  }
  </script>
</head>
<body>
<?php include 'includes/header.php'; ?>

<main class="pt-5 mt-3">

  <!-- HERO -->
  <section id="home" class="position-relative text-white overflow-hidden hero-section">
    <div class="hero-media position-absolute w-100 h-100 top-0 start-0">
      <img src="assets/images/join-us.jpg"  alt="Hydraulic Workover Unit" class="hero-img position-absolute w-100 h-100 object-cover">
      <!-- <img src="https://i.ibb.co/wVy5zvW/Hero-image.jpg" alt="Fixed Gas Detector in a Plant" class="hero-img position-absolute w-100 h-100 object-cover fade-on-desktop"> -->
    </div>

    <!-- dark overlay (style handled in css) -->
    <div class="hero-overlay position-absolute w-100 h-100 top-0 start-0"></div>

    <!-- content -->
    <div class="section-spacing position-relative py-6 z-2">
      <div class="row hero">
        <div class="hero position-relative text-white d-flex w-100">
          <div class="position-relative">
            <div class="row">
              <div class="col-12 col-lg-8 hero-side">
                <h1 class="display-4 fw-bold text-white">
                  Join a Team That's Always a Step Beyond!
                </h1>

                <p class="lead my-3 text-light">
                  At Horizon Segment, we are not just offering jobs; we are offering a stake in the future of Africa's energy and technology sectors.
                We are a team of innovators and problem-solvers dedicated to engineering smarter, safer, and more resilient systems that transform communities.
                If you are driven by excellence, passionate about innovation, and ready to make a tangible impact, your journey starts here. Join us as we build the systems of tomorrow, today.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CAREERS SECTION (structured to match your pattern) -->
  <section id="career" class="py-4 my-3">
    <div class="section-spacing">
      <div> <!-- empty wrapper for consistency -->

        <div class="row align-items-center  career">

          <!-- <div class="col-12">
            <div class="border-bottom border-2 border-horizon-blue pb-4 mb-4">
              <h2 class="header-second-lvl">
                Join a Team That's Always a Step Beyond!
              </h2>
              <p class="py-2 text-muted">
                At Horizon Segment, we are not just offering jobs; we are offering a stake in the future of Africa's energy and technology sectors.
                We are a team of innovators and problem-solvers dedicated to engineering smarter, safer, and more resilient systems that transform communities.
                If you are driven by excellence, passionate about innovation, and ready to make a tangible impact, your journey starts here. Join us as we build the systems of tomorrow, today.
              </p>
            </div>
          </div> -->

            <div class="mb-5">
              <h2 class="header-second-lvl">Our Culture: The Principles That Guide Us</h2>
              <p class="py-2 text-muted">
                We believe that a strong company is built on a foundation of shared values. Our culture empowers our team to deliver world-class solutions with integrity and precision.
              </p>

              <ul class="list-group list-group-flush culture-list">
                <li class="list-group-item d-flex align-items-start">
                  <div class="flex-shrink-0">
                    <svg class="text-horizon-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="22" height="22">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                  </div>
                  <div class="ms-3">
                    <h4 class="font-montserrat fs-5 fw-bold mb-1">Integrity & Trust</h4>
                    <p class="text-secondary mb-0">We uphold unwavering ethics and transparency in every action, ensuring our clients and teams can depend on us.</p>
                  </div>
                </li>

                <li class="list-group-item d-flex align-items-start">
                  <div class="flex-shrink-0">
                    <svg class="text-horizon-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="22" height="22">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                  </div>
                  <div class="ms-3">
                    <h4 class="fs-5 fw-bold mb-1 font-montserrat">Client Value and Excellence</h4>
                    <p class="text-secondary mb-0">We are committed to delivering measurable results through technical mastery and continuous performance improvement.</p>
                  </div>
                </li>

                <li class="list-group-item d-flex align-items-start">
                  <div class="flex-shrink-0">
                    <svg class="text-horizon-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="22" height="22">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                  </div>
                  <div class="ms-3">
                    <h4 class="fs-5 fw-bold mb-1 font-montserrat">System Resilience & Impact</h4>
                    <p class="text-secondary mb-0">We build robust, high-quality systems that provide tangible, long-term security and value for our clients.</p>
                  </div>
                </li>
              </ul>
            </div>

          
            <div class=" ">
              <h2 class="header-second-lvl">Your Opportunity Awaits</h2>
              <p class="text-secondary leading-relaxed mb-4">
                We are always searching for exceptional talent to join our growing team. While specific roles may be listed below, we believe that great talent doesn't always fit into a predefined box. If you are a visionary who aligns with our mission, we invite you to submit your profile.
              </p>

              <div class="text-start">
                <button class="btn btn-cta" data-bs-toggle="modal" data-bs-target="#form-modal">
                  Submit Your Profile
                </button>
              </div>
          </div>

        </div> <!-- .row -->
      </div> <!-- empty wrapper -->
    </div> <!-- .section-spacing -->

    <!-- Modal -->
    <div class="modal fade" id="form-modal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0 pb-0">
            <h2 class="header-second-lvl" id="formModalLabel">Submit Your Profile</h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body p-4 pt-2">
            <p class="text-muted mb-4">
              We're excited to learn more about you. Please fill out the form below to be considered for current and future opportunities that match your skills and ambitions.
            </p>

            <div class="w-100 border border-2 border-dashed rounded-3 d-flex align-items-center justify-content-center careers-form-wrapper">
              <div id="careers-form" class="mx-auto mb-5">
                <div class="card border-0 shadow-sm">
                  <div class="card-body p-4">
                    <h4 class="card-title text-center mb-2">Careers Portal</h4>
                    <p class="text-center text-muted mb-4">Submit your application to join our innovative team.</p>

                    <form id="careersForm" class="needs-validation" novalidate enctype="multipart/form-data" method="POST" action="/includes/submit-career.php">

                      <!-- Step 1 -->
                      <h6 class="fw-semibold border-bottom pb-2">Step 1: Personal Information</h6>
                      <div class="row g-3 mt-2">
                        <div class="col-md-6">
                          <label for="careerFullName" class="form-label">Full Name <span class="text-danger">*</span></label>
                          <input id="careerFullName" name="fullName" type="text" class="form-control" placeholder="e.g., John Doe" required>
                          <div class="invalid-feedback">Please enter your full name.</div>
                        </div>

                        <div class="col-md-6">
                          <label for="careerEmail" class="form-label">Email Address <span class="text-danger">*</span></label>
                          <input id="careerEmail" name="email" type="email" class="form-control" placeholder="name@company.com" required>
                          <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>

                        <div class="col-md-6">
                          <label for="careerPhone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                          <input id="careerPhone" name="phone" type="tel" class="form-control" placeholder="+234 800 000 0000" required>
                          <div class="invalid-feedback">Please enter a phone number.</div>
                        </div>

                        <div class="col-md-6">
                          <label for="careerCountry" class="form-label">Country of Residence <span class="text-danger">*</span></label>
                          <input id="careerCountry" name="country" type="text" class="form-control" placeholder="e.g., Nigeria" required>
                          <div class="invalid-feedback">Please enter your country.</div>
                        </div>
                      </div>

                      <!-- Step 2 -->
                      <h6 class="fw-semibold border-bottom pb-2 mt-4">Step 2: Professional Profile</h6>
                      <div class="row g-3 mt-2">
                        <div class="col-md-6">
                          <label for="careerExpertise" class="form-label">Area of Expertise <span class="text-danger">*</span></label>
                          <input id="careerExpertise" name="expertise" type="text" class="form-control" placeholder="Process Safety Engineering" required>
                          <div class="invalid-feedback">Please enter your expertise.</div>
                        </div>

                        <div class="col-md-6">
                          <label for="careerExperience" class="form-label">Total Years of Experience <span class="text-danger">*</span></label>
                          <input id="careerExperience" name="experience" type="number" class="form-control" placeholder="e.g., 8" required>
                          <div class="invalid-feedback">Please enter experience in years.</div>
                        </div>

                        <div class="col-12">
                          <label for="careerLinkedIn" class="form-label">LinkedIn Profile URL</label>
                          <input id="careerLinkedIn" name="linkedin" type="url" class="form-control" placeholder="https://linkedin.com/in/yourprofile">
                        </div>
                      </div>

                      <!-- Step 3 -->
                      <h6 class="fw-semibold border-bottom pb-2 mt-4">Step 3: Your Vision</h6>
                      <div class="mt-2">
                        <label for="careerVision" class="form-label">How would your expertise contribute to Horizon Segment's growth? <span class="text-danger">*</span></label>
                        <textarea id="careerVision" name="vision" rows="4" class="form-control" placeholder="Describe how your skills and passion align with our mission..." required></textarea>
                        <div class="invalid-feedback">Please share your vision.</div>
                      </div>

                      <!-- Step 4 -->
                      <h6 class="fw-semibold border-bottom pb-2 mt-4">Step 4: Supporting Documents</h6>
                      <div class="mt-2">
                        <label for="careerCV" class="form-label">Upload Your CV/Resume (PDF, DOCX) <span class="text-danger">*</span></label>
                        <input id="careerCV" name="cv" type="file" class="form-control" accept=".pdf,.doc,.docx" required>
                        <div class="invalid-feedback">Please upload your CV.</div>
                      </div>

                      <div class="text-center mt-4">
                        <button type="submit" class="btn btn-cta px-4">Submit Application</button>
                      </div>
                    </form>

                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="modal-footer border-0">
            <button type="button" class="btn btn-cta" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

  </section>
  <!--========== MODEL FOR LEGAL FRAMEWORKS ==========-->
        <div class="modal fade" id="policyModal" tabindex="-1" aria-labelledby="policyModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 id="policyModalLabel" class="modal-title"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="d-flex justify-content-center align-items-center bg-light" style="min-height:200px;">
                            <img id="policyModalImage" src="" alt="Legal policy document"
                                class="img-fluid" style="max-height:70vh; width:100%; object-fit:contain;"
                                onerror="this.onerror=null; this.src='assets/images/placeholder-image.png';">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>


</main>

<?php include 'includes/footer.php'; ?>

<!-- Scripts: place before closing body -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="js/script.js" defer></script>

</body>
</html>
