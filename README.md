# lianalanga.lv — WordPress theme

A WordPress theme for Liāna Langa's site, with Elementor widgets. The static HTML version of the site is on the **`html`** branch.

## Installing

1. Download `liana-langa.zip` from the latest release, or build it with `zip -r liana-langa.zip . -x '.git/*'` from a folder named `liana-langa`.
2. WordPress → Appearance → Themes → Add New → Upload Theme → Activate.
3. Appearance → **Liāna Langa** → "Izveidot sākumlapu". This creates the front page with all 8 sections and sets it as the home page.
4. Edit the page with Elementor. The widgets are in the **Liāna Langa** category.
5. Appearance → Customize → "Liāna Langa: portrets un kontakti": portrait photo, email and social links.

The theme also works without Elementor: the front page shows every section with its default content. If the front page was created before Elementor was switched on, the theme adds the sections to it automatically as soon as Elementor is active (only when the page is empty). Appearance → Liāna Langa shows the status and has an "Edit the front page with Elementor" button.

## Header

- **Name (top left):** the Site Title from Settings → General, or a custom logo if one is set. The particle name in the hero also defaults to the Site Title (first word on line one, the rest on line two) and can be changed in the hero widget.
- **Links:** Appearance → Menus, location "Galvenā izvēlne". The theme creates this menu with the section links when it is activated, and the setup page has a button for it too. A link to a section is a custom link like `/#gramatas`.
- **Buttons:** give a menu item the CSS class `poga` (solid) or `poga-line` (outlined). In Appearance → Menus, open "Screen Options" and tick "CSS Classes" to see the field.
- **Footer links:** Appearance → Menus, location "Kājenes izvēlne (apakšā)". The theme creates it with Lietošanas noteikumi, Privātuma politika and Cookies, linking to the existing pages if they are there.
- **Red button on the right:** Appearance → Customize → Liāna Langa → header button text and link. Leaving the text empty hides the button.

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

## Ielādes ekrāns un teksta animācija

Izskats → Pielāgot → **Liāna Langa: ielāde un animācija**:

- **Ielādes ekrāns:** vārds no punktiem (noklusējums; punkti pēc tam aizlido uz lielo vārdu sākumlapā), savs attēls vai bez ielādes ekrāna.
- **Punktu teksts:** tukšs = vietnes nosaukums.
- **Teksta burtu ieripošana:** viss teksts sākumā neredzams; katrā sadaļā vispirms ieripo virsraksti, pēc tam pārējais teksts. Atsevišķam elementam to var izslēgt ar atribūtu `data-no-roll`.

Lietotājiem ar ieslēgtu “samazināt kustību” un Elementor redaktorā animācijas nav.

## Interaktīvās sadaļas (1.3.0)

- **Vārds dienai** (galvenē): Elementor “LL · Galvene” → Vārds dienai. Katrā rindā `vārds — nozīme`; katru dienu rāda nākamo.
- **Spēle**: režīms “Ar laiku: 30 sekundes”, sērija, rezultāta attēls.
- **Grāmatas**: uzklikšķinot atveras logs ar aprakstu, fragmentu (ja ievadīts) un saiti.
- **Laika līnija** (`LL · Laika līnija (Rīgas dome)`): saraksts vai ieraksti no kategorijas, piem. “Dome”.
- **Dzejolis ar audio** (`LL · Dzejolis ar audio`): augšupielādē ierakstu un ievadi tekstu; vārdi iedegas, kamēr skan. Bez abiem sadaļa lapā nerādās.
- Karoga josla kreisajā malā (platos ekrānos), tintes pēdas uz virsrakstiem, fona burti uzraksta ierakstīto vārdu, garumzīmes iedegas uz citātiem.
- Rakstu lapā kartītes bez attēla rāda vairāk teksta rindu, lai būtu tikpat augstas kā kartītes ar attēlu.

## Angļu valoda (1.4.0)

- Galvenē ir pārslēgs **LV | EN**. Angliski lapa atveras ar `?lang=en` (piem. `https://lianalanga.lv/?lang=en`): sākumlapas sadaļas, izvēlne, pogas, spēle, kājene, 404 un meklēšana ir angliski, un saites uz rakstiem un lapām saglabā angļu valodu.
- Raksti un lapas paliek tajā valodā, kurā uzrakstīti. Ja vajag arī rakstus angliski, uzstādi spraudni **Polylang**: tēma tad izmanto tā valodas un pārslēgu.
- Elementor tekstus tulko, ja tie sakrīt ar tēmas noklusējuma tekstiem; paša rakstītie teksti paliek kā ierakstīti.
- Tulkojumi: `inc/i18n.php`.

## Sociālie tīkli

Izskats → Pielāgot → Liāna Langa: Instagram, Threads, X, YouTube saites (pogas sadaļā “Kontakti”).
