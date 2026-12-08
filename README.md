# lianalanga.lv

Static front page for Liāna Langa, a poet, publicist and Riga City Council deputy. It is plain HTML, CSS and JS with no build step, so it can be hosted on GitHub Pages, Cloudflare Pages, Hostinger or any static host.

```
index.html            front page (Latvian)
assets/css/style.css  design
assets/js/main.js     video list + behaviour
assets/img/           favicon; add portrets.jpg here
```

## To fill in

1. **Portrait**: copy her photo into `assets/img/liana_langa.jpg` (4:5). The current WordPress site has it at `/wp-content/uploads/2026/02/liana.avif`. Until it exists, a Latvian-flag "LL" monogram shows in its place.
2. **Videos**: the `VIDEOS` list at the top of `assets/js/main.js` (YouTube ID + title). It currently holds six videos from her channel @Liana_Langa.
3. **Links into the old WordPress site**: the essay cards, "Lasīt visus rakstus" and the footer legal pages link to `lianalanga.lv/...` pages on the current WordPress site. If this static page replaces WordPress at the root domain, either keep WordPress running for those pages or move the articles too.

Contact details (pasts@lianalanga.lv, Facebook, X, YouTube) are taken from her current site.

## Sources for the facts

Her current site lianalanga.lv (contacts, essays, videos, party membership), Latvijas Rakstnieku savienība (rakstnieciba.lv), Neputns, LSM / Latvijas Radio "Kultūras rondo", Diena (2018 interview), LV portāls, puaro.lv.

## Design

Palette: the Latvian flag's carmine (#9E3039) and white, with a darker carmine (#5E1A20) for depth. The strip under the hero follows the flag's 2:1:2 proportions. Type: Cormorant Garamond for headings and Manrope for body text, both with full Latvian diacritics. The book covers are drawn in CSS, so you don't need cover images.

Built to the design-taste rules: one section per screen, no scroll fade-ins, no captions, real content only, quiet hover motion, a hero entrance once on load.

## Interactive layer (v3)

- **Letter field:** Latvian letters with diacritics drift in the background and react to the cursor (`#bg` canvas).
- **Particle name:** the hero draws "Liāna Langa" in particles that scatter around the cursor. Visitors can type their own Latvian word, re-form it, and download it as a 1080×1080 PNG to share. A link with `?vards=dzintars` opens with that word already formed.
- **Spēle "Runā latviski!":** a 10-question word quiz (anglicisms and loanwords to Latvian) with a share button. Questions live in `QUIZ` in `assets/js/main.js`; have Liāna check the answers.
- **Cursor:** glow and ring, magnetic buttons, tilting book covers with a shine, spotlight cards, decoding headings, count-up facts, flag-coloured scroll progress.
- **Reduced motion / touch:** everything rests and the cursor effects are off.

## Light / dark mode

The button in the header switches between the dark and light themes. The first visit follows the system setting, and the visitor's choice is saved in `localStorage`. The colours are CSS variables under `:root[data-theme="light"]` in `style.css`, and both background canvases follow the active theme.
