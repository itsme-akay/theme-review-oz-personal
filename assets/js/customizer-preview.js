/* =============================================================================
 * customizer-preview.js — live preview for OZ: Appearance settings.
 * Updates the preview instantly (overriding any visitor localStorage so the
 * admin always sees the chosen default). Accent map comes from OZ_PREVIEW.
 * ========================================================================== */
(function () {
  "use strict";
  if (!window.wp || !wp.customize) return;
  var root = document.documentElement;
  var presets = (window.OZ_PREVIEW && OZ_PREVIEW.presets) || {};

  // Default accent.
  wp.customize("oz_accent_preset", function (setting) {
    setting.bind(function (key) {
      var p = presets[key];
      if (!p) return;
      root.style.setProperty("--c-accent", p.accent);
      root.style.setProperty("--c-accent-strong", p.accentStrong);
    });
  });

  // Default colour mode.
  wp.customize("oz_default_mode", function (setting) {
    setting.bind(function (mode) {
      var dark = mode === "dark" ||
        (mode === "system" && window.matchMedia("(prefers-color-scheme: dark)").matches);
      root.classList.toggle("dark", dark);
    });
  });
})();
