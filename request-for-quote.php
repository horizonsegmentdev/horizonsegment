<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Request For Quote</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="assets/images/logo.png" type="image/png" sizes="32x32">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="apple-touch-icon" href="assets/images/logo.png">
  <link rel="shortcut icon" href="assets/images/logo.png">

  <!-- Google Fonts -->
  <!-- Google Font: Montserrat -->
  <!-- <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet"> -->

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <!-- Font Awesome for Arrow -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/styles.css">
  <!-- Custom CSS -->
   <!-- Mobile & viewport -->
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Charset -->
<meta charset="utf-8">

<!-- Open Graph (Facebook / LinkedIn) -->
<meta property="og:site_name" content="Horizon Segment">
<meta property="og:title" content="Process Safety & Oilfield Services — Horizon Segment">
<meta property="og:description" content="Gas detection, fire protection, well intervention, water treatment and instrumentation solutions — deployment, calibration & support.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.horizonsegment.com/">
<meta property="og:image" content="https://www.horizonsegment.com/assets/images/logo.png">
<meta property="og:image:alt" content="Horizon Segment process safety team at work">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Process Safety & Oilfield Services — YourCompany">
<meta name="twitter:description" content="Gas detection, fire protection, well intervention and instrumentation solutions.">
<meta name="twitter:image" content="https://www.horizonsegment.com/assets/images/logo.png">

<!-- Canonical & icons -->
<link rel="icon" href="assets/images/logo.png" type="image/png" sizes="32x32">
<link rel="apple-touch-icon" href="assets/images/logo.png">

<!-- Preconnect & preload for performance -->
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preload" as="image" href="assets/images/logo.png.jpg">
<link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<!-- Fonts - use font-display swap in CSS -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">

<!-- Structured data (Website & Organization) - replace placeholders below -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://www.horizonsegment.com.com/#org",
      "name": "HorizonSegment",
      "url": "https://www.horizonsegment.com/",
      "logo": "https://www.horizonsegment.com/assets/images/logo.png",
      "contactPoint": [{
        "@type": "ContactPoint",
        "telephone": "+234-708-433-1576",
        "contactType": "customer service",
        "areaServed": "NG"
      }]
    },
    {
      "@type": "WebSite",
      "@id": "https://www.horizonsegment.com/#website",
      "url": "https://www.horizonsegment.com/",
      "name": "HorizonSegment",
      "publisher": { "@id": "https://www.horizonsegment.com/#org" }
    }
  ]
}
</script>


</head>
<body>

<?php include 'includes/header.php'; ?>
<!-- Page Content Starts -->


 <main class="pt-5">
<!-- Request for Quote Page -->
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
        <form action="/includes/send-quote" method="POST" enctype="multipart/form-data" class="rfq-form p-4 rounded shadow-sm bg-white">



  <!-- Product auto-filled (readonly) -->
  <div class="mb-3">
    <label for="product" class="form-label fw-semibold">Product Name</label>
    <input
      type="text"
      class="form-control"
      id="product"
      name="product"
      readonly
      placeholder="Selected product (will be auto-filled) — e.g. HS-90A"
      aria-describedby="productHelp"
    />
    <div id="productHelp" class="form-text"></div>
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
      step="1"
      placeholder="e.g. 1"
      aria-label="Quantity"
    />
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
        maxlength="60"
        placeholder="e.g. Jane"
        autocomplete="given-name"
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
        maxlength="60"
        placeholder="e.g. Doe"
        autocomplete="family-name"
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
      autocomplete="email"
      aria-describedby="emailHelp"
    />
    <div id="emailHelp" class="form-text"></div>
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
        aria-describedby="phoneHelp"
      />
      <div id="phoneHelp" class="form-text"></div>
    </div>
    <div class="col-md-6 mb-3">
      <label for="jobTitle" class="form-label fw-semibold">Job Title (Optional)</label>
      <input
        type="text"
        class="form-control"
        id="jobTitle"
        name="jobTitle"
        placeholder="e.g. HSE Manager / Procurement Lead"
        maxlength="80"
        autocomplete="organization-title"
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
        placeholder="Your company or organisation"
        maxlength="100"
        autocomplete="organization"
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
        autocomplete="country"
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

  <!-- Market Sector (optional quick-select) -->
  <div class="mb-3">
    <label for="sector" class="form-label fw-semibold">Market Sector (optional)</label>
    <select id="sector" name="sector" class="form-select" aria-label="Market Sector">
      <option value="" selected>Choose sector (optional)</option>
      <option value="Oil & Gas Support Services">Oil & Gas Support Services</option>
      <option value="Marine & Offshore">Marine & Offshore</option>
      <option value="Industrial & Manufacturing">Industrial & Manufacturing</option>
      <option value="Power & Energy Solutions">Power & Energy Solutions</option>
      <option value="Government & Infrastructure">Government & Infrastructure</option>
      <option value="Life Sciences & Environmental">Life Sciences & Environmental</option>
      <option value="Security & Surveillance">Security & Surveillance</option>
      <option value="Other">Other</option>
    </select>
    <div class="form-text"></div>
  </div>

  <!-- Comments -->
  <div class="mb-3">
    <label for="comments" class="form-label fw-semibold">Questions / Comments</label>
    <textarea
      class="form-control"
      id="comments"
      name="comments"
      rows="4"
      placeholder="Tell us about application details, site conditions, certifications required, or any special delivery/installation needs."
    ></textarea>
  </div>

  <!-- Consent Checkbox -->
  <div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" id="consent" name="consent" value="1" required />
    <label class="form-check-label small text-muted" for="consent">
      I agree to allow Horizon Segment to send me information and resources relevant
      to my enquiry and to store the data provided here. I may unsubscribe at any time.
      Horizon Segment will not sell or share this data outside of their companies.
      Refer to our <a href="#" class="text-decoration-none" style="color: var(--primary-blue);">Privacy Policy</a>.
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

</script>
<?php include 'includes/footer.php'; ?>