/* Deen The Bookman — admin panel scripts */
(function () {
  "use strict";

  // Mobile sidebar
  var btn = document.getElementById("menuBtn");
  var overlay = document.getElementById("sideOverlay");
  if (btn) btn.addEventListener("click", function () { document.body.classList.toggle("side-open"); });
  if (overlay) overlay.addEventListener("click", function () { document.body.classList.remove("side-open"); });

  // Confirm before destructive actions
  document.addEventListener("submit", function (e) {
    var form = e.target;
    if (form.hasAttribute && form.hasAttribute("data-confirm") && !window.confirm(form.getAttribute("data-confirm"))) {
      e.preventDefault();
    }
  });

  // Prevent double submits
  document.addEventListener("submit", function (e) {
    if (e.defaultPrevented) return;
    var b = e.target.querySelector('button[type="submit"]');
    if (b) setTimeout(function () { b.disabled = true; }, 0);
  });

  // Image preview
  document.querySelectorAll("[data-preview-input]").forEach(function (input) {
    input.addEventListener("change", function () {
      var box = input.parentElement.querySelector("[data-preview]");
      var file = input.files && input.files[0];
      if (!box || !file) return;
      if (file.size > 4 * 1024 * 1024) {
        alert("This image is larger than 4 MB. Please choose a smaller photo.");
        input.value = "";
        return;
      }
      var reader = new FileReader();
      reader.onload = function (ev) {
        box.innerHTML = "";
        var img = document.createElement("img");
        img.src = ev.target.result;
        img.alt = "";
        box.appendChild(img);
      };
      reader.readAsDataURL(file);
    });
  });

  // Category icon live preview
  var iconInput = document.querySelector("[data-icon-input]");
  var iconPreview = document.querySelector("[data-icon-preview]");
  if (iconInput && iconPreview) {
    iconInput.addEventListener("input", function () { iconPreview.className = iconInput.value; });
  }
})();

// Re-enable buttons when the page is restored from the back/forward cache
window.addEventListener("pageshow", function (e) {
  if (e.persisted) document.querySelectorAll('button[type="submit"][disabled]').forEach(function (b) { b.disabled = false; });
});
