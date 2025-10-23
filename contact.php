<?php include 'includes/header.php'; ?>

<main class="container my-5">

  <div class="row g-4">

    <!-- Left: Contact details -->
    <div class="col-lg-5">
      <h1 class="h3 mb-3">Contact Us</h1>

      <p class="mb-2"><strong>Email</strong><br>
        <a href="mailto:info@horizonsegment.com">info@horizonsegment.com</a>
      </p>

      <p class="mb-2"><strong>Phone</strong><br>
        <a href="tel:+12013496676">+1 201 349 6676</a><br>
        <a href="tel:+2348063285367">+234 806 328 5367</a>
      </p>

      <p class="mb-2"><strong>Headquarters (Nigeria)</strong><br>
        165, Akowonjo, Egbeda Road, Cele B/Stop, Lagos
      </p>

      <p class="mb-2"><strong>US Office</strong><br>
        1161A State Route 364, Saint Mary's, Ohio 45885, USA
      </p>

      <hr>

      <h2 class="h5">Business hours</h2>
      <p class="mb-0">Mon – Fri: 09:00 – 17:30</p>
      
      <p class="mb-4">Sat, Sun: Closed</p>

      <p class="small text-muted">
        For urgent operational support please call the numbers above. For sales and procurement enquiries,
        use the contact form or request a quote via the product pages.
      </p>
    </div>

    <!-- Right: Form + Map -->
    <div class="col-lg-7">

      <!-- Contact form -->
      <div class="card mb-4 shadow-sm">
        <div class="card-body">
          <h3 class="h5 mb-3">Send us a message</h3>

          <!-- form posts to contact-submit.php (create server-side handler to process) -->
          <form action="contact-submit.php" method="POST" novalidate>
            <div class="row g-2">
              <div class="col-sm-6">
                <label class="form-label small" for="name">Full name</label>
                <input id="name" name="name" class="form-control" required>
              </div>
              <div class="col-sm-6">
                <label class="form-label small" for="email">Email</label>
                <input id="email" name="email" type="email" class="form-control" required>
              </div>
            </div>

            <div class="row g-2 mt-2">
              <div class="col-sm-6">
                <label class="form-label small" for="phone">Phone</label>
                <input id="phone" name="phone" type="tel" class="form-control">
              </div>
              <div class="col-sm-6">
                <label class="form-label small" for="subject">Subject</label>
                <input id="subject" name="subject" class="form-control">
              </div>
            </div>

            <div class="mt-2">
              <label class="form-label small" for="message">Message</label>
              <textarea id="message" name="message" rows="5" class="form-control" required></textarea>
            </div>

            <!-- optional: include product field prefilled from querystring -->
            <input type="hidden" id="product" name="product" value="">

            <div class="mt-3 text-end">
              <button type="submit" class="btn btn-primary">Send Message</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Map (interactive, embedded) -->
      <div class="map-wrapper rounded shadow-sm overflow-hidden">
        <!-- marker/center coordinates: 6.602266, 3.308199 -->
        <iframe
          title="Horizon Segment location"
          width="100%"
          height="360"
          frameborder="0"
          style="border:0"
          src="https://www.google.com/maps?q=6.602266,3.308199&z=15&output=embed"
          allowfullscreen
          loading="lazy"
        ></iframe>
      </div>

    </div>
  </div>
</main>

<!-- Minimal inline styles (kept very small and safe to include) -->
<style>
/* Keep styling minimal as requested. These only improve small layout details. */

.map-wrapper {
  /* subtle fade on the map edges so it blends into page background */
  position: relative;
  /* mask for edge fade (modern browsers) */
  -webkit-mask-image: linear-gradient(black 90%, transparent 100%);
  mask-image: linear-gradient(black 90%, transparent 100%);
}

/* Ensure the hidden product field is filled from ?product= in URL */
</style>

<script>
/* Autofill hidden product field if present as ?product=Your%20Product in URL */
(function () {
  const params = new URLSearchParams(window.location.search);
  const p = params.get('product');
  if (p) {
    const formatted = decodeURIComponent(p).replace(/-/g,' ').replace(/\b\w/g, c => c.toUpperCase());
    const el = document.getElementById('product');
    if (el) el.value = formatted;
  }
})();
</script>

<?php include 'includes/footer.php'; ?>
