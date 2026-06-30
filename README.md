# OZ Personal — WordPress theme

A calm, Spotlight-inspired personal site theme, ported 1:1 from the validated
static prototype. Light/dark/system colour modes with live accent presets,
self-hosted Inter, a compiled Tailwind build, CPT-driven content, and
accessibility/SEO baked in.

## CSS build (Tailwind)

Utility classes are compiled from the PHP templates into
`assets/css/tailwind.css`. The hand-written tokens, `@font-face`, and component
helpers live in `assets/css/theme.css` (loaded first).

```bash
npm install      # once
npm run build    # compile assets/css/tailwind.css (minified)
npm run watch    # rebuild on change while developing
```

`tailwind.config.js` scans `*.php`, `inc/`, `template-parts/`, and `assets/js/`,
so any class used in markup (including arbitrary values like
`grid-cols-[minmax(0,1fr)_16rem]`) is picked up. After adding new classes in PHP,
re-run `npm run build`.

## Content model

| Area | Where |
|---|---|
| Articles | standard **Posts** (category, excerpt = summary, reading-time meta) |
| Projects / Portfolio / Services / Testimonials | CPTs (with case-study singles) |
| FAQ | `Question` CPT (shown on the Services page) |
| Work / Skills / Clients / Timeline | CPTs (About page + homepage sidebar) |
| Profile, social, newsletter, contact, accent, mode, services layout, homepage section toggles | **Customizer** (sections prefixed “OZ:”) |

Portfolio uses the `Category` (`oz_pf_cat`) and `Tag` (`oz_pf_tag`) taxonomies.

## Front-end behaviour

`assets/js/app.js` ships colour-mode toggle (light/dark/system, no-flash),
accent presets + settings drawer, fullscreen mobile menu, floating dock,
toasts, portfolio lightbox, FAQ accordion, reading progress, auto table of
contents with scroll-spy, code copy, and photo-strip parallax.

## Pages / front page

Set a static front page (`Home`) and a posts page (`Articles`) under
Settings → Reading. Assign the `Primary` menu under Appearance → Menus.
