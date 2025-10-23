<?php include 'includes/header.php'; ?>

<!-- Request for Quote Page -->
<section class="rfq-section py-5 bg-light">
  <div class="container">
    <h2 style="font-size: 2.0rem; font-weight: 700; color: #22338B;" class="display-5 fw-bold  text-center mb-3" class="text-center fw-bold mb-4">
      Request for Quote
    </h2>
    <p class="text-center text-muted mb-5">
      Fill out the form below and our team will get back to you with a tailored quote.
    </p>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <form action="process-quote.php" method="POST" class="rfq-form p-4 rounded shadow-sm bg-white">

  <!-- Category Selection -->
  <div class="mb-3">
    <label for="category" class="form-label fw-semibold">Category</label>
    <select class="form-select" id="category" name="category" required>
      <option value="" selected disabled>-- Select Category --</option>
      <option value="product">Product</option>
      <option value="services">Services</option>
    </select>
    <div class="form-text">Select whether your request is for a product or service.</div>
  </div>

  <!-- Item Selection -->
  <div class="mb-3">
    <label for="item" class="form-label fw-semibold">Select Item</label>
    <select class="form-select" id="item" name="item" required>
      <option value="" selected disabled>-- Select Item --</option>
    </select>
    <div class="form-text">Choose a specific item or service under your selected category.</div>
  </div>

  <!-- Quantity -->
  <div class="mb-3">
    <label for="number" class="form-label fw-semibold">Quantity</label>
    <input 
      type="number" 
      class="form-control" 
      id="number" 
      name="number" 
      required 
      min="1"
      placeholder="e.g. 10"
    />
    <div class="form-text"></div>
  </div>

  <!-- First / Last Name -->
  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="firstName" class="form-label fw-semibold">First Name</label>
      <input 
        type="text" 
        class="form-control" 
        id="firstName" 
        name="firstName" 
        required 
        placeholder="e.g. Victor"
      />
    </div>
    <div class="col-md-6 mb-3">
      <label for="lastName" class="form-label fw-semibold">Last Name</label>
      <input 
        type="text" 
        class="form-control" 
        id="lastName" 
        name="lastName" 
        required 
        placeholder="e.g. Etaduovie"
      />
    </div>
  </div>

  <!-- Business Email -->
  <div class="mb-3">
    <label for="email" class="form-label fw-semibold">Business Email Address</label>
    <input 
      type="email" 
      class="form-control" 
      id="email" 
      name="email" 
      required 
      placeholder="you@company.com"
    />
    <div class="form-text"></div>
  </div>

  <!-- Phone & Job Title -->
  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="phone" class="form-label fw-semibold">Business Phone</label>
      <input 
        type="tel" 
        class="form-control" 
        id="phone" 
        name="phone" 
        required 
        inputmode="tel" 
        pattern="[\d\+\s\-\(\)]{7,}" 
        placeholder="+234 812 345 6789"
      />
      <div class="form-text"></div>
    </div>
    <div class="col-md-6 mb-3">
      <label for="jobTitle" class="form-label fw-semibold">Job Title (Optional)</label>
      <input 
        type="text" 
        class="form-control" 
        id="jobTitle" 
        name="jobTitle" 
        placeholder="e.g. Procurement Manager / HSE Officer"
      />
    </div>
  </div>

  <!-- Company & Country -->
  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="company" class="form-label fw-semibold">Company Name</label>
      <input 
        type="text" 
        class="form-control" 
        id="company" 
        name="company" 
        required 
        placeholder="Enter your company or organization"
      />
    </div>
    <div class="col-md-6 mb-3">
      <label for="country" class="form-label fw-semibold">Country</label>
      <input 
        list="country-list" 
        type="text" 
        class="form-control" 
        id="country" 
        name="country" 
        required 
        placeholder="e.g. Nigeria"
      />
      <datalist id="country-list">
        <option value="Nigeria">
        <option value="United States">
        <option value="United Kingdom">
        <option value="Ghana">
        <option value="Kenya">
        <option value="South Africa">
        <option value="Cameroon">
        <option value="Ivory Coast">
        <option value="United Arab Emirates">
        <option value="Canada">
      </datalist>
    </div>
  </div>

  <!-- Comments -->
  <div class="mb-3">
    <label for="comments" class="form-label fw-semibold">Questions / Comments</label>
    <textarea 
      class="form-control" 
      id="comments" 
      name="comments" 
      rows="4"
      placeholder="Tell us about your specific requirements, technical details, or delivery timeline..."
    ></textarea>
  </div>

  <!-- Consent Checkbox -->
  <div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" id="consent" name="consent" required />
    <label class="form-check-label small text-muted" for="consent">
      I agree to allow Horizon Segment to send me information and resources relevant
      to my enquiry and to store the data provided here indefinitely, or until I
      unsubscribe. Horizon Segment will not sell or share this data outside of their
      companies. Refer to our <a href="#" class="text-decoration-none" style="color: var(--primary-blue);">Privacy Policy</a> for more information.
    </label>
  </div>

  <!-- Submit -->
  <div class="text-center mt-4">
    <button style="background-color: #F12F20;
  color: #FFFFFF;
  font-family: 'Montserrat', sans-serif;
  font-weight: 600;
  text-transform: uppercase;
  padding: 12px 24px;
  border-radius: 8px;
  transition: background-color 0.3s ease;" type="submit" class="btn btn-cta px-5">
      Submit Request
    </button>
  </div>

</form>

      </div>
    </div>
  </div>
</section>

<!-- ===== Product Specification Selector & Display (Bootstrap) ===== -->
<section id="resources" class="py-5 bg-white">
  <div class="container">
    <div class="text-center mx-auto" style="max-width: 900px;">
      <h2 style="font-size: 2.0rem; font-weight: 700; color: #22338B;" class="h3 fw-bold mb-2">Product Specification Sheets</h2>
      <p class="text-muted mb-4">Select a product from the dropdown to view its technical datasheet. You can download a PDF (if available) or download the displayed sheet as an HTML snapshot.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-12 col-md-8">
        <label for="product-select" class="form-label">Select a Product</label>
        <select id="product-select" class="form-select">
          <option value="">-- Please choose a product --</option>
          <option value="hs-bh4a-spec">HS-BH4A Portable Multi-Gas Detector</option>
          <option value="bh-50-spec">BH-50 Digital Gas Control Panel</option>
          <option value="hs-dx401-spec">HS-DX401 Fixed Gas Detector</option>
          <option value="bh-90a-spec">BH-90A Portable Gas Detector</option>
          <option value="k40-spec">K40 Portable Multi-Gas Detector</option>
          <option value="k-600m-spec">K-600M 6-in-1 Multi-Gas Detector</option>
          <option value="hs-bh-4s-spec">HS-BH-4S Portable Multi-Gas Detector</option>
          <option value="four-channel-panel-spec">Four Channels Gas Control Panel</option>
          <option value="hp-882a-spec">HP-882A Digital Noise Meter</option>
          <option value="water-analyzer-spec">Handheld Multi-Parameter Water Analyzer</option>
        </select>
      </div>
    </div>

    <div id="spec-sheet-display-area" class="mt-4">
      <!-- Spec sheet card will be injected here -->
      <div id="spec-placeholder" class="card border-0 shadow-sm p-4 text-center text-muted">
        <div class="card-body">
          <p class="mb-0">No product selected. Choose a product from the dropdown to view its specification sheet.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
    // Request for quote field
document.addEventListener("DOMContentLoaded", function () {
  const params = new URLSearchParams(window.location.search);
  const product = params.get("product"); // expects ?product=xxx

  if (product) {
    const formatted = product
      .replace(/-/g, " ") // replace dashes with spaces
      .replace(/\b\w/g, (c) => c.toUpperCase()); // capitalize words
    document.getElementById("product").value = formatted;
  }
});

  const categorySelect = document.getElementById("category");
  const itemSelect = document.getElementById("item");

  const options = {
    services: [
      "Oil & Gas Support Services",
      "Process Safety Solutions",
      "Industrial Procurement",
      "Smart Solutions",
      "Surveillance",
    ],
    product: [
      "Control Panel",
      "Portable Gas Detector",
      "Water Treatment Analyzer Kit",
      "Portable Multi Gas Detector",
      "And More...",
    ],
  };

  categorySelect.addEventListener("change", function () {
    const selectedCategory = this.value;
    itemSelect.innerHTML =
      '<option value="" selected disabled>-- Select Item --</option>';

    if (options[selectedCategory]) {
      options[selectedCategory].forEach((opt) => {
        const optionElement = document.createElement("option");
        optionElement.value = opt;
        optionElement.textContent = opt;
        itemSelect.appendChild(optionElement);
      });
    }
  });

</script>
<?php include 'includes/footer.php'; ?>