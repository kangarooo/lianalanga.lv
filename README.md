# lianalanga.lv — WordPress theme

A WordPress theme for Liāna Langa's site, with Elementor widgets. The static HTML version of the site is on the **`html`** branch.

## Installing

1. Download `liana-langa.zip` from the latest release, or build it with `zip -r liana-langa.zip . -x '.git/*'` from a folder named `liana-langa`.
2. WordPress → Appearance → Themes → Add New → Upload Theme → Activate.
3. Appearance → **Liāna Langa** → "Izveidot sākumlapu". This creates the front page with all 8 sections and sets it as the home page.
4. Edit the page with Elementor. The widgets are in the **Liāna Langa** category.
5. Appearance → Customize → "Liāna Langa: portrets un kontakti": portrait photo, email and social links.

The theme also works without Elementor: the front page shows every section with its default content.

## Structure

```
style.css, functions.php            theme header, setup, asset loading
header.php, footer.php              header (menu, light/dark toggle), footer; Elementor Theme Builder locations
front-page.php, page.php, single.php, index.php, 404.php, searchform.php, comments.php
inc/defaults.php                    all default content (texts, books, quiz, videos)
inc/sections.php                    section renderers (shared by the widgets and the non-Elementor front page)
inc/elementor.php                   8 Elementor widgets
inc/customizer.php                  contacts and portrait
inc/setup.php                       Appearance → Liāna Langa: one-click front page
elementor/sakumlapa.json            the same front page as an importable Elementor template
assets/css/theme.css, wp.css        design; WordPress and Elementor additions
assets/js/theme.js                  effects; also re-initialises in the Elementor editor
```

## Portrait

The photo is chosen in this order: the Elementor hero widget, then the Customizer, then the theme's own `assets/img/liana_langa.jpg`. Without any of them, the Latvian flag is shown. With a photo, the flag stays visible as a frame around it. The "Karoga rāmja platums" slider in the header widget sets the frame width (8 px by default).
