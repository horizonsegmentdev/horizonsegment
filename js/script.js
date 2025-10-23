/* ======= Robust site scripts (safe guards added) ======= */

/* Navbar scroll effect (already there) */
window.addEventListener("scroll", function () {
  const navbar = document.querySelector(".custom-navbar");
  if (!navbar) return;
  if (window.scrollY > 50) {
    navbar.classList.add("navbar-scrolled");
  } else {
    navbar.classList.remove("navbar-scrolled");
  }
});

/* Active link effect */
document.querySelectorAll(".nav-link").forEach((link) => {
  link.addEventListener("click", function () {
    // Remove 'active' from all links
    document
      .querySelectorAll(".nav-link")
      .forEach((nav) => nav.classList.remove("active"));
    // Add 'active' to clicked link
    this.classList.add("active");
  });
});

/* Engineering carousel animations (guarded) */
(function () {
  const engCarousel = document.getElementById("engineeringCarousel");
  if (!engCarousel) return;

  engCarousel.addEventListener("slide.bs.carousel", () => {
    const captions = engCarousel.querySelectorAll(
      ".carousel-title, .carousel-subtitle, .btn-cta"
    );
    captions.forEach((el) => {
      if (!el) return;
      el.style.opacity = 0;
      el.style.transform = "translateY(20px)";
      // Remove any existing animation styles so slid handler can reapply
      el.style.animation = "";
      el.style.animationDelay = "";
    });
  });

  engCarousel.addEventListener("slid.bs.carousel", () => {
    const activeSlide = engCarousel.querySelector(".carousel-item.active");
    if (!activeSlide) return;
    const title = activeSlide.querySelector(".carousel-title");
    const subtitle = activeSlide.querySelector(".carousel-subtitle");
    const button = activeSlide.querySelector(".btn-cta");

    if (title) {
      title.style.animation = "slideIn 1s forwards";
    }
    if (subtitle) {
      subtitle.style.animation = "slideIn 1.2s forwards";
    }
    if (button) {
      button.style.animation = "fadeUp 1s forwards";
      button.style.animationDelay = "0.6s";
    }
  });
})();

/* Industry Section carousel (card scroller) */
document.addEventListener("DOMContentLoaded", function () {
  const cardCarousel = document.querySelector("#cardCarousel");
  if (!cardCarousel) {
    // console.info("Card carousel (#cardCarousel) not found — skipping card scroller init.");
    return;
  }

  const inner = cardCarousel.querySelector(".d-flex");
  if (!inner) {
    console.warn("#cardCarousel found but .d-flex inner wrapper missing.");
    return;
  }
  const items = inner.querySelectorAll(".card");
  if (!items || items.length === 0) {
    console.warn("#cardCarousel: no .card items found to scroll.");
    return;
  }

  let currentIndex = 0;
  const totalItems = items.length;
  // visibleCards can be responsive, but here it's defaulted to 4 (desktop)
  const visibleCards = Math.max(1, Math.min(4, Math.floor(4))); // keep 4 as default

  const nextBtn = cardCarousel.querySelector(".carousel-control-next");
  const prevBtn = cardCarousel.querySelector(".carousel-control-prev");

  function updateTransform() {
    inner.style.transform = `translateX(-${
      currentIndex * (100 / visibleCards)
    }%)`;
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      if (currentIndex < totalItems - visibleCards) {
        currentIndex++;
        updateTransform();
      }
    });
  }
  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      if (currentIndex > 0) {
        currentIndex--;
        updateTransform();
      }
    });
  }
});

/* Request-for-quote / navbar collapse + dropdown hover behaviour (single DOM ready block) */
document.addEventListener("DOMContentLoaded", function () {
  const NAV_BREAKPOINT = 992; // desktop
  const navbar =
    document.querySelector(".custom-navbar") ||
    document.querySelector(".navbar");
  const toggler =
    document.querySelector(".navbar-toggler.custom-toggler") ||
    document.querySelector(".navbar-toggler");
  const collapseEl = document.querySelector("#mainNavbar"); // must match collapse id

  // Create or get Collapse instance (safe)
  let collapseInstance = null;
  if (collapseEl && typeof bootstrap !== "undefined" && bootstrap.Collapse) {
    collapseInstance = bootstrap.Collapse.getOrCreateInstance(collapseEl, {
      toggle: false,
    });
  }

  if (toggler && collapseEl && collapseInstance) {
    // Keep toggler class in sync with collapse events
    collapseEl.addEventListener("shown.bs.collapse", () => {
      toggler.classList.add("open");
      toggler.classList.remove("collapsed");
      toggler.setAttribute("aria-expanded", "true");
    });

    collapseEl.addEventListener("hidden.bs.collapse", () => {
      toggler.classList.remove("open");
      toggler.classList.add("collapsed");
      toggler.setAttribute("aria-expanded", "false");
    });

    // Defensive toggler click visual feedback
    toggler.addEventListener("click", () => {
      setTimeout(() => {
        const isOpen = collapseEl.classList.contains("show");
        toggler.classList.toggle("open", isOpen);
        toggler.classList.toggle("collapsed", !isOpen);
      }, 40);
    });

    // Close menu when a nav-link inside the collapse is clicked (mobile only)
    collapseEl.querySelectorAll(".nav-link").forEach((link) => {
      link.addEventListener("click", (ev) => {
        // ignore dropdown toggles
        if (
          link.classList.contains("dropdown-toggle") ||
          link.closest(".dropdown")
        )
          return;
        if (window.innerWidth < NAV_BREAKPOINT) collapseInstance.hide();
      });
    });

    // Click outside to close mobile menu
    document.addEventListener("click", (ev) => {
      if (!collapseEl.classList.contains("show")) return;
      if (collapseEl.contains(ev.target) || toggler.contains(ev.target)) return;
      collapseInstance.hide();
    });

    // Ensure menu is closed when resizing to desktop
    window.addEventListener("resize", () => {
      if (
        window.innerWidth >= NAV_BREAKPOINT &&
        collapseEl.classList.contains("show")
      ) {
        collapseInstance.hide();
      }
    });
  } else {
    console.warn(
      "Navbar script: toggler or collapse element not found. Check selectors (#mainNavbar and .navbar-toggler)."
    );
  }

  /* Hover-to-open on desktop for dropdowns (optional, non-blocking) */
  function isDesktop() {
    return window.innerWidth >= NAV_BREAKPOINT;
  }
  const dropdownNodes = document.querySelectorAll(".navbar .dropdown");
  dropdownNodes.forEach(function (dropdown) {
    const toggle = dropdown.querySelector('[data-bs-toggle="dropdown"]');
    if (!toggle || typeof bootstrap === "undefined" || !bootstrap.Dropdown)
      return;
    const bsDropdown = bootstrap.Dropdown.getOrCreateInstance(toggle);

    let openTimer, closeTimer;
    dropdown.addEventListener("mouseenter", function () {
      if (!isDesktop()) return;
      clearTimeout(closeTimer);
      openTimer = setTimeout(() => {
        bsDropdown.show();
        toggle.setAttribute("aria-expanded", "true");
      }, 80);
    });
    dropdown.addEventListener("mouseleave", function () {
      if (!isDesktop()) return;
      clearTimeout(openTimer);
      closeTimer = setTimeout(() => {
        bsDropdown.hide();
        toggle.setAttribute("aria-expanded", "false");
      }, 120);
    });

    // Do NOT prevent default click behavior on mobile
    toggle.addEventListener("click", function (e) {
      if (isDesktop()) {
        // If you want hover-only on desktop and prevent click, keep this. Otherwise remove the next line.
        e.preventDefault();
      }
    });
  });
}); // DOMContentLoaded wrapper end

/* ========== Product specs data & helper functions ========== */
/* ... PRODUCT_SPECS object remains unchanged (copy from your existing code) ... */

/* Renders a Bootstrap table from the specs array */
function buildSpecTable(specRows) {
  if (!specRows || !specRows.length)
    return '<p class="text-muted">Specifications not available.</p>';
  let html =
    '<div class="table-responsive"><table class="table table-sm table-striped table-bordered mb-0">';
  html +=
    '<thead class="table-light"><tr><th style="min-width:180px">Specification</th><th>Details</th></tr></thead><tbody>';
  specRows.forEach((row) => {
    html += `<tr><th class="align-middle">${escapeHtml(
      row.label
    )}</th><td class="align-middle">${escapeHtml(row.value)}</td></tr>`;
  });
  html += "</tbody></table></div>";
  return html;
}

/* small helper to escape HTML for safety */
function escapeHtml(str) {
  if (!str && str !== 0) return "";
  return String(str)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#39;");
}

/* Render a spec card into the display area */
function renderSpecSheet(productId) {
  const display = document.getElementById("spec-sheet-display-area");
  if (!display) {
    console.warn("Spec display area (#spec-sheet-display-area) not found.");
    return;
  }
  display.innerHTML = ""; // clear

  if (!productId) {
    const placeholder = document.getElementById("spec-placeholder");
    if (placeholder) {
      placeholder.classList.remove("d-none");
      display.appendChild(placeholder);
    } else {
      display.innerHTML = '<p class="text-muted">No product selected.</p>';
    }
    return;
  }

  const spec = PRODUCT_SPECS[productId];
  if (!spec) {
    display.innerHTML =
      '<div class="alert alert-warning">Specification not found for the selected product.</div>';
    return;
  }

  // build card
  const card = document.createElement("div");
  card.className = "card border-0 shadow-sm spec-card";

  // card body
  let inner = `<div class="row g-0">`;

  // left: image (if available)
  if (spec.image) {
    inner += `
      <div class="col-12 col-md-4">
        <img src="${escapeHtml(spec.image)}" alt="${escapeHtml(
      spec.title
    )}" class="img-fluid h-100 w-100 object-cover rounded-start" style="max-height:240px; object-fit:cover;">
      </div>
    `;
  }

  // right: details
  inner += `<div class="${spec.image ? "col-12 col-md-8" : "col-12"}">`;
  inner += `<div class="card-body">`;
  inner += `<h4 class="card-title mb-1">${escapeHtml(spec.title)}</h4>`;
  inner += `<p class="text-muted small mb-3">${escapeHtml(
    spec.short || ""
  )}</p>`;
  inner += buildSpecTable(spec.specs);

  // action buttons (download/view/print)
  inner += `
    <div class="d-flex flex-wrap gap-2 mt-3">
      <button type="button" class="btn btn-primary btn-sm" data-pdf="${escapeHtml(
        spec.pdfUrl || ""
      )}" data-id="${escapeHtml(productId)}" onclick="downloadSpec(event)">
        Download Sheet
      </button>

      <a href="${escapeHtml(
        spec.pdfUrl || "#"
      )}" target="_blank" class="btn btn-outline-secondary btn-sm ${
    spec.pdfUrl ? "" : "disabled"
  }" ${spec.pdfUrl ? "" : 'aria-disabled="true"'}>Open PDF</a>

      <button type="button" class="btn btn-outline-secondary btn-sm" onclick="printSpec('${escapeHtml(
        productId
      )}')">Print</button>
    </div>
  `;

  inner += `</div></div></div>`; // close right & row
  card.innerHTML = inner;
  display.appendChild(card);

  // store currently displayed html for fallback downloads
  window._currentSpecHTML = card.innerHTML;
}

/* Try to download the actual PDF; if fetch fails, fallback to downloading the rendered HTML snapshot */
async function downloadSpec(evt) {
  const btn = evt.currentTarget;
  if (!btn) return;
  const pdfUrl = btn.getAttribute("data-pdf");
  const id = btn.getAttribute("data-id") || "spec-sheet";

  if (!pdfUrl) {
    downloadHtmlSnapshot(id);
    return;
  }

  try {
    const res = await fetch(pdfUrl, { method: "GET" });
    if (!res.ok) throw new Error("PDF not available on server");
    const blob = await res.blob();
    let filename = pdfUrl.split("/").pop() || `${id}.pdf`;
    downloadBlob(blob, filename);
  } catch (err) {
    console.warn("PDF fetch failed, falling back to HTML snapshot:", err);
    downloadHtmlSnapshot(id);
  }
}

/* Download currently rendered card as an HTML file (fallback) */
function downloadHtmlSnapshot(id) {
  const contentHTML =
    window._currentSpecHTML ||
    document.getElementById("spec-sheet-display-area")?.innerHTML ||
    "<p>No content</p>";
  const doc = `...`; // keep as you had (omitted here for brevity)
  const blob = new Blob([doc], { type: "text/html" });
  downloadBlob(blob, `${id}-spec.html`);
}

/* Utility to trigger download of a blob */
function downloadBlob(blob, filename) {
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  setTimeout(() => {
    URL.revokeObjectURL(url);
    a.remove();
  }, 200);
}

/* Print the currently displayed spec (by opening a new window with content) */
function printSpec(id) {
  const contentHTML =
    window._currentSpecHTML ||
    document.getElementById("spec-sheet-display-area")?.innerHTML ||
    "<p>No content</p>";
  const popup = window.open("", "_blank", "width=900,height=700");
  if (!popup) {
    alert("Popup blocked — please allow popups to print the specification.");
    return;
  }
  popup.document.open();
  popup.document.write(`
    <html><head><title>Print - ${id}</title>
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <style>body{font-family: Arial, sans-serif; padding:20px; color:#111;} table{border-collapse:collapse;width:100%;} table th, table td{border:1px solid #ddd;padding:8px;text-align:left;} table thead{background:#f6f6f6}</style>
    </head>
    <body>${contentHTML}</body></html>`);
  popup.document.close();
  popup.focus();
  setTimeout(() => popup.print(), 350);
}

/* wire up selector change */
document.addEventListener("DOMContentLoaded", function () {
  const sel = document.getElementById("product-select");
  if (sel) {
    sel.addEventListener("change", function () {
      renderSpecSheet(this.value);
    });
  } else {
    // console.info("#product-select not present on this page.");
  }

  // keep placeholder stored
  const placeholder = document.getElementById("spec-placeholder");
  if (placeholder) placeholder.id = "spec-placeholder";
});

/* floating button (guarded) */
const mainFab = document.getElementById("mainFab");
if (mainFab) {
  mainFab.addEventListener("click", function () {
    const container = this.parentElement;
    if (container) {
      this.classList.toggle("active");
      container.classList.toggle("open");
    }
  });
}

document.addEventListener("DOMContentLoaded", function () {
  const NAV_BREAKPOINT = 992; // matches your desktop breakpoint
  const navbar =
    document.querySelector(".custom-navbar") ||
    document.querySelector(".navbar");
  const toggler =
    document.querySelector(".navbar-toggler.custom-toggler") ||
    document.querySelector(".navbar-toggler");
  const collapseEl = document.querySelector("#mainNavbar"); // must match your collapse id

  // Create or get Collapse instance (safe)
  let collapseInstance = null;
  if (collapseEl) {
    collapseInstance = bootstrap.Collapse.getOrCreateInstance(collapseEl, {
      toggle: false,
    });
  }

  // Ensure toggler exists
  if (toggler && collapseEl && collapseInstance) {
    // Keep toggler class in sync with collapse events
    collapseEl.addEventListener("shown.bs.collapse", () => {
      toggler.classList.add("open");
      toggler.classList.remove("collapsed");
      toggler.setAttribute("aria-expanded", "true");
    });

    collapseEl.addEventListener("hidden.bs.collapse", () => {
      toggler.classList.remove("open");
      toggler.classList.add("collapsed");
      toggler.setAttribute("aria-expanded", "false");
    });

    // Defensive toggler click fallback (optional)
    toggler.addEventListener("click", () => {
      // toggle class will be updated by the collapse events; this just ensures quick visual feedback
      setTimeout(() => {
        const isOpen = collapseEl.classList.contains("show");
        toggler.classList.toggle("open", isOpen);
        toggler.classList.toggle("collapsed", !isOpen);
      }, 40);
    });

    // Close menu when a nav-link inside the collapse is clicked (mobile only)
    collapseEl.querySelectorAll(".nav-link").forEach((link) => {
      link.addEventListener("click", (ev) => {
        // If link has data-bs-toggle="dropdown" or is a dropdown-toggle, ignore (let dropdown handle)
        if (
          link.classList.contains("dropdown-toggle") ||
          link.closest(".dropdown")
        )
          return;

        // Only collapse on small screens (so click on desktop won't close)
        if (window.innerWidth < NAV_BREAKPOINT) {
          collapseInstance.hide();
        }
      });
    });

    // Close when clicking outside (mobile open state)
    document.addEventListener("click", (ev) => {
      if (!collapseEl.classList.contains("show")) return;
      if (collapseEl.contains(ev.target) || toggler.contains(ev.target)) return;
      collapseInstance.hide();
    });

    // Ensure menu is closed when resizing to desktop to avoid stuck mobile menu
    window.addEventListener("resize", () => {
      if (
        window.innerWidth >= NAV_BREAKPOINT &&
        collapseEl.classList.contains("show")
      ) {
        collapseInstance.hide();
      }
    });
  } else {
    // If required elements are missing, log helpful message
    console.warn(
      "Navbar script: toggler or collapse element not found. Check your selectors (#mainNavbar and .navbar-toggler)."
    );
  }

  /* ---------- OPTIONAL: hover-to-open for desktop dropdowns ----------
     Keep this if you want hover on desktop; otherwise remove.
     Make sure your dropdown hover code doesn't prevent normal clicks on mobile.
  */

  function isDesktop() {
    return window.innerWidth >= NAV_BREAKPOINT;
  }
  const dropdownNodes = document.querySelectorAll(".navbar .dropdown");
  dropdownNodes.forEach(function (dropdown) {
    const toggle = dropdown.querySelector('[data-bs-toggle="dropdown"]');
    if (!toggle) return;
    const bsDropdown = bootstrap.Dropdown.getOrCreateInstance(toggle);

    let openTimer, closeTimer;
    // on desktop, open on hover
    dropdown.addEventListener("mouseenter", function () {
      if (!isDesktop()) return;
      clearTimeout(closeTimer);
      openTimer = setTimeout(() => {
        bsDropdown.show();
        toggle.setAttribute("aria-expanded", "true");
      }, 80);
    });
    dropdown.addEventListener("mouseleave", function () {
      if (!isDesktop()) return;
      clearTimeout(openTimer);
      closeTimer = setTimeout(() => {
        bsDropdown.hide();
        toggle.setAttribute("aria-expanded", "false");
      }, 120);
    });

    // Important: do NOT prevent default click on toggle when on mobile, only when desktop
    toggle.addEventListener("click", function (e) {
      if (isDesktop()) {
        e.preventDefault(); // keep hover-only on desktop if desired
      }
    });
  });
}); // DOMContentLoaded

/*
  Data structure containing simple specs for each product.
  - pdfUrl: assumed location for product PDF (adjust paths to match your server).
  - image: optional image path for top of spec card.
  - specs: array of { label, value } rows.
*/
const PRODUCT_SPECS = {
  "hs-bh4a-spec": {
    title: "HS-BH4A Portable Multi-Gas Detector",
    short:
      "4-gas portable detector for H2S, CO, O2 and Combustibles with bump/test and data logging.",
    image: "assets/images/hs-bh4a.jpg",
    pdfUrl: "assets/specs/hs-bh4a-spec.pdf",
    specs: [
      {
        label: "Sensors",
        value: "LPG, CO, H2S, O₂ (electrochemical/semiconductor)",
      },
      { label: "Display", value: "OLED / LCD, backlit" },
      { label: "Battery", value: "Rechargeable Li-ion (up to 16 hrs)" },
      { label: "Alarms", value: "Audible (95 dB), visual & vibration" },
      { label: "Ingress Protection", value: "IP67" },
    ],
  },

  "bh-50-spec": {
    title: "BH-50 Digital Gas Control Panel",
    short:
      "Wall-mounted digital control panel with 4/8 channel inputs and relay outputs for alarms.",
    image: "assets/images/bh-50.jpg",
    pdfUrl: "assets/specs/bh-50-spec.pdf",
    specs: [
      { label: "Channels", value: "4 or 8 configurable channels" },
      { label: "Outputs", value: "Relay (NO/NC), 4-20mA" },
      { label: "Display", value: '4.3" TFT with status indicators' },
      { label: "Power", value: "24V DC / 220VAC options" },
      { label: "Mounting", value: "Panel/wall mount" },
    ],
  },

  "hs-dx401-spec": {
    title: "HS-DX401 Fixed Gas Detector",
    short:
      "Fixed gas detector for continuous monitoring of toxic and combustible gases.",
    image: "assets/images/hs-dx401.jpg",
    pdfUrl: "assets/specs/hs-dx401-spec.pdf",
    specs: [
      { label: "Gases", value: "LPG, CH4, CO, H2S, O₂ (selectable)" },
      { label: "Output", value: "4-20mA, RS485 Modbus" },
      { label: "Response Time", value: "T90 ≤ 30s (typical)" },
      { label: "Material", value: "316L stainless steel housing option" },
      { label: "Temp Range", value: "-40°C to 60°C" },
    ],
  },

  "bh-90a-spec": {
    title: "BH-90A Portable Gas Detector",
    short: "Single/dual gas portable detector, compact and rugged.",
    image: "assets/images/bh-90a.jpg",
    pdfUrl: "assets/specs/bh-90a-spec.pdf",
    specs: [
      { label: "Sensors", value: "Single or Dual channel" },
      { label: "Battery", value: "Replaceable AA / rechargeable options" },
      { label: "Weight", value: "≈ 120 g" },
      { label: "Housing", value: "Impact-resistant polymer" },
      { label: "Certifications", value: "ATEX / IECEx (select models)" },
    ],
  },

  "k40-spec": {
    title: "K40 Portable Multi-Gas Detector",
    short:
      "Rugged 4-gas detector with long battery life and Bluetooth connectivity.",
    image: "assets/images/k40.jpg",
    pdfUrl: "assets/specs/k40-spec.pdf",
    specs: [
      { label: "Sensors", value: "H₂S, CO, O₂, LEL" },
      { label: "Connectivity", value: "Bluetooth 4.2" },
      { label: "Battery Life", value: "18-24 hrs (typical)" },
      { label: "Data Logger", value: "Internal storage, CSV export" },
    ],
  },

  "k-600m-spec": {
    title: "K-600M 6-in-1 Multi-Gas Detector",
    short: "6-gas monitor for advanced field deployments with GPS option.",
    image: "assets/images/k-600m.jpg",
    pdfUrl: "assets/specs/k-600m-spec.pdf",
    specs: [
      { label: "Sensors", value: "H₂S, CO, O₂, LEL, SO₂, NO₂" },
      { label: "GPS", value: "Optional integrated GPS" },
      { label: "Case", value: "Rugged IP68" },
      { label: "Interface", value: "USB-C / Bluetooth" },
    ],
  },

  "hs-bh-4s-spec": {
    title: "HS-BH-4S Portable Multi-Gas Detector",
    short:
      "Lightweight 4-gas monitor for personal safety with fast response sensors.",
    image: "assets/images/hs-bh-4s.jpg",
    pdfUrl: "assets/specs/hs-bh-4s-spec.pdf",
    specs: [
      { label: "Sensors", value: "H₂S, CO, O₂, LEL" },
      { label: "Alarm Modes", value: "TWA/STEL/Latching" },
      { label: "Display", value: "Numeric + icons" },
      { label: "Warranty", value: "12 months" },
    ],
  },

  "four-channel-panel-spec": {
    title: "Four Channel Gas Control Panel",
    short:
      "Compact 4-channel gas detection control panel with local alarm and remote outputs.",
    image: "assets/images/four-channel-panel.jpg",
    pdfUrl: "assets/specs/four-channel-panel-spec.pdf",
    specs: [
      { label: "Channels", value: "4" },
      { label: "Relay Contacts", value: "2 x per channel (Alarm & Fault)" },
      { label: "Enclosure", value: "IP54 powder-coated steel" },
    ],
  },

  "hp-882a-spec": {
    title: "HP-882A Digital Noise Meter",
    short:
      "Precision handheld sound level meter for occupational noise surveys.",
    image: "assets/images/hp-882a.jpg",
    pdfUrl: "assets/specs/hp-882a-spec.pdf",
    specs: [
      { label: "Range", value: "30 ~ 130 dB" },
      { label: "Accuracy", value: "±1.5 dB" },
      { label: "Weighting", value: "A & C" },
      { label: "Output", value: "USB / analog" },
    ],
  },

  "water-analyzer-spec": {
    title: "Handheld Multi-Parameter Water Analyzer",
    short:
      "Portable analyzer for pH, conductivity, dissolved oxygen, turbidity and more.",
    image: "assets/images/water-analyzer.jpg",
    pdfUrl: "assets/specs/water-analyzer-spec.pdf",
    specs: [
      { label: "Parameters", value: "pH, EC, TDS, DO, Turbidity" },
      { label: "Calibration", value: "Automatic / manual" },
      { label: "Battery", value: "Rechargeable Li-ion, up to 10 hrs" },
    ],
  },
};

/* Renders a Bootstrap table from the specs array */
function buildSpecTable(specRows) {
  if (!specRows || !specRows.length)
    return '<p class="text-muted">Specifications not available.</p>';
  let html =
    '<div class="table-responsive"><table class="table table-sm table-striped table-bordered mb-0">';
  html +=
    '<thead class="table-light"><tr><th style="min-width:180px">Specification</th><th>Details</th></tr></thead><tbody>';
  specRows.forEach((row) => {
    html += `<tr><th class="align-middle">${escapeHtml(
      row.label
    )}</th><td class="align-middle">${escapeHtml(row.value)}</td></tr>`;
  });
  html += "</tbody></table></div>";
  return html;
}

/* small helper to escape HTML for safety */
function escapeHtml(str) {
  if (!str && str !== 0) return "";
  return String(str)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#39;");
}

/* Render a spec card into the display area */
function renderSpecSheet(productId) {
  const display = document.getElementById("spec-sheet-display-area");
  display.innerHTML = ""; // clear

  if (!productId) {
    document.getElementById("spec-placeholder")?.classList.remove("d-none");
    display.appendChild(document.getElementById("spec-placeholder"));
    return;
  }

  const spec = PRODUCT_SPECS[productId];
  if (!spec) {
    display.innerHTML =
      '<div class="alert alert-warning">Specification not found for the selected product.</div>';
    return;
  }

  // build card
  const card = document.createElement("div");
  card.className = "card border-0 shadow-sm spec-card";

  // card body
  let inner = `<div class="row g-0">`;

  // left: image (if available)
  if (spec.image) {
    inner += `
      <div class="col-12 col-md-4">
        <img src="${escapeHtml(spec.image)}" alt="${escapeHtml(
      spec.title
    )}" class="img-fluid h-100 w-100 object-cover rounded-start" style="max-height:240px; object-fit:cover;">
      </div>
    `;
  }

  // right: details
  inner += `<div class="${spec.image ? "col-12 col-md-8" : "col-12"}">`;
  inner += `<div class="card-body">`;
  inner += `<h4 class="card-title mb-1">${escapeHtml(spec.title)}</h4>`;
  inner += `<p class="text-muted small mb-3">${escapeHtml(
    spec.short || ""
  )}</p>`;
  inner += buildSpecTable(spec.specs);

  // action buttons (download/view/print)
  inner += `
    <div class="d-flex flex-wrap gap-2 mt-3">
      <button type="button" class="btn btn-primary btn-sm" data-pdf="${escapeHtml(
        spec.pdfUrl || ""
      )}" data-id="${escapeHtml(productId)}" onclick="downloadSpec(event)">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-download me-1" viewBox="0 0 16 16">
          <path d="M.5 9.9a.5.5 0 0 1 .5-.4h4.5v3a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-3h4.5a.5.5 0 0 1 .5.4V11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V9.9z"/>
          <path d="M7.646 1.146a.5.5 0 0 1 .708 0L10.5 3.293 9.793 4 8 2.207 8 9.5a.5.5 0 0 1-1 0V2.207L4.207 4 3.5 3.293 6.354 1.146z"/>
        </svg>
        Download Sheet
      </button>

      <a href="${escapeHtml(
        spec.pdfUrl || "#"
      )}" target="_blank" class="btn btn-outline-secondary btn-sm ${
    spec.pdfUrl ? "" : "disabled"
  }" ${spec.pdfUrl ? "" : 'aria-disabled="true"'}>Open PDF</a>

      <button type="button" class="btn btn-outline-secondary btn-sm" onclick="printSpec('${escapeHtml(
        productId
      )}')">Print</button>
    </div>
  `;

  inner += `</div></div></div>`; // close right & row
  card.innerHTML = inner;
  display.appendChild(card);

  // store currently displayed html for fallback downloads
  window._currentSpecHTML = card.innerHTML;
}

/* Try to download the actual PDF; if fetch fails, fallback to downloading the rendered HTML snapshot */
async function downloadSpec(evt) {
  const btn = evt.currentTarget;
  const pdfUrl = btn.getAttribute("data-pdf");
  const id = btn.getAttribute("data-id") || "spec-sheet";

  // If pdfUrl is empty or likely missing, fallback immediately
  if (!pdfUrl) {
    downloadHtmlSnapshot(id);
    return;
  }

  try {
    // try to fetch the PDF
    const res = await fetch(pdfUrl, { method: "GET" });
    if (!res.ok) throw new Error("PDF not available on server");
    const blob = await res.blob();
    // determine filename
    let filename = pdfUrl.split("/").pop() || `${id}.pdf`;
    // if content-disposition filename available, you could parse it here (omitted)
    downloadBlob(blob, filename);
  } catch (err) {
    // fallback to HTML snapshot download
    console.warn("PDF fetch failed, falling back to HTML snapshot:", err);
    downloadHtmlSnapshot(id);
  }
}

/* Download currently rendered card as an HTML file (fallback) */
function downloadHtmlSnapshot(id) {
  const contentHTML =
    window._currentSpecHTML ||
    document.getElementById("spec-sheet-display-area").innerHTML;
  const doc = `
  <!doctype html>
  <html>
    <head>
      <meta charset="utf-8">
      <title>${id} - specification</title>
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <style>
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; padding: 18px; color:#111; }
        table { border-collapse: collapse; width:100%; }
        table th, table td { border: 1px solid #ddd; padding: 8px; text-align:left; }
        table thead { background:#f6f6f6; font-weight:600; }
      </style>
    </head>
    <body>
      <h2>Specification: ${id}</h2>
      ${contentHTML}
    </body>
  </html>
  `;
  const blob = new Blob([doc], { type: "text/html" });
  downloadBlob(blob, `${id}-spec.html`);
}

/* Utility to trigger download of a blob */
function downloadBlob(blob, filename) {
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  setTimeout(() => {
    URL.revokeObjectURL(url);
    a.remove();
  }, 200);
}

/* Print the currently displayed spec (by opening a new window with content) */
function printSpec(id) {
  const contentHTML =
    window._currentSpecHTML ||
    document.getElementById("spec-sheet-display-area").innerHTML;
  const popup = window.open("", "_blank", "width=900,height=700");
  popup.document.open();
  popup.document.write(`
    <html><head><title>Print - ${id}</title>
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <style>body{font-family: Arial, sans-serif; padding:20px; color:#111;} table{border-collapse:collapse;width:100%;} table th, table td{border:1px solid #ddd;padding:8px;text-align:left;} table thead{background:#f6f6f6}</style>
    </head>
    <body>${contentHTML}</body></html>`);
  popup.document.close();
  popup.focus();
  setTimeout(() => popup.print(), 350);
}

/* wire up selector change */
document.addEventListener("DOMContentLoaded", function () {
  const sel = document.getElementById("product-select");
  sel.addEventListener("change", function () {
    renderSpecSheet(this.value);
  });

  // keep placeholder stored
  const placeholder = document.getElementById("spec-placeholder");
  if (placeholder) placeholder.id = "spec-placeholder";
});

document.addEventListener("DOMContentLoaded", function () {
  // Initialize Swiper with observers so it recalculates if the container was hidden earlier
  const swiper = new Swiper(".mySwiper", {
    loop: true,
    spaceBetween: 24,
    slidesPerView: 3, // default
    grabCursor: true,
    keyboard: { enabled: true, onlyInViewport: true },
    watchOverflow: true,
    observer: true,
    observeParents: true,
    autoplay: { delay: 4500, disableOnInteraction: false },
    pagination: { el: ".swiper-pagination", clickable: true },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      0: { slidesPerView: 1, spaceBetween: 12 },
      576: { slidesPerView: 1, spaceBetween: 12 },
      768: { slidesPerView: 2, spaceBetween: 16 },
      992: { slidesPerView: 3, spaceBetween: 24 },
    },
  });

  // Force an update once everything settles (useful if page layout changes)
  setTimeout(() => {
    swiper.update();
  }, 250);
  // Also trigger update on window resize
  window.addEventListener("resize", () => swiper.update());
});

// testimonia section
