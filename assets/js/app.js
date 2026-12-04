/**
 * Al-Mizan Legal Chambers — Carousel & Consultation Controller
 */
(function () {
  "use strict";

  const isEn = window.APP_LANG === "en";
  const toastEl = document.getElementById("toastNotification");
  let toastTimer;

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2600);
  }

  // 1. 10-Slide Auto-Rotating Legal Hero Carousel (Zero Arrows)
  const sliderSection = document.getElementById("intro-slider");
  const slides = Array.from(document.querySelectorAll(".carousel-slide"));
  const dots = Array.from(document.querySelectorAll(".line-dot"));

  let currentSlideIdx = 0;
  let sliderTimer = null;
  const intervalMs = sliderSection ? parseInt(sliderSection.dataset.interval || "4500", 10) : 4500;

  function goToSlide(index) {
    if (slides.length === 0) return;
    currentSlideIdx = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle("active", i === currentSlideIdx));
    dots.forEach((d, i) => d.classList.toggle("active", i === currentSlideIdx));
  }

  function startAutoSlide() {
    if (slides.length <= 1) return;
    if (sliderTimer) clearInterval(sliderTimer);
    sliderTimer = setInterval(() => goToSlide(currentSlideIdx + 1), intervalMs);
  }

  if (slides.length > 0) {
    startAutoSlide();
    dots.forEach((dot) => {
      dot.addEventListener("click", () => {
        goToSlide(parseInt(dot.dataset.slide, 10));
        startAutoSlide();
      });
    });
  }

  // 2. Book Legal Consultation (consultation.php)
  const cForm = document.getElementById("bookConsultationForm");
  if (cForm) {
    cForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const res = await fetch("api/consultations.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "book",
          client_name: document.getElementById("cName").value.trim(),
          client_phone: document.getElementById("cPhone").value.trim(),
          practice_name: document.getElementById("cPractice").value,
          attorney_name: document.getElementById("cAttorney").value,
          preferred_date: document.getElementById("cDate").value,
          preferred_time: document.getElementById("cTime").value,
          matter_type: document.getElementById("cMatterType").value,
          details: document.getElementById("cDetails").value.trim()
        })
      });
      const data = await res.json();
      if (data.success) {
        document.getElementById("cRefCode").textContent = data.case_ref;
        document.getElementById("cSuccessCard").hidden = false;
        showToast(isEn ? "Consultation scheduled!" : "تم تأكيد حجز الاستشارة القانونية!");
      } else {
        showToast(data.message || "Error");
      }
    });
  }

  // 3. Login Form
  const userLoginForm = document.getElementById("userLoginForm");
  if (userLoginForm) {
    userLoginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(userLoginForm);
      const res = await fetch("api/auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "login", email: fd.get("email"), password: fd.get("password") })
      });
      const data = await res.json();
      if (data.success) location.href = "my-consultations.php";
      else showToast(data.message);
    });
  }

  // Mobile Menu
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mainNav = document.getElementById("mainNav");
  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener("click", () => mainNav.classList.toggle("open"));
  }
})();
