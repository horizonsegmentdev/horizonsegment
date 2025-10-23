  </main>
  <!-- Page Content Ends -->

  <!-- Footer -->
 <!-- Footer Section -->
<footer class="footer text-light pt-5 pb-3" style="background: #22338B;">
  <div class="container">
    <div class="row gy-4">

      <!-- About Horizon Segment -->
      <div class="col-lg-4 col-md-6">
        <h4 class="mb-3"  style="font-weight: 600; color: #fff; font-size: 1.125rem ">HORIZON SEGMENT LLC</h4>
        <p style=" font-weight: 700; text-muted;">Always a Step Beyond!</p>
        
        <p >
          We engineer future-ready systems for Africa's critical industries.
        </p>
        <p>
          Horizon Segment delivers multidisciplinary engineering solutions in Oil & Gas, Process Safety, and Smart Energy & Surveillance, underpinned by a world-class industrial procurement and supply chain network.
        </p>
        <p>NIGERIA RC: 1512109</p>
        <P style="margin-top:-1rem;">Columbia, Ohio, USA No. 5185459</P>
        
      </div>

      <!-- Our Services -->
      <div class="col-lg-2 col-md-6">
        <h4 class=" mb-3" style="font-weight: 600; color: #fff; font-size: 1.125rem ">Our Services</h4>
        <ul class="list-unstyled">
          <li><a  style=" font-weight: 400;  text-decoration: none;" href="">Oil & Gas Services</a></li>
          <li><a  style=" font-weight: 400; text-decoration: none; " href="">Process Safety Solutions</a></li>
          <li><a  style=" font-weight: 400;  text-decoration: none; " href="">Smart Energy & Surveillance</a></li>
          <li><a  style=" font-weight: 400; text-decoration: none; " href="">Industrial Procurement</a></li>
        </ul>
      </div>

      <!-- Office Info -->
      <div class="col-lg-3 col-md-6">
        <h6 class="fw-bold mb-3">OFFICE</h6>
        <p>
          <i class="fas fa-map-marker-alt me-2"></i>
          165, Akowonjo Road, Cele Bus Stop, Egbeda, Alimosho LGA, Lagos, Nigeria.
        </p>
        <p><i class="fas fa-phone me-2"></i> +234 708 433 1576</p>
        <p>
          <i class="fas fa-map-marker-alt me-2"></i>
          1161A State Route 364, St Marys, Ohio, USA.
        </p>
        <p><i class="fas fa-phone me-2"></i> +1 (201)349 6676</p>
        <p><i class="fas fa-envelope me-2"></i> info@horizonsegment.com</p>
      </div>

      <!-- Social / Locations -->
      <div class="col-lg-3 col-md-6">
        <h6 class="fw-bold mb-3">CONNECT WITH US</h6>
        <div class="d-flex gap-3">
          <a href="#" class="text-light"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-light"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="text-light"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
        </div>
        
      </div>

    </div>
    <!-- Bottom Bar -->
    <div class="text-center mt-4 border-top pt-3">
      <p class="mb-0 small">&copy; 2025 Horizon Segment. All Rights Reserved.</p>
    </div>
  </div>
</footer>



<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <!-- Bootstrap JS -->
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="js/script.js"></script>
  <!-- HOVER SCRIPT: show on hover for desktop, click works on mobile -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const NAV_BREAKPOINT = 992; // matches your desktop breakpoint
  const navbar = document.querySelector('.custom-navbar') || document.querySelector('.navbar');
  const toggler = document.querySelector('.navbar-toggler.custom-toggler') || document.querySelector('.navbar-toggler');
  const collapseEl = document.querySelector('#mainNavbar'); // must match your collapse id

  // Create or get Collapse instance (safe)
  let collapseInstance = null;
  if (collapseEl) {
    collapseInstance = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
  }

  // Ensure toggler exists
  if (toggler && collapseEl && collapseInstance) {
    // Keep toggler class in sync with collapse events
    collapseEl.addEventListener('shown.bs.collapse', () => {
      toggler.classList.add('open');
      toggler.classList.remove('collapsed');
      toggler.setAttribute('aria-expanded', 'true');
    });

    collapseEl.addEventListener('hidden.bs.collapse', () => {
      toggler.classList.remove('open');
      toggler.classList.add('collapsed');
      toggler.setAttribute('aria-expanded', 'false');
    });

    // Defensive toggler click fallback (optional)
    toggler.addEventListener('click', () => {
      // toggle class will be updated by the collapse events; this just ensures quick visual feedback
      setTimeout(() => {
        const isOpen = collapseEl.classList.contains('show');
        toggler.classList.toggle('open', isOpen);
        toggler.classList.toggle('collapsed', !isOpen);
      }, 40);
    });

    // Close menu when a nav-link inside the collapse is clicked (mobile only)
    collapseEl.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', (ev) => {
        // If link has data-bs-toggle="dropdown" or is a dropdown-toggle, ignore (let dropdown handle)
        if (link.classList.contains('dropdown-toggle') || link.closest('.dropdown')) return;

        // Only collapse on small screens (so click on desktop won't close)
        if (window.innerWidth < NAV_BREAKPOINT) {
          collapseInstance.hide();
        }
      });
    });

    // Close when clicking outside (mobile open state)
    document.addEventListener('click', (ev) => {
      if (!collapseEl.classList.contains('show')) return;
      if (collapseEl.contains(ev.target) || toggler.contains(ev.target)) return;
      collapseInstance.hide();
    });

    // Ensure menu is closed when resizing to desktop to avoid stuck mobile menu
    window.addEventListener('resize', () => {
      if (window.innerWidth >= NAV_BREAKPOINT && collapseEl.classList.contains('show')) {
        collapseInstance.hide();
      }
    });
  } else {
    // If required elements are missing, log helpful message
    console.warn('Navbar script: toggler or collapse element not found. Check your selectors (#mainNavbar and .navbar-toggler).');
  }

  /* ---------- OPTIONAL: hover-to-open for desktop dropdowns ----------
     Keep this if you want hover on desktop; otherwise remove.
     Make sure your dropdown hover code doesn't prevent normal clicks on mobile.
  */
  function isDesktop() { return window.innerWidth >= NAV_BREAKPOINT; }
  const dropdownNodes = document.querySelectorAll('.navbar .dropdown');
  dropdownNodes.forEach(function (dropdown) {
    const toggle = dropdown.querySelector('[data-bs-toggle="dropdown"]');
    if (!toggle) return;
    const bsDropdown = bootstrap.Dropdown.getOrCreateInstance(toggle);

    let openTimer, closeTimer;
    // on desktop, open on hover
    dropdown.addEventListener('mouseenter', function () {
      if (!isDesktop()) return;
      clearTimeout(closeTimer);
      openTimer = setTimeout(() => {
        bsDropdown.show();
        toggle.setAttribute('aria-expanded', 'true');
      }, 80);
    });
    dropdown.addEventListener('mouseleave', function () {
      if (!isDesktop()) return;
      clearTimeout(openTimer);
      closeTimer = setTimeout(() => {
        bsDropdown.hide();
        toggle.setAttribute('aria-expanded', 'false');
      }, 120);
    });

    // Important: do NOT prevent default click on toggle when on mobile, only when desktop
    toggle.addEventListener('click', function(e) {
      if (isDesktop()) {
        e.preventDefault(); // keep hover-only on desktop if desired
      }
    });
  });

}); // DOMContentLoaded


 
    (function(){
      const select = document.getElementById('product-select');
      const modalEl = document.getElementById('specModal');
      const modalBody = document.getElementById('specModalBody');
      const modalTitle = document.getElementById('specModalTitle');
      const modalDownload = document.getElementById('specModalDownload');
      const modalPrintBtn = document.getElementById('modalPrintBtn');

      if(!select || !modalEl || !modalBody) return console.error('Missing elements for spec modal.');

      const bsModal = new bootstrap.Modal(modalEl, { keyboard: true });

      function openSpecById(id){
        if(!id) return;
        const original = document.getElementById(id);
        if(!original){
          alert('Specification not found for: ' + id);
          return;
        }

        // Clone the node so original remains hidden
        const clone = original.cloneNode(true);

        // Remove id to avoid duplicate IDs
        clone.removeAttribute('id');

        // Ensure visible in modal
        clone.style.display = 'block';

        // Re-wire internal download buttons to print the modal's sheet
        clone.querySelectorAll('.download-btn').forEach(btn => {
          btn.addEventListener('click', function(e){
            e.preventDefault();
            printModalSpecSheet();
          });
        });

        // Place clone into modal
        modalBody.innerHTML = '';
        modalBody.appendChild(clone);

        // set modal title from h3
        const h3 = clone.querySelector('.spec-sheet-title h3') || clone.querySelector('h3');
        modalTitle.textContent = h3 ? h3.textContent : 'Product Specification';

        // set download link (just prints for now)
        modalDownload.onclick = function(e){
          e.preventDefault();
          printModalSpecSheet();
        };

        // show modal
        bsModal.show();
      }

      function printModalSpecSheet(){
        // find the spec sheet in modal
        const sheet = modalBody.querySelector('.spec-sheet-container') || modalBody.firstElementChild;
        if(!sheet){
          window.print();
          return;
        }

        // Mark sheet as print-target
        sheet.classList.add('spec-sheet-print-target');

        // add body class to hide everything else via @media print
        document.body.classList.add('print-only');

        // call print after short delay so classes apply
        setTimeout(() => {
          window.print();
          // cleanup
          document.body.classList.remove('print-only');
          sheet.classList.remove('spec-sheet-print-target');
        }, 120);
      }

      // On select change open modal
      select.addEventListener('change', function(){
        const id = this.value;
        if(!id) return;
        openSpecById(id);
        // reset select optionally: this.value = '';
      });

      // also make placeholder clickable: if user clicks placeholder we open whichever selected
      document.getElementById('spec-placeholder').addEventListener('click', function(){
        const id = select.value;
        if(id) openSpecById(id);
      });

      // expose helper for dev console if needed
      window.openSpecById = openSpecById;
    })();

</script>
</body>
</html>
