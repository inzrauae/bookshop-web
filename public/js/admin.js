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

  // ---------- Rich text editors (Quill). Falls back to the plain textarea if the CDN is unreachable ----------
  var richAreas = document.querySelectorAll("textarea[data-rich]");
  if (richAreas.length && window.Quill) {
    var toolbar = [
      ["bold", "italic", "underline", "blockquote", "strike"],
      [{ list: "bullet" }, { list: "ordered" }],
      [{ align: "" }, { align: "center" }, { align: "right" }],
      ["undo", "redo", "link", "fullscreen"],
      ["clean"]
    ];
    richAreas.forEach(function (ta) {
      var wrap = document.createElement("div");
      wrap.className = "rich";
      var box = document.createElement("div");
      box.innerHTML = ta.value;
      wrap.appendChild(box);
      ta.parentNode.insertBefore(wrap, ta);
      ta.hidden = true;

      var tb = toolbar.slice();
      if (ta.getAttribute("data-rich") === "full") tb.unshift([{ header: [2, 3, false] }]);
      var quill = new window.Quill(box, {
        theme: "snow",
        placeholder: ta.getAttribute("placeholder") || "Start writing…",
        modules: {
          history: { delay: 800, maxStack: 200, userOnly: true },
          toolbar: {
            container: tb,
            handlers: {
              undo: function () { quill.history.undo(); },
              redo: function () { quill.history.redo(); },
              fullscreen: function () {
                wrap.classList.toggle("is-full");
                document.body.classList.toggle("rich-full", wrap.classList.contains("is-full"));
                quill.focus();
              }
            }
          }
        }
      });
      var icons = { undo: "fa-rotate-left", redo: "fa-rotate-right", fullscreen: "fa-expand" };
      Object.keys(icons).forEach(function (k) {
        var b = wrap.querySelector(".ql-" + k);
        if (b) { b.innerHTML = '<i class="fa-solid ' + icons[k] + '"></i>'; b.setAttribute("aria-label", k); b.title = k.charAt(0).toUpperCase() + k.slice(1); }
      });
      wrap.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && wrap.classList.contains("is-full")) { wrap.classList.remove("is-full"); document.body.classList.remove("rich-full"); }
      });

      var sync = function () {
        var empty = quill.getText().trim() === "";
        ta.value = empty ? "" : quill.root.innerHTML;
      };
      quill.on("text-change", sync);
      if (ta.form) ta.form.addEventListener("submit", sync);
      // Clicking the label focuses the editor
      var label = ta.id && document.querySelector('label[for="' + ta.id + '"]');
      if (label) label.addEventListener("click", function (e) { e.preventDefault(); quill.focus(); });
    });
  }

  // ---------- Tags input: chips + suggestions, stored as a comma-separated value ----------
  document.querySelectorAll("input[data-tags]").forEach(function (input) {
    var tags = [];
    var box = document.createElement("div");
    box.className = "tags-input";
    var entry = document.createElement("input");
    entry.type = "text";
    entry.placeholder = input.placeholder;
    entry.setAttribute("list", input.getAttribute("list") || "");
    entry.setAttribute("aria-label", "Add a tag");
    entry.autocomplete = "off";
    input.removeAttribute("list");
    input.type = "hidden";
    input.parentNode.insertBefore(box, input);
    if (input.id) { entry.id = input.id; input.removeAttribute("id"); }

    var render = function () {
      box.querySelectorAll(".tag-chip").forEach(function (c) { c.remove(); });
      tags.forEach(function (t, i) {
        var chip = document.createElement("span");
        chip.className = "tag-chip";
        chip.textContent = t;
        var x = document.createElement("button");
        x.type = "button";
        x.setAttribute("aria-label", "Remove " + t);
        x.innerHTML = "&times;";
        x.addEventListener("click", function () { tags.splice(i, 1); render(); entry.focus(); });
        chip.appendChild(x);
        box.insertBefore(chip, entry);
      });
      input.value = tags.join(", ");
      entry.placeholder = tags.length ? "" : input.placeholder;
    };
    var add = function (raw) {
      String(raw).split(",").forEach(function (part) {
        var t = part.replace(/\s+/g, " ").trim().slice(0, 50);
        if (!t || tags.length >= 15) return;
        var exists = tags.some(function (x) { return x.toLowerCase() === t.toLowerCase(); });
        if (!exists) tags.push(t);
      });
      render();
    };

    box.appendChild(entry);
    add(input.value);
    box.addEventListener("click", function (e) { if (e.target === box) entry.focus(); });
    entry.addEventListener("keydown", function (e) {
      if (e.key === "Enter" || e.key === ",") {
        e.preventDefault();
        add(entry.value); entry.value = "";
      } else if (e.key === "Backspace" && entry.value === "" && tags.length) {
        tags.pop(); render();
      }
    });
    // Picking a suggestion from the datalist fires "input" with the full value
    entry.addEventListener("input", function (e) {
      if (entry.value.indexOf(",") !== -1 || (e.inputType === undefined || e.inputType === "insertReplacementText")) {
        if (entry.value.trim()) { add(entry.value); entry.value = ""; }
      }
    });
    entry.addEventListener("blur", function () { if (entry.value.trim()) { add(entry.value); entry.value = ""; } });
    if (input.form) input.form.addEventListener("submit", function () { if (entry.value.trim()) add(entry.value); });
  });

  // ---------- Sale schedule toggle ----------
  var schedBtn = document.querySelector("[data-schedule-toggle]");
  var sched = document.getElementById("saleSchedule");
  if (schedBtn && sched) {
    schedBtn.addEventListener("click", function () {
      var open = sched.hidden;
      sched.hidden = !open;
      schedBtn.textContent = open ? "Cancel schedule" : "Schedule";
      schedBtn.setAttribute("aria-expanded", open ? "true" : "false");
      if (!open) sched.querySelectorAll("input").forEach(function (i) { i.value = ""; });
      else { var first = sched.querySelector("input"); if (first) first.focus(); }
    });
  }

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
