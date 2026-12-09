/* Deen The Bookman — storefront scripts (no build step required) */
(function () {
  "use strict";

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
  var csrf = ($('meta[name="csrf-token"]') || {}).content || "";
  var mobileQ = window.matchMedia("(max-width: 768px)");

  function escapeHtml(str) {
    return String(str == null ? "" : str).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }

  /* ---------- Toast ---------- */
  var toastTimer;
  function showToast(msg, isError) {
    var t = $("#toast");
    if (!t) return;
    t.innerHTML = '<i class="fa-solid ' + (isError ? "fa-circle-exclamation" : "fa-circle-check") +
      '" style="color:' + (isError ? "#ff9b94" : "#e2b955") + ';margin-right:8px"></i>' + escapeHtml(msg);
    t.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { t.classList.remove("show"); }, 3000);
  }
  window.showToast = showToast;

  function setCartCount(n) {
    $$("[data-cart-count]").forEach(function (c) {
      c.textContent = n;
      c.classList.toggle("has-items", n > 0);
      c.classList.add("bump");
      setTimeout(function () { c.classList.remove("bump"); }, 300);
    });
  }

  function postForm(form) {
    return fetch(form.action, {
      method: "POST",
      headers: { "X-Requested-With": "XMLHttpRequest", "Accept": "application/json", "X-CSRF-TOKEN": csrf },
      body: new FormData(form),
      credentials: "same-origin"
    });
  }

  /* ---------- Alerts ---------- */
  $$(".alert__close").forEach(function (b) {
    b.addEventListener("click", function () { b.closest(".alert").remove(); });
  });

  /* ---------- Confirm dialogs ---------- */
  document.addEventListener("submit", function (e) {
    var form = e.target;
    if (form.matches && form.matches("[data-confirm]") && !window.confirm(form.getAttribute("data-confirm"))) {
      e.preventDefault();
      e.stopImmediatePropagation();
    }
  }, true);

  /* ---------- Add to cart (AJAX with normal-form fallback) ---------- */
  document.addEventListener("submit", function (e) {
    var form = e.target;
    if (!form.classList || !form.classList.contains("js-add-to-cart")) return;
    if (e.submitter && e.submitter.classList.contains("js-no-ajax")) return; // "Buy now" goes straight to checkout
    if (!window.fetch || !window.FormData) return;
    e.preventDefault();

    var btn = e.submitter || form.querySelector('button[type="submit"]');
    if (btn && btn.disabled) return;
    var original = btn ? btn.innerHTML : "";
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Adding'; }

    postForm(form).then(function (res) {
      if (res.status === 419) { form.submit(); return null; } // session expired: let the server handle it
      return res.json().then(function (data) { return { ok: res.ok, data: data }; });
    }).then(function (r) {
      if (!r) return;
      if (typeof r.data.count === "number") setCartCount(r.data.count);
      showToast(r.data.message || (r.ok ? "Added to cart" : "Could not add to cart"), !r.ok);
      if (btn) {
        btn.disabled = false;
        if (r.ok) {
          btn.classList.add("added");
          btn.innerHTML = '<i class="fa-solid fa-check"></i> Added';
          setTimeout(function () { btn.classList.remove("added"); btn.innerHTML = original; }, 1600);
        } else {
          btn.innerHTML = original;
        }
      }
      if (r.ok && navigator.vibrate) navigator.vibrate(15);
    }).catch(function () {
      if (btn) { btn.disabled = false; btn.innerHTML = original; }
      form.submit();
    });
  });

  /* ---------- Wishlist toggle ---------- */
  document.addEventListener("submit", function (e) {
    var form = e.target;
    if (!form.classList || !form.classList.contains("js-wishlist") || !window.fetch) return;
    e.preventDefault();
    var btn = form.querySelector("button");
    postForm(form).then(function (res) {
      if (res.status === 401 || res.status === 419) { form.submit(); return null; }
      return res.json();
    }).then(function (data) {
      if (!data) return;
      showToast(data.message);
      btn.classList.toggle("is-saved", !!data.saved);
      btn.querySelector("i").className = (data.saved ? "fa-solid" : "fa-regular") + " fa-heart";
      btn.querySelector("span").textContent = data.saved ? "Saved" : "Save to Wishlist";
    }).catch(function () { form.submit(); });
  });

  /* ---------- Newsletter ---------- */
  $$(".js-newsletter").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      if (!window.fetch) return;
      e.preventDefault();
      postForm(form).then(function (res) {
        return res.json().then(function (d) { return { ok: res.ok, d: d }; });
      }).then(function (r) {
        if (r.ok) { showToast(r.d.message); form.reset(); }
        else { showToast((r.d.errors && r.d.errors.email && r.d.errors.email[0]) || r.d.message || "Please enter a valid email.", true); }
      }).catch(function () { form.submit(); });
    });
  });

  /* ---------- Quantity steppers ---------- */
  $$("[data-qty]").forEach(function (box) {
    var input = box.querySelector("input");
    var form = box.closest("form");
    var timer;
    function clamp(v) {
      var min = parseInt(input.min || "1", 10), max = parseInt(input.max || "99", 10);
      v = parseInt(v, 10);
      if (isNaN(v)) v = min;
      return Math.max(min, Math.min(max, v));
    }
    function changed() {
      if (!box.hasAttribute("data-autosubmit")) return;
      clearTimeout(timer);
      timer = setTimeout(function () { form.submit(); }, 450);
    }
    box.querySelectorAll("[data-step]").forEach(function (b) {
      b.addEventListener("click", function () {
        var before = input.value;
        input.value = clamp((parseInt(input.value, 10) || 0) + parseInt(b.getAttribute("data-step"), 10));
        if (String(before) !== String(input.value)) changed();
        else if (parseInt(b.getAttribute("data-step"), 10) > 0) showToast("No more copies available", true);
      });
    });
    input.addEventListener("change", function () { input.value = clamp(input.value); changed(); });
  });

  /* ---------- Auto-submit selects ---------- */
  $$(".js-autosubmit").forEach(function (s) {
    s.addEventListener("change", function () { s.form.submit(); });
  });

  /* ---------- Password visibility ---------- */
  $$(".pw-toggle").forEach(function (b) {
    b.addEventListener("click", function () {
      var input = b.parentElement.querySelector("input");
      var show = input.type === "password";
      input.type = show ? "text" : "password";
      b.innerHTML = '<i class="fa-regular ' + (show ? "fa-eye-slash" : "fa-eye") + '"></i>';
      b.setAttribute("aria-label", show ? "Hide password" : "Show password");
    });
  });

  /* ---------- Checkout ---------- */
  var checkoutForm = $("#checkoutForm");
  if (checkoutForm) {
    var bankBox = $("[data-bank-box]");
    $$('input[name="payment_method"]', checkoutForm).forEach(function (r) {
      r.addEventListener("change", function () {
        if (bankBox) bankBox.hidden = !(r.checked && r.value === "bank");
      });
    });
    checkoutForm.addEventListener("submit", function () {
      var b = $("#placeOrder");
      if (b) { b.classList.add("is-loading"); b.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Placing your order…'; }
    });
  }

  /* ---------- Shop filters drawer ---------- */
  $$("[data-open-filters]").forEach(function (b) {
    b.addEventListener("click", function () { document.body.classList.add("filters-open", "lock"); });
  });
  $$("[data-close-filters]").forEach(function (b) {
    b.addEventListener("click", function () { document.body.classList.remove("filters-open", "lock"); });
  });

  /* ---------- Header: sticky shadow + back to top ---------- */
  var header = $("#header");
  var toTop = $("#toTop");
  window.addEventListener("scroll", function () {
    if (header) header.classList.toggle("scrolled", window.scrollY > 40);
    if (toTop) toTop.classList.toggle("show", window.scrollY > 500);
  }, { passive: true });
  if (toTop) toTop.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

  /* ---------- Mobile drawer menu ---------- */
  var nav = $("#nav");
  function setMenu(open) {
    if (!nav || !header) return;
    nav.classList.toggle("open", open);
    header.classList.toggle("menu-open", open);
    document.body.classList.toggle("lock", open && mobileQ.matches);
  }
  var burger = $("#burger");
  if (burger) burger.addEventListener("click", function () { setMenu(!nav.classList.contains("open")); });
  var drawerClose = $("#drawerClose");
  if (drawerClose) drawerClose.addEventListener("click", function () { setMenu(false); });
  var overlay = $("#overlay");
  if (overlay) overlay.addEventListener("click", function () { setMenu(false); });
  if (nav) {
    $$(".nav__item > .nav__link", nav).forEach(function (link) {
      link.addEventListener("click", function (e) {
        if (window.innerWidth > 992) return;
        e.preventDefault();
        link.parentElement.classList.toggle("expanded");
      });
    });
    var sx = null;
    nav.addEventListener("touchstart", function (e) { sx = e.touches[0].clientX; }, { passive: true });
    nav.addEventListener("touchend", function (e) {
      if (sx !== null && e.changedTouches[0].clientX - sx < -60) setMenu(false);
      sx = null;
    });
  }

  /* ---------- Search toggle + live suggestions ---------- */
  var searchInput = $("#searchInput");
  var suggest = $("#suggest");
  function setSearch(open) {
    if (!header) return;
    header.classList.toggle("search-open", open);
    if (open && searchInput) setTimeout(function () { searchInput.focus(); }, 150);
  }
  var searchToggle = $("#searchToggle");
  if (searchToggle) searchToggle.addEventListener("click", function () { setSearch(!header.classList.contains("search-open")); });
  var tabSearch = $("#tabSearch");
  if (tabSearch) tabSearch.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
    setSearch(true);
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      setMenu(false);
      setSearch(false);
      document.body.classList.remove("filters-open", "lock");
      if (suggest) suggest.hidden = true;
    }
  });

  if (searchInput && suggest && window.fetch) {
    var sTimer, lastQ = "", active = -1, ctrl = null;
    function closeSuggest() { suggest.hidden = true; active = -1; }
    function render(items, q) {
      if (!items.length) {
        suggest.innerHTML = '<div class="sg-empty">No matches for “' + escapeHtml(q) + '”. Press Enter to search.</div>';
      } else {
        suggest.innerHTML = items.map(function (b) {
          var thumb = b.image ? '<img src="' + escapeHtml(b.image) + '" alt="">' : '<span class="sg-thumb"></span>';
          return '<a href="' + escapeHtml(b.url) + '">' + thumb + '<div><strong>' + escapeHtml(b.title) + '</strong><small>' +
            escapeHtml((b.author ? b.author + " · " : "") + b.condition) + '</small></div><span class="sg-price">' + escapeHtml(b.price) + "</span></a>";
        }).join("") + '<a class="sg-all" href="' + escapeHtml(searchInput.form.action) + "?q=" + encodeURIComponent(q) + '">See all results <i class="fa-solid fa-arrow-right"></i></a>';
      }
      suggest.hidden = false;
      active = -1;
    }
    searchInput.addEventListener("input", function () {
      var q = searchInput.value.trim();
      clearTimeout(sTimer);
      if (q.length < 2) { closeSuggest(); lastQ = ""; return; }
      sTimer = setTimeout(function () {
        if (q === lastQ) { suggest.hidden = false; return; }
        lastQ = q;
        if (ctrl && ctrl.abort) ctrl.abort();
        ctrl = window.AbortController ? new AbortController() : null;
        fetch(suggest.getAttribute("data-url") + "?q=" + encodeURIComponent(q), {
          headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" },
          signal: ctrl ? ctrl.signal : undefined
        }).then(function (r) { return r.ok ? r.json() : []; })
          .then(function (items) { if (searchInput.value.trim() === q) render(items, q); })
          .catch(function () {});
      }, 220);
    });
    searchInput.addEventListener("keydown", function (e) {
      var links = $$("a", suggest);
      if (suggest.hidden || !links.length) return;
      if (e.key === "ArrowDown" || e.key === "ArrowUp") {
        e.preventDefault();
        active = (active + (e.key === "ArrowDown" ? 1 : -1) + links.length) % links.length;
        links.forEach(function (l, i) { l.classList.toggle("is-active", i === active); });
      } else if (e.key === "Enter" && active >= 0) {
        e.preventDefault();
        window.location.href = links[active].href;
      }
    });
    document.addEventListener("click", function (e) {
      if (!e.target.closest("#searchForm")) closeSuggest();
    });
  }

  /* ---------- Carousels (native scrolling + arrow buttons) ---------- */
  $$("[data-carousel]").forEach(function (car) {
    var track = car.querySelector(".carousel__track");
    if (!track) return;
    var btns = $$(".carousel__nav button", car);
    function update() {
      var max = track.scrollWidth - track.clientWidth - 2;
      btns.forEach(function (b) {
        var dir = parseInt(b.getAttribute("data-dir"), 10);
        b.disabled = dir < 0 ? track.scrollLeft <= 2 : track.scrollLeft >= max;
      });
    }
    btns.forEach(function (b) {
      b.addEventListener("click", function () {
        track.scrollBy({ left: parseInt(b.getAttribute("data-dir"), 10) * Math.max(200, track.clientWidth * 0.8), behavior: "smooth" });
      });
    });
    track.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    update();
  });

  /* ---------- Hero slider ---------- */
  var slides = $$(".slide");
  var dots = $("#dots");
  if (slides.length > 1 && dots) {
    var current = 0, heroTimer;
    slides.forEach(function (_, i) {
      var b = document.createElement("button");
      b.type = "button";
      b.setAttribute("aria-label", "Slide " + (i + 1));
      b.addEventListener("click", function () { goTo(i); });
      dots.appendChild(b);
    });
    function goTo(i) {
      slides[current].classList.remove("active");
      dots.children[current].classList.remove("active");
      current = (i + slides.length) % slides.length;
      slides[current].classList.add("active");
      dots.children[current].classList.add("active");
      clearInterval(heroTimer);
      heroTimer = setInterval(function () { goTo(current + 1); }, 6500);
    }
    var next = $("#nextSlide"), prev = $("#prevSlide");
    if (next) next.addEventListener("click", function () { goTo(current + 1); });
    if (prev) prev.addEventListener("click", function () { goTo(current - 1); });
    var hx = null, hero = $(".hero");
    if (hero) {
      hero.addEventListener("touchstart", function (e) { hx = e.touches[0].clientX; }, { passive: true });
      hero.addEventListener("touchend", function (e) {
        if (hx === null) return;
        var dx = e.changedTouches[0].clientX - hx;
        if (Math.abs(dx) > 50) goTo(current + (dx < 0 ? 1 : -1));
        hx = null;
      });
    }
    goTo(0);
  } else {
    var prevB = $("#prevSlide"), nextB = $("#nextSlide");
    if (prevB) prevB.hidden = true;
    if (nextB) nextB.hidden = true;
  }

  /* ---------- Reveal on scroll + counters ---------- */
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("visible"); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    $$(".reveal").forEach(function (el) { io.observe(el); });

    var counterIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target, to = parseInt(el.getAttribute("data-to"), 10) || 0, dur = 1600, t0 = performance.now();
        (function tick(now) {
          var p = Math.min((now - t0) / dur, 1);
          el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))).toLocaleString("en-US");
          if (p < 1) requestAnimationFrame(tick);
        })(t0);
        counterIO.unobserve(el);
      });
    }, { threshold: 0.5 });
    $$(".count").forEach(function (el) { counterIO.observe(el); });
  } else {
    $$(".reveal").forEach(function (el) { el.classList.add("visible"); });
    $$(".count").forEach(function (el) { el.textContent = (parseInt(el.getAttribute("data-to"), 10) || 0).toLocaleString("en-US"); });
  }

  /* ---------- FAQ: one open at a time ---------- */
  var faqs = $$(".faq__list details");
  faqs.forEach(function (d) {
    d.addEventListener("toggle", function () {
      if (d.open) faqs.forEach(function (o) { if (o !== d) o.open = false; });
    });
  });
})();
