# lianalanga.lv

Static front page for Liāna Langa, a poet, publicist and Riga City Council deputy. It is plain HTML, CSS and JS with no build step, so it can be hosted on GitHub Pages, Cloudflare Pages, Hostinger or any static host.

```
index.html            front page (Latvian)
assets/css/style.css  design
assets/js/main.js     settings + behaviour
assets/img/           favicon; add portrets.jpg here
```

## To fill in

1. **Portrait**: add `assets/img/portrets.jpg` (portrait 4:5, about 1440×1800). Until the file exists, an "LL" monogram is shown in its place.
2. **Settings** at the top of `assets/js/main.js`:
   - `email`: the contact address
   - `youtubeChannel`: the channel link
   - `videos`: a list of `{ id, title }` entries (YouTube IDs), at most 6 shown
   - `social`: Facebook / X / Instagram / YouTube links (empty ones are hidden)
3. **Text**: have Liāna check the bio, the "Sabiedriskā darbība" section and the facts in the book descriptions.

## Sources for the facts

Latvijas Rakstnieku savienība (rakstnieciba.lv), Neputns, LSM / Latvijas Radio "Kultūras rondo", Diena (2018 interview), LV portāls, puaro.lv.

## Design

Palette: the Latvian flag's carmine (#9E3039) and white, with a darker carmine (#5E1A20) for depth. The strip under the hero follows the flag's 2:1:2 proportions. Type: Cormorant Garamond for headings and Manrope for body text, both with full Latvian diacritics. The book covers are drawn in CSS, so you don't need cover images.
