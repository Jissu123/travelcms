/* =========================
   TravelCMS - Site JS
   - Swiper sliders
   - Home API hydration
   - Header hide on scroll down / show on scroll up
   ========================= */

(function () {
  // ----- Helpers -----
  function esc(s) {
    return String(s ?? "").replace(/[&<>"']/g, (m) => ({
      "&": "&amp;", "<": "&lt;", ">": "&gt;",
      '"': "&quot;", "'": "&#39;"
    }[m]));
  }
  function fmt(n) {
    try { return Number(n || 0).toLocaleString("en-IN", { maximumFractionDigits: 0 }); }
    catch (e) { return n; }
  }
  function stars(r) {
    let out = "";
    r = Number(r || 5);
    for (let i = 1; i <= 5; i++) out += `<i class="bi ${i <= r ? "bi-star-fill" : "bi-star"}"></i>`;
    return out;
  }

  // ----- Header hide on scroll down, show on scroll up -----
  (function () {
    const header = document.getElementById("siteHeader");
    if (!header) return;

    let lastY = window.scrollY;
    let ticking = false;

    function onScroll() {
      const y = window.scrollY;
      const goingDown = y > lastY;
      const threshold = 60;

      if (y > threshold && goingDown) header.classList.add("header-hidden");
      else header.classList.remove("header-hidden");

      lastY = y;
      ticking = false;
    }

    window.addEventListener("scroll", () => {
      if (!ticking) {
        window.requestAnimationFrame(onScroll);
        ticking = true;
      }
    }, { passive: true });
  })();

  // ----- Swipers -----
  function initHero() {
    const el = document.querySelector(".hero-swiper");
    if (!el || typeof Swiper === "undefined") return null;
    return new Swiper(el, {
      loop: true,
      effect: "fade",
      autoplay: { delay: 3500, disableOnInteraction: false },
      pagination: { el: ".hero .swiper-pagination", clickable: true }
    });
  }

  function initPopular() {
    const el = document.querySelector(".pop-swiper");
    if (!el || typeof Swiper === "undefined") return null;
    return new Swiper(el, {
      loop: true,
      slidesPerView: 1.15,
      spaceBetween: 12,
      breakpoints: {
        576: { slidesPerView: 2.1, spaceBetween: 14 },
        992: { slidesPerView: 3.1, spaceBetween: 18 }
      },
      navigation: { nextEl: "#popNext", prevEl: "#popPrev" },
      autoplay: { delay: 3200, disableOnInteraction: false }
    });
  }

  function initTesti() {
    const el = document.querySelector(".testi-swiper");
    if (!el || typeof Swiper === "undefined") return null;
    return new Swiper(el, {
      loop: true,
      slidesPerView: 1.05,
      spaceBetween: 12,
      breakpoints: {
        768: { slidesPerView: 2, spaceBetween: 14 },
        992: { slidesPerView: 3, spaceBetween: 16 }
      },
      autoplay: { delay: 4000, disableOnInteraction: false },
      pagination: { el: ".testi-swiper .swiper-pagination", clickable: true }
    });
  }

  const heroSwiper = initHero();
  const popSwiper = initPopular();
  const testiSwiper = initTesti();

  // ----- Home Hydration -----
  async function hydrateHome() {
    if (!window.TRAVELCMS_HOME_API) return;

    let res;
    try {
      res = await fetch(window.TRAVELCMS_HOME_API, { headers: { Accept: "application/json" } });
    } catch (e) {
      return;
    }
    if (!res.ok) return;

    const data = await res.json();

    // Hero slides
    const heroWrap = document.getElementById("heroSlides");
    if (heroWrap && Array.isArray(data.sliders) && data.sliders.length) {
      heroWrap.innerHTML = data.sliders.map(s => {
        const img = s.image_url || "/assets/img/hero-default.svg";
        const title = s.title || "Let us take you where your heart longs to be…";
        const sub = s.subtitle || "";
        return `
          <div class="swiper-slide hero-slide" style="background-image:url('${img}');background-size:cover;background-position:center;">
            <div class="hero-overlay"></div>
            <div class="container hero-inner">
              <h1 class="mb-2">${esc(title)}</h1>
              ${sub ? `<p class="mb-4">${esc(sub)}</p>` : `<p class="mb-4">Let us take you where your heart longs to be…</p>`}
            </div>
          </div>
        `;
      }).join("");
      if (heroSwiper) heroSwiper.update();
    }

    // Why choose
    const whyGrid = document.getElementById("whyChooseGrid");
    if (whyGrid && Array.isArray(data.why)) {
      whyGrid.innerHTML = data.why.slice(0, 6).map(i => `
        <div class="col-6 col-lg-2">
          <div class="card-soft text-center p-3 h-100">
            <div class="icon-bubble mx-auto mb-3"><i class="bi ${esc(i.icon || "bi-stars")}"></i></div>
            <div class="fw-semibold">${esc(i.title || "")}</div>
          </div>
        </div>
      `).join("");
    }

    // Destinations cards
    function destCard(d) {
      const img = d.image_url || "/assets/img/placeholder-destination.svg";
      const price = d.starting_price ? `Starting @ ₹${fmt(d.starting_price)}` : "";
      return `
        <div class="col-6 col-lg-3">
          <div class="card-soft overflow-hidden h-100">
            <div style="height:170px;background:url('${img}') center/cover;"></div>
            <div class="p-3">
              <div class="fw-semibold">${esc(d.name || "")}</div>
              <div class="small text-muted mb-2">${price}</div>
              <a class="btn btn-sm btn-outline-primary w-100" href="/destinations/${encodeURIComponent(d.slug)}">View Packages</a>
            </div>
          </div>
        </div>
      `;
    }

    const dom = document.getElementById("domesticGrid");
    if (dom && data.destinations?.domestic) dom.innerHTML = data.destinations.domestic.slice(0, 8).map(destCard).join("");

    const intl = document.getElementById("internationalGrid");
    if (intl && data.destinations?.international) intl.innerHTML = data.destinations.international.slice(0, 8).map(destCard).join("");

    // Popular packages
    const popWrap = document.getElementById("popularSlides");
    if (popWrap && Array.isArray(data.popularPackages)) {
      popWrap.innerHTML = data.popularPackages.slice(0, 12).map(p => `
        <div class="swiper-slide">
          <div class="card-soft overflow-hidden h-100">
            <div style="height:190px;background:url('${p.image_url || "/assets/img/placeholder-package.svg"}') center/cover;"></div>
            <div class="p-3">
              <div class="fw-semibold mb-1">${esc(p.title || "")}</div>
              <div class="small text-muted mb-2">${esc(p.duration || "")}</div>
              <div class="d-flex align-items-center justify-content-between">
                <div class="fw-bold">₹${fmt(p.price)}</div>
                <a class="btn btn-primary btn-sm" href="/packages/${encodeURIComponent(p.slug)}">Book Now</a>
              </div>
            </div>
          </div>
        </div>
      `).join("");
      if (popSwiper) popSwiper.update();
    }

    // Testimonials
    const tWrap = document.getElementById("testiSlides");
    if (tWrap && Array.isArray(data.testimonials)) {
      tWrap.innerHTML = data.testimonials.slice(0, 12).map(t => `
        <div class="swiper-slide">
          <div class="card-soft p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <img src="${t.photo_url || "/assets/img/user.svg"}" style="width:44px;height:44px;border-radius:999px;object-fit:cover" />
              <div>
                <div class="fw-semibold">${esc(t.name || "")}</div>
                <div class="text-warning small">${stars(t.rating || 5)}</div>
              </div>
            </div>
            <div class="text-muted">${esc(t.review || "")}</div>
          </div>
        </div>
      `).join("");
      if (testiSwiper) testiSwiper.update();
    }
  }

  // Run on pages where home api exists
  hydrateHome();
})();