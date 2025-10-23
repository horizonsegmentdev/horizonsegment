<?php include 'includes/header.php'; ?>

<main class="about-page">

  <!-- About intro (kept) -->
 

  <!-- About Story (kept) -->
  <section id="about-story" class="py-5 bg-white">
    <div class="container">
      <div class="row align-items-center gx-5">
        <div class="col-12 col-lg-6 mb-4 mb-lg-0">
          <img src="assets/images/our-story.jpeg" alt="Horizon Segment Team Discussion" class="img-fluid rounded-3 shadow-lg w-100 about-hero-img">
        </div>
        <div class="col-12 col-lg-6">
          <h4 class="fw-bold text-segment-red mb-2">Our Story</h4>
          <h2 class="fw-bold display-6 mb-3">The Journey to Being a Step Beyond</h2>

          <p class="text-muted mb-3">
            Horizon Segment was founded in 2018 to raise the standard of engineering delivery across Africa’s critical industries. Starting with oilfield support and process safety, we’ve expanded into multidisciplinary solutions combining field services, procurement and automation.
          </p>

          <p class="text-muted">
            Today we operate from strategic hubs in Nigeria and the United States, delivering technical capability, certified products, and reliable supply chain services to operators, manufacturers and critical infrastructure owners.
          </p>
        </div>
      </div>

      <!-- mission / vision cards (realistic copy) -->
      <div class="row justify-content-center mt-5 mission-vision">
        <div class="col-12 col-md-10">
          <div class="row gy-4">
            <div class="col-12 col-md-6">
              <div class="card p-4 h-100">
                <h3>Our Mission</h3>
                <p class="mb-0">
                  Deliver safe, compliant and cost-effective engineering solutions that reduce operational risk and improve uptime. We combine technical expertise, certified processes and accountable project delivery to create measurable value for our clients.
                </p>
              </div>
            </div>

            <div class="col-12 col-md-6">
              <div class="card p-4 h-100">
                <h3>Our Vision</h3>
                <p class="mb-0">
                  To be Africa’s most trusted partner for mission-critical engineering — recognized for integrity, technical excellence and sustainable impact. We aim to set industry benchmarks in safety, resilience and innovation.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Core Values: evenly distributed, equal height -->
  <section class="core-values-section">
   <div class="container-fluid px-lg-5 px-4">

      <div class="text-center mb-4">
        <h2 class="section-title">Our Core Values</h2>
        <p class="section-sub">The principles that guide every decision, project, and partnership we undertake.</p>
      </div>

      <!-- row-cols ensures even distribution: 1 col on xs, 2 on md, 3 on lg -->
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <div class="col">
          <article class="value-card h-100">
            <h3 class="value-title">Integrity & Trust</h3>
            <p class="value-desc">We act ethically and transparently — always owning outcomes and keeping safety and honesty at the heart of our work.</p>
          </article>
        </div>

        <div class="col">
          <article class="value-card h-100">
            <h3 class="value-title">Client Value & Excellence</h3>
            <p class="value-desc">We focus on measurable results: on-time delivery, operational uptime and engineered solutions that reduce cost and risk.</p>
          </article>
        </div>

        <div class="col">
          <article class="value-card h-100">
            <h3 class="value-title">System Resilience & Impact</h3>
            <p class="value-desc">We design and deliver robust systems engineered for continuity, compliance and long-term operational benefit.</p>
          </article>
        </div>

        <div class="col">
          <article class="value-card h-100">
            <h3 class="value-title">Collaborative Spirit & Mentoring</h3>
            <p class="value-desc">We cultivate teamwork, knowledge-sharing and development so our people and partners grow together.</p>
          </article>
        </div>

        <div class="col">
          <article class="value-card h-100">
            <h3 class="value-title">Passion & Innovation</h3>
            <p class="value-desc">We challenge norms with curiosity, delivering pragmatic innovations that improve safety and performance.</p>
          </article>
        </div>

        <div class="col">
          <article class="value-card h-100">
            <h3 class="value-title">Safety & Compliance</h3>
            <p class="value-desc">Safety-first design and certified processes ensure regulatory compliance and protect people and assets.</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- Team: evenly spaced and consistent heights -->
  <section id="team" class="our-team py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4" style="color:#22338B; font-weight:700;">Meet Our Team</h2>

      <!-- row-cols lets items fill evenly across the row -->
      <div class="row team-grid row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center">
        <!-- Example leader 1 -->
        <div class="col">
          <div class="team-card text-center p-3 h-100">
            <img src="assets/images/ceo.png" alt="Engr. Eltunice Nzenagu" class="rounded-circle mb-3 team-img mx-auto">
            <h6 class="mb-0">Engr. Eltunice Nzenagu</h6>
            <small class="text-muted d-block mb-2">Chief Executive Officer</small>
            <p class="small text-muted mb-0">Experienced engineering leader focused on safety, operational delivery and strategic growth across West & Central Africa.</p>
          </div>
        </div>

        <!-- Example leader 2 -->
        <div class="col">
          <div class="team-card text-center p-3 h-100">
            <img src="assets/images/coo.png" alt="Head of Operations" class="rounded-circle mb-3 team-img mx-auto">
            <h6 class="mb-0">Head of Operations</h6>
            <small class="text-muted d-block mb-2">General Manager</small>
            <p class="small text-muted mb-0">Leads field operations, mobilisations and ensures strict HSE compliance on every project.</p>
          </div>
        </div>

        <!-- Example leader 3 -->
        <div class="col ">
          <div class="team-card text-center p-3 h-100">
            <img src="assets/images/cfo.png" alt="Head of Engineering" class="rounded-circle mb-3 team-img mx-auto">
            <h6 class="mb-0">Head of Engineering</h6>
            <small class="text-muted d-block mb-2">Business Development Manager</small>
            <p class="small text-muted mb-0">Responsible for design governance, technical standards and product integration across projects.</p>
          </div>
        </div>

        

      </div>
    </div>
  </section>

</main>

<?php include 'includes/footer.php'; ?>
