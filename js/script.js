(function () {
  const toggler = document.getElementById("navToggler");
  const collapseEl = document.getElementById("mainNavbar");

  if (!toggler || !collapseEl) return;

  function setAriaAndBody(isOpen) {
    toggler.setAttribute("aria-expanded", String(isOpen));
    const sr = toggler.querySelector(".a11y-hidden");
    if (sr) sr.textContent = isOpen ? "Close navigation" : "Open navigation";
    document.body.classList.toggle("nav-open", isOpen);
  }

  toggler.addEventListener("click", function () {
    const willOpen = !toggler.classList.contains("open");
    toggler.classList.toggle("open", willOpen);
    toggler.classList.toggle("collapsed", !willOpen);
    setAriaAndBody(willOpen);
  });

  collapseEl.addEventListener("shown.bs.collapse", function () {
    toggler.classList.add("open");
    toggler.classList.remove("collapsed");
    setAriaAndBody(true);
  });
  collapseEl.addEventListener("hidden.bs.collapse", function () {
    toggler.classList.remove("open");
    toggler.classList.add("collapsed");
    setAriaAndBody(false);
  });

  document.querySelectorAll("#mainNavbar .close").forEach((link) => {
    link.addEventListener("click", function () {
      if (window.innerWidth < 992) {
        const bsCollapse =
          bootstrap.Collapse.getInstance(collapseEl) ||
          new bootstrap.Collapse(collapseEl, { toggle: false });
        bsCollapse.hide();
      }
    });
  });

  setAriaAndBody(toggler.classList.contains("open"));
})();

// ================== TESTIMONIAL SECTION ===============//
document.addEventListener("DOMContentLoaded", function () {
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

  setTimeout(() => {
    swiper.update();
  }, 250);
  window.addEventListener("resize", () => swiper.update());
});

/* ============ floating button (guarded) ============== */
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

// =========== Image Modal Script for Footer ============ //
document.addEventListener("DOMContentLoaded", function () {
  const modalTitle = document.getElementById("policyModalLabel");
  const modalImg = document.getElementById("policyModalImage");

  document.querySelectorAll(".policy-link").forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const title = this.dataset.title || "Policy Document";
      const imgPath = this.dataset.img || "";
      modalTitle.textContent = title;
      modalImg.src = imgPath;
      modalImg.alt = title;
    });
  });

  const modalEl = document.getElementById("policyModal");
  modalEl.addEventListener("hidden.bs.modal", () => {
    modalImg.src = "";
    modalTitle.textContent = "";
  });
});
