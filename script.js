const mobileQ = window.matchMedia("(max-width: 768px)");

// ===== Book data =====
const books = [
  { title: "The Holy Quran", cover: "Holy<br>Quran", price: 2500, rating: 4.9, bg: "linear-gradient(135deg,#0f4a2a,#06301a)", color: "#e8c46a", border: "#c9a24a" },
  { title: "Islamic Guidance", cover: "Islamic<br>Guidance", price: 1800, rating: 4.8, bg: "linear-gradient(180deg,#fbf1dc,#e9cf9c 70%,#b98a4a)", color: "#3b2a14" },
  { title: "Self Development", cover: "Self<br>Development", price: 1500, rating: 4.7, bg: "linear-gradient(135deg,#1c3a78,#0d1f4a)", color: "#f2c45a" },
  { title: "Stories for Children", cover: "Stories for<br>Children", price: 1200, rating: 4.8, bg: "linear-gradient(180deg,#8fd3f4 0%,#bfe9ff 55%,#7cc46a 56%,#4ea24a)", color: "#1d3a6b" },
  { title: "Positive Mindset", cover: "Positive<br>Mindset", price: 1500, rating: 4.7, bg: "linear-gradient(180deg,#1d2b55,#c4452a 60%,#f2a33a)", color: "#fff" },
  { title: "Healthy Living", cover: "Healthy<br>Living", price: 1300, rating: 4.6, bg: "radial-gradient(circle at 20% 20%,#cfe6b8 10%,transparent 30%),radial-gradient(circle at 80% 85%,#a8d18a 12%,transparent 32%),#f8f5ea", color: "#2f5a2a" },
  { title: "Prophets' Stories", cover: "Prophets'<br>Stories", price: 1650, rating: 4.9, bg: "linear-gradient(135deg,#6a2c1d,#3a1409)", color: "#f2c45a" },
  { title: "Learn Arabic", cover: "Learn<br>Arabic", price: 1400, rating: 4.5, bg: "linear-gradient(135deg,#0c363d,#1e6b74)", color: "#e2b955" },
  { title: "Time Management", cover: "Time<br>Management", price: 1350, rating: 4.6, bg: "linear-gradient(135deg,#c3932d,#d8780c)", color: "#0c363d" },
];

const fmt = n => "LKR " + n.toLocaleString("en-US");

function stars(r) {
  let html = "";
  for (let i = 1; i <= 5; i++) {
    if (r >= i) html += '<i class="fa-solid fa-star"></i>';
    else if (r >= i - 0.5) html += '<i class="fa-solid fa-star-half-stroke"></i>';
    else html += '<i class="fa-regular fa-star"></i>';
  }
  return html + `<small>(${r})</small>`;
}

// ===== Render best sellers =====
const track = document.getElementById("track");
track.innerHTML = books.map((b, i) => `
  <article class="book-card">
    <div class="cover" style="background:${b.bg};color:${b.color};${b.border ? `outline:2px solid ${b.border};outline-offset:-7px;` : ""}">${b.cover}</div>
    <h4>${b.title}</h4>
    <div class="stars">${stars(b.rating)}</div>
    <div class="price">${fmt(b.price)}</div>
    <button class="add-btn" data-i="${i}"><i class="fa-solid fa-cart-shopping"></i> Add to Cart</button>
  </article>`).join("");

// ===== Cart =====
let cart = 0;
const cartCounts = document.querySelectorAll("[data-cart-count]");
track.addEventListener("click", e => {
  const btn = e.target.closest(".add-btn");
  if (!btn) return;
  cart++;
  cartCounts.forEach(c => {
    c.textContent = cart;
    c.classList.add("bump", "has-items");
    setTimeout(() => c.classList.remove("bump"), 300);
  });
  if (navigator.vibrate) navigator.vibrate(15);
  btn.classList.add("added");
  btn.innerHTML = '<i class="fa-solid fa-check"></i> Added';
  setTimeout(() => {
    btn.classList.remove("added");
    btn.innerHTML = '<i class="fa-solid fa-cart-shopping"></i> Add to Cart';
  }, 1500);
  showToast(`"${books[btn.dataset.i].title}" added to cart`);
});

// ===== Toast =====
let toastTimer;
function showToast(msg) {
  const t = document.getElementById("toast");
  t.innerHTML = `<i class="fa-solid fa-circle-check" style="color:#c3932d;margin-right:8px"></i>${msg}`;
  t.classList.add("show");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove("show"), 2500);
}
window.showToast = showToast;

// ===== Book carousel =====
let pos = 0;
function step() {
  const card = track.querySelector(".book-card");
  return card.offsetWidth + 14;
}
function maxPos() {
  const visible = Math.floor((track.parentElement.offsetWidth - 50) / step());
  return Math.max(0, books.length - visible);
}
function moveCarousel(d) {
  if (mobileQ.matches) { track.style.transform = ""; return; }
  const m = maxPos();
  pos = pos + d;
  if (pos > m) pos = 0;
  if (pos < 0) pos = m;
  track.style.transform = `translateX(${-pos * step()}px)`;
}
document.getElementById("carNext").onclick = () => moveCarousel(1);
document.getElementById("carPrev").onclick = () => moveCarousel(-1);
window.addEventListener("resize", () => moveCarousel(0));

// swipe support
let startX = null;
track.addEventListener("touchstart", e => (startX = e.touches[0].clientX), { passive: true });
track.addEventListener("touchend", e => {
  if (startX === null) return;
  const dx = e.changedTouches[0].clientX - startX;
  if (Math.abs(dx) > 40) moveCarousel(dx < 0 ? 1 : -1);
  startX = null;
});

// ===== Hero slider =====
const slides = document.querySelectorAll(".slide");
const dots = document.getElementById("dots");
let current = 0, heroTimer;
slides.forEach((_, i) => {
  const b = document.createElement("button");
  b.setAttribute("aria-label", `Slide ${i + 1}`);
  b.onclick = () => goTo(i);
  dots.appendChild(b);
});
function goTo(i) {
  slides[current].classList.remove("active");
  dots.children[current].classList.remove("active");
  current = (i + slides.length) % slides.length;
  slides[current].classList.add("active");
  dots.children[current].classList.add("active");
  clearInterval(heroTimer);
  heroTimer = setInterval(() => goTo(current + 1), 6000);
}
document.getElementById("nextSlide").onclick = () => goTo(current + 1);
document.getElementById("prevSlide").onclick = () => goTo(current - 1);
goTo(0);

// ===== Header: sticky shadow, mobile menu, back to top =====
const header = document.getElementById("header");
const toTop = document.getElementById("toTop");
window.addEventListener("scroll", () => {
  header.classList.toggle("scrolled", scrollY > 40);
  toTop.classList.toggle("show", scrollY > 500);
});
toTop.onclick = () => scrollTo({ top: 0, behavior: "smooth" });

// ===== Mobile drawer menu =====
const nav = document.getElementById("nav");
function setMenu(open) {
  nav.classList.toggle("open", open);
  header.classList.toggle("menu-open", open);
  document.body.classList.toggle("lock", open && mobileQ.matches);
}
document.getElementById("burger").onclick = () => setMenu(!nav.classList.contains("open"));
document.getElementById("drawerClose").onclick = () => setMenu(false);
document.getElementById("overlay").onclick = () => setMenu(false);
document.getElementById("tabMenu").onclick = () => setMenu(true);
nav.querySelectorAll(".dropdown a, :scope > a.nav__link").forEach(a => a.addEventListener("click", () => setMenu(false)));
// tap to expand sub-menus on touch / small screens
nav.querySelectorAll(".nav__item > .nav__link").forEach(link => {
  link.addEventListener("click", e => {
    if (window.innerWidth > 992) return;
    e.preventDefault();
    link.parentElement.classList.toggle("expanded");
  });
});
document.addEventListener("keydown", e => { if (e.key === "Escape") { setMenu(false); setSearch(false); } });

// swipe left to close drawer
let dx0 = null;
nav.addEventListener("touchstart", e => (dx0 = e.touches[0].clientX), { passive: true });
nav.addEventListener("touchend", e => {
  if (dx0 !== null && e.changedTouches[0].clientX - dx0 < -60) setMenu(false);
  dx0 = null;
});

// ===== Mobile search bar =====
const searchInput = document.getElementById("searchInput");
function setSearch(open) {
  header.classList.toggle("search-open", open);
  if (open) setTimeout(() => searchInput.focus(), 150);
}
document.getElementById("searchToggle").onclick = () => setSearch(!header.classList.contains("search-open"));
document.getElementById("tabSearch").onclick = () => {
  scrollTo({ top: 0, behavior: "smooth" });
  setSearch(true);
};

// ===== Bottom tab bar: highlight active section =====
const tabs = document.querySelectorAll(".tabbar .tab[data-tab]");
function setTab(name) { tabs.forEach(t => t.classList.toggle("active", t.dataset.tab === name)); }
tabs.forEach(t => t.addEventListener("click", e => {
  if (t.dataset.tab === "home") { e.preventDefault(); scrollTo({ top: 0, behavior: "smooth" }); }
  if (t.dataset.tab === "cart") { e.preventDefault(); showToast(`You have ${cart} item${cart === 1 ? "" : "s"} in your cart`); }
  setTab(t.dataset.tab);
}));
const catSection = document.getElementById("categories");
window.addEventListener("scroll", () => {
  const r = catSection.getBoundingClientRect();
  setTab(r.top < innerHeight * 0.5 && r.bottom > 80 ? "categories" : scrollY < 300 ? "home" : "");
}, { passive: true });

// ===== Search: filter best sellers =====
document.getElementById("searchInput").addEventListener("input", e => {
  const q = e.target.value.toLowerCase().trim();
  track.querySelectorAll(".book-card").forEach((card, i) => {
    card.style.display = books[i].title.toLowerCase().includes(q) ? "" : "none";
  });
  pos = 0;
  track.style.transform = "translateX(0)";
});

// ===== Reveal on scroll =====
const io = new IntersectionObserver(entries => {
  entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add("visible"); io.unobserve(en.target); } });
}, { threshold: 0.15 });
document.querySelectorAll(".reveal").forEach(el => io.observe(el));

document.getElementById("year").textContent = new Date().getFullYear();


// ===== Animated counters =====
const counterIO = new IntersectionObserver(entries => {
  entries.forEach(en => {
    if (!en.isIntersecting) return;
    const el = en.target, to = +el.dataset.to, dur = 1800, t0 = performance.now();
    const tick = now => {
      const p = Math.min((now - t0) / dur, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(to * eased).toLocaleString("en-US");
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
    counterIO.unobserve(el);
  });
}, { threshold: 0.5 });
document.querySelectorAll(".count").forEach(el => counterIO.observe(el));

// ===== Testimonials slider =====
const tTrack = document.getElementById("testiTrack");
const tDots = document.getElementById("testiDots");
let tIndex = 0, tTimer;
function tPerView() { return innerWidth <= 600 ? 1 : innerWidth <= 992 ? 2 : 3; }
function tPages() { return tTrack.children.length - tPerView() + 1; }
function tBuildDots() {
  tDots.innerHTML = "";
  for (let i = 0; i < tPages(); i++) {
    const b = document.createElement("button");
    b.setAttribute("aria-label", `Review ${i + 1}`);
    b.onclick = () => tGo(i);
    tDots.appendChild(b);
  }
}
function tGo(i) {
  if (mobileQ.matches) { tTrack.style.transform = ""; clearInterval(tTimer); return; }
  tIndex = (i + tPages()) % tPages();
  const card = tTrack.children[0];
  tTrack.style.transform = `translateX(${-tIndex * (card.offsetWidth + 24)}px)`;
  [...tDots.children].forEach((d, k) => d.classList.toggle("active", k === tIndex));
  clearInterval(tTimer);
  tTimer = setInterval(() => tGo(tIndex + 1), 5000);
}
tBuildDots(); tGo(0);
window.addEventListener("resize", () => { tBuildDots(); tGo(Math.min(tIndex, tPages() - 1)); });

// ===== FAQ: keep one open at a time =====
document.querySelectorAll(".faq__list details").forEach(d => {
  d.addEventListener("toggle", () => {
    if (d.open) document.querySelectorAll(".faq__list details").forEach(o => { if (o !== d) o.open = false; });
  });
});
