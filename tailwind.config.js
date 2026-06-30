/** @type {import('tailwindcss').Config} */
// Ported from the prototype's tw-setup.js. Semantic utilities map to the CSS
// custom properties in assets/css/theme.css so changing a token (or the
// Customizer accent) restyles the whole site. Greys reuse Tailwind's `zinc`.
module.exports = {
  darkMode: "class",
  // Scan all PHP templates + JS so the JIT keeps every class used in markup,
  // including arbitrary values (z-[60], grid-cols-[minmax(0,1fr)_16rem], …).
  content: [
    "./*.php",
    "./inc/**/*.php",
    "./template-parts/**/*.php",
    "./assets/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        accent: "rgb(var(--c-accent) / <alpha-value>)",
        "accent-strong": "rgb(var(--c-accent-strong) / <alpha-value>)",
      },
      fontFamily: {
        sans: "var(--font-sans)",
        display: "var(--font-display)",
      },
      borderRadius: {
        token: "var(--radius-md)",
        "token-lg": "var(--radius-lg)",
      },
      maxWidth: {
        container: "var(--container-max)",
        content: "var(--content-max)",
      },
    },
  },
  plugins: [],
};
