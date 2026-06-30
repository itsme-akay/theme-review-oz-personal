/* =============================================================================
 * app.js — Interactive behaviour (WordPress)
 * -----------------------------------------------------------------------------
 * Boots on DOMContentLoaded. Appearance (accent + default colour mode) is owned
 * by the Customizer; the only on-page control kept is the header light/dark
 * toggle (a visitor preference stored in localStorage).
 *
 *   - Colour mode: light / dark / system (default from Customizer; header
 *     toggle lets a visitor override, persisted to localStorage)
 *   - Fullscreen, animated mobile menu with body scroll lock + focus trap
 *   - Floating scroll-to-top button
 *   - Toast notifications on form submit
 *   - Portfolio lightbox
 *   - FAQ accordion
 *   - Article: reading-progress, auto-TOC scroll-spy, code copy
 *   - Photo strip parallax
 * ========================================================================== */
(function () {
  "use strict";

  var MODE_KEY = "site:color-mode"; // "light" | "dark" | absent (= system)

  function getMode() {
    return localStorage.getItem(MODE_KEY) || "system";
  }
  function systemPrefersDark() {
    return window.matchMedia("(prefers-color-scheme: dark)").matches;
  }
  function applyMode(mode) {
    var dark = mode === "dark" || (mode === "system" && systemPrefersDark());
    document.documentElement.classList.toggle("dark", dark);
  }
  function setMode(mode) {
    if (mode === "system") localStorage.removeItem(MODE_KEY);
    else localStorage.setItem(MODE_KEY, mode);
    applyMode(mode);
  }
  window
    .matchMedia("(prefers-color-scheme: dark)")
    .addEventListener("change", function () {
      if (getMode() === "system") applyMode("system");
    });

  /* ---- Fullscreen mobile menu ------------------------------------------- */

  function wireMobileMenu() {
    var menu = document.getElementById("mobile-menu");
    var panel = document.getElementById("mobile-menu-panel");
    var openBtn = document.getElementById("mobile-menu-btn");
    if (!menu || !openBtn) return;
    var closeBtn = document.getElementById("mobile-menu-close");

    function isOpen() { return !menu.classList.contains("invisible"); }
    function focusables() {
      return Array.prototype.slice.call(menu.querySelectorAll("a[href], button:not([disabled])"));
    }

    function open() {
      menu.classList.remove("invisible", "opacity-0");
      menu.classList.add("opacity-100");
      if (panel) panel.classList.remove("-translate-y-3");
      menu.setAttribute("aria-hidden", "false");
      document.body.classList.add("overflow-hidden");
      if (closeBtn) closeBtn.focus();
    }
    function close() {
      menu.classList.add("opacity-0");
      menu.classList.remove("opacity-100");
      if (panel) panel.classList.add("-translate-y-3");
      menu.setAttribute("aria-hidden", "true");
      document.body.classList.remove("overflow-hidden");
      window.setTimeout(function () {
        if (menu.getAttribute("aria-hidden") === "true") menu.classList.add("invisible");
      }, 300);
      openBtn.focus();
    }

    openBtn.addEventListener("click", open);
    if (closeBtn) closeBtn.addEventListener("click", close);
    menu.querySelectorAll("a").forEach(function (a) { a.addEventListener("click", close); });
    document.addEventListener("keydown", function (e) {
      if (!isOpen()) return;
      if (e.key === "Escape") { close(); return; }
      if (e.key === "Tab") {
        var f = focusables();
        if (!f.length) return;
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
  }

  /* ---- Search overlay ---------------------------------------------------- */

  function wireSearch() {
    var toggle = document.getElementById('oz-search-toggle');
    var panel = document.getElementById('oz-search-panel');
    if (!toggle || !panel) { return; }
    var input = panel.querySelector('input[type="search"]');

    function isOpen() { return !panel.classList.contains('invisible'); }
    function open() {
      panel.classList.remove('invisible', 'opacity-0');
      panel.classList.add('opacity-100');
      panel.setAttribute('aria-hidden', 'false');
      toggle.setAttribute('aria-expanded', 'true');
      document.body.classList.add('overflow-hidden');
      if (input) { input.focus(); input.select(); }
    }
    function close() {
      panel.classList.add('opacity-0');
      panel.classList.remove('opacity-100');
      panel.setAttribute('aria-hidden', 'true');
      toggle.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('overflow-hidden');
      window.setTimeout(function () {
        if (panel.getAttribute('aria-hidden') === 'true') { panel.classList.add('invisible'); }
      }, 200);
      toggle.focus();
    }

    toggle.addEventListener('click', function () { isOpen() ? close() : open(); });
    panel.querySelectorAll('[data-oz-search-close]').forEach(function (b) { b.addEventListener('click', close); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && isOpen()) { close(); }
    });
  }

  /* ---- Floating scroll-to-top ------------------------------------------- */

  function buildScrollTop() {
    var dock = document.createElement("div");
    dock.className = "fixed bottom-6 right-6 z-40 flex flex-col items-center gap-3";

    var top = document.createElement("button");
    top.type = "button";
    top.setAttribute("aria-label", "Back to top");
    top.className =
      "flex h-11 w-11 items-center justify-center rounded-full bg-white text-zinc-700 shadow-lg " +
      "ring-1 ring-zinc-900/5 transition-all duration-300 hover:text-accent dark:bg-zinc-800 dark:text-zinc-200 dark:ring-white/10 " +
      "opacity-0 translate-y-3 pointer-events-none";
    top.innerHTML =
      '<svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 14 6-6 6 6"/></svg>';
    top.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

    dock.appendChild(top);
    document.body.appendChild(dock);

    function update() {
      var show = window.scrollY > 400;
      top.classList.toggle("opacity-0", !show);
      top.classList.toggle("translate-y-3", !show);
      top.classList.toggle("pointer-events-none", !show);
    }
    window.addEventListener("scroll", update, { passive: true });
    update();
  }

  /* ---- Toast notifications ----------------------------------------------- */

  var toastHost;
  function showToast(message) {
    if (!toastHost) {
      toastHost = document.createElement("div");
      toastHost.className = "fixed bottom-6 left-1/2 z-50 flex -translate-x-1/2 flex-col items-center gap-2";
      document.body.appendChild(toastHost);
    }
    var t = document.createElement("div");
    t.className =
      "pointer-events-none rounded-full bg-zinc-900 px-5 py-2.5 text-sm font-medium text-white shadow-lg " +
      "opacity-0 translate-y-2 transition-all duration-300 dark:bg-white dark:text-zinc-900";
    t.textContent = message;
    toastHost.appendChild(t);
    requestAnimationFrame(function () { t.classList.remove("opacity-0", "translate-y-2"); });
    window.setTimeout(function () {
      t.classList.add("opacity-0", "translate-y-2");
      window.setTimeout(function () { t.remove(); }, 300);
    }, 2800);
  }
  function wireForms() {
    document.querySelectorAll("form[data-toast]").forEach(function (form) {
      form.addEventListener("submit", function (e) {
        e.preventDefault();
        if (!form.checkValidity()) { form.reportValidity(); return; }
        showToast(form.getAttribute("data-toast") || "Thanks!");
        form.reset();
      });
    });
  }

  /* ---- Portfolio lightbox ------------------------------------------------ */

  function wireLightbox() {
    var triggers = document.querySelectorAll("[data-lightbox]");
    if (!triggers.length) return;

    var overlay = document.createElement("div");
    overlay.className = "invisible fixed inset-0 z-50 flex items-center justify-center p-6 opacity-0 transition-opacity duration-300";
    overlay.innerHTML =
      '<div class="absolute inset-0 bg-zinc-900/80 backdrop-blur-sm" data-lb-backdrop></div>' +
      '<figure class="relative z-10 w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-zinc-900">' +
        '<div data-lb-media class="ph aspect-[16/10] w-full text-lg"></div>' +
        '<figcaption class="flex items-center justify-between gap-4 p-5">' +
          '<div><h3 data-lb-title class="text-base font-semibold text-zinc-800 dark:text-zinc-100"></h3>' +
          '<p data-lb-category class="text-sm text-zinc-500 dark:text-zinc-400"></p></div>' +
          '<button type="button" data-lb-close aria-label="Close" class="rounded-full p-2 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-800 dark:hover:bg-zinc-800 dark:hover:text-zinc-100">' +
            '<svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="m6 6 12 12M18 6 6 18"/></svg>' +
          "</button>" +
        "</figcaption>" +
      "</figure>";
    document.body.appendChild(overlay);

    var media = overlay.querySelector("[data-lb-media]");
    var titleEl = overlay.querySelector("[data-lb-title]");
    var catEl = overlay.querySelector("[data-lb-category]");

    function open(data) {
      titleEl.textContent = data.title || "";
      catEl.textContent = data.category || "";
      if (data.img) {
        media.classList.remove("ph");
        media.innerHTML = '<img src="' + data.img + '" alt="' + (data.title || "") + '" class="h-full w-full object-cover" />';
      } else {
        media.classList.add("ph");
        media.textContent = data.title || "";
      }
      overlay.classList.remove("invisible", "opacity-0");
      overlay.classList.add("opacity-100");
      document.body.classList.add("overflow-hidden");
    }
    function close() {
      overlay.classList.add("opacity-0");
      overlay.classList.remove("opacity-100");
      document.body.classList.remove("overflow-hidden");
      window.setTimeout(function () { overlay.classList.add("invisible"); }, 300);
    }

    triggers.forEach(function (el) {
      el.addEventListener("click", function (e) {
        e.preventDefault();
        open({
          title: el.getAttribute("data-title"),
          category: el.getAttribute("data-category"),
          img: el.getAttribute("data-img"),
        });
      });
    });
    overlay.addEventListener("click", function (e) {
      if (e.target.closest("[data-lb-close]") || e.target.hasAttribute("data-lb-backdrop")) close();
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && !overlay.classList.contains("invisible")) close();
    });
  }

  /* ---- FAQ accordion (single-open) --------------------------------------- */

  function wireFaq() {
    var items = document.querySelectorAll("details[data-faq]");
    items.forEach(function (d) {
      d.addEventListener("toggle", function () {
        if (d.open) items.forEach(function (o) { if (o !== d) o.open = false; });
      });
    });
  }

  /* ---- Reading progress bar ---------------------------------------------- */

  function wireReadingProgress() {
    var bar = document.getElementById("reading-progress");
    if (!bar) return;
    function update() {
      var h = document.documentElement;
      var scrollable = h.scrollHeight - h.clientHeight;
      var pct = scrollable > 0 ? (h.scrollTop / scrollable) * 100 : 0;
      bar.style.width = pct + "%";
    }
    window.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    update();
  }

  /* ---- Table of contents (auto + scrollspy) ------------------------------ */

  function wireToc() {
    var mount = document.getElementById("toc");
    var article = document.querySelector("[data-article]");
    if (!mount || !article) return;
    var heads = article.querySelectorAll("h2[id]");
    if (!heads.length) { var nav = mount.closest("nav"); if (nav) nav.style.display = "none"; return; }

    var html = "";
    heads.forEach(function (h) {
      html +=
        '<li><a href="#' + h.id + '" data-toc-link="' + h.id +
        '" class="block border-l-2 border-zinc-100 py-1 pl-3 text-sm text-zinc-500 transition hover:border-accent hover:text-accent dark:border-zinc-700/60 dark:text-zinc-400">' +
        h.textContent + "</a></li>";
    });
    mount.innerHTML = html;

    var links = mount.querySelectorAll("[data-toc-link]");
    function setActive(id) {
      links.forEach(function (l) {
        var on = l.getAttribute("data-toc-link") === id;
        l.classList.toggle("border-accent", on);
        l.classList.toggle("text-accent", on);
        l.classList.toggle("font-medium", on);
      });
    }
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) setActive(e.target.id);
        });
      },
      { rootMargin: "-96px 0px -66% 0px", threshold: 0 }
    );
    heads.forEach(function (h) { observer.observe(h); });
  }

  /* ---- Copy-to-clipboard for code blocks --------------------------------- */

  function wireCodeCopy() {
    document.querySelectorAll("[data-copy]").forEach(function (btn) {
      var label = btn.querySelector("[data-copy-label]");
      btn.addEventListener("click", function () {
        var target = document.querySelector(btn.getAttribute("data-copy"));
        if (!target) return;
        var text = target.innerText;
        var done = function () {
          btn.classList.add("text-accent");
          if (label) {
            var prev = label.textContent;
            label.textContent = "Copied";
            window.setTimeout(function () {
              label.textContent = prev;
              btn.classList.remove("text-accent");
            }, 1500);
          }
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(done, function () {});
        }
      });
    });
  }

  /* ---- Copy button auto-injected into code blocks ------------------------ */

  function wireCodeBlocks() {
    document.querySelectorAll('.prose-body pre').forEach(function (pre) {
      if (pre.querySelector('[data-oz-copy]')) { return; }
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.setAttribute('data-oz-copy', '');
      btn.setAttribute('aria-label', 'Copy code to clipboard');
      btn.className =
        'absolute right-2 top-2 inline-flex items-center gap-1.5 rounded-md bg-white/10 px-2 py-1 text-xs font-medium text-zinc-300 transition hover:bg-white/20';
      btn.innerHTML =
        '<svg aria-hidden="true" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg><span data-oz-copy-label>Copy</span>';
      pre.appendChild(btn);

      btn.addEventListener('click', function () {
        var code = pre.querySelector('code') || pre;
        var text = code.innerText;
        var label = btn.querySelector('[data-oz-copy-label]');
        var done = function () {
          btn.classList.add('text-accent');
          var prev = label.textContent;
          label.textContent = 'Copied';
          window.setTimeout(function () {
            label.textContent = prev;
            btn.classList.remove('text-accent');
          }, 1500);
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).then(done, function () {});
        }
      });
    });
  }

  /* ---- Subtle mouse parallax for the photo strip ------------------------- */

  function wirePhotoParallax() {
    var container = document.querySelector("[data-parallax]");
    if (!container) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    if (window.matchMedia("(hover: none)").matches) return;

    var items = Array.prototype.slice.call(container.children);
    var mid = (items.length - 1) / 2;
    items.forEach(function (el) {
      el.style.transition = "transform 0.5s cubic-bezier(0.22, 1, 0.36, 1)";
      el.style.willChange = "transform";
    });

    var maxX = 16, maxY = 10, nx = 0, ny = 0, raf = null;
    function apply() {
      raf = null;
      items.forEach(function (el, i) {
        var depth = 1 - (Math.abs(i - mid) / (mid + 1)) * 0.55;
        el.style.transform =
          "translate(" + (nx * maxX * depth).toFixed(2) + "px," + (ny * maxY * depth).toFixed(2) + "px)";
      });
    }
    window.addEventListener(
      "mousemove",
      function (e) {
        var cx = window.innerWidth / 2, cy = window.innerHeight / 2;
        nx = (e.clientX - cx) / cx;
        ny = (e.clientY - cy) / cy;
        if (!raf) raf = requestAnimationFrame(apply);
      },
      { passive: true }
    );
  }

  /* ---- Boot -------------------------------------------------------------- */

  function boot() {
    var themeToggle = document.getElementById("theme-toggle");
    if (themeToggle)
      themeToggle.addEventListener("click", function () {
        setMode(document.documentElement.classList.contains("dark") ? "light" : "dark");
      });
    wireMobileMenu();
    wireSearch();
    buildScrollTop();
    wireForms();
    wireLightbox();
    wireFaq();
    wireReadingProgress();
    wireToc();
    wireCodeCopy();
    wireCodeBlocks();
    wirePhotoParallax();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", boot);
  } else {
    boot();
  }
})();
