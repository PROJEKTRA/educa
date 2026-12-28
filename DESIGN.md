---
name: Educa
description: Moodle theme by PROJEKTRA. Aqua marks, navy carries, blue acts.
colors:
  aqua-splash: "#85ced1"
  signal-blue: "#005eff"
  deep-aqua: "#0a5866"
  navy: "#06122b"
  ink: "#050b1f"
  ink-panel: "#11204a"
  brand-deep: "#002776"
  aqua-soft: "#d8eff0"
  aqua-mist: "#eef8f9"
  slate-text: "#414c61"
  line: "#dde4ed"
  surface: "#ffffff"
  price-green: "#0a6b60"
  text-on-dark: "#c9d5e8"
  night-page: "#0a1229"
  night-surface: "#0f1a38"
  night-heading: "#f3f7fd"
  night-text: "#c6d0e0"
  night-brand-text: "#85b2ff"
  night-aqua-ink: "#aadddf"
typography:
  display:
    fontFamily: "Figtree, system-ui, -apple-system, Segoe UI, Roboto, sans-serif"
    fontSize: "clamp(2.375rem, 1.3rem + 3.8vw, 4.75rem)"
    fontWeight: 900
    lineHeight: 1.05
    letterSpacing: "-0.03em"
  headline:
    fontFamily: "Figtree, system-ui, -apple-system, Segoe UI, Roboto, sans-serif"
    fontSize: "clamp(1.875rem, 1.25rem + 2.2vw, 2.875rem)"
    fontWeight: 900
    lineHeight: 1.12
    letterSpacing: "-0.022em"
  title:
    fontFamily: "Figtree, system-ui, -apple-system, Segoe UI, Roboto, sans-serif"
    fontSize: "1.375rem"
    fontWeight: 800
    lineHeight: 1.28
    letterSpacing: "-0.015em"
  figure:
    fontFamily: "Figtree, system-ui, -apple-system, Segoe UI, Roboto, sans-serif"
    fontSize: "clamp(2.75rem, 1.9rem + 2.6vw, 4.25rem)"
    fontWeight: 900
    lineHeight: 1
    letterSpacing: "-0.035em"
  subtitle:
    fontFamily: "Figtree, system-ui, -apple-system, Segoe UI, Roboto, sans-serif"
    fontSize: "1.125rem"
    lineHeight: 1.6
  body:
    fontFamily: "Figtree, system-ui, -apple-system, Segoe UI, Roboto, sans-serif"
    fontSize: "1rem"
  label:
    fontFamily: "Figtree, system-ui, -apple-system, Segoe UI, Roboto, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 800
rounded:
  sm: "0.5rem"
  md: "0.625rem"
  lg: "0.875rem"
  icon: "1.125rem"
  media-sm: "1.25rem"
  media: "1.5rem"
  frame: "2rem"
  pill: "50rem"
spacing:
  section: "clamp(3rem, 2rem + 3.4vw, 5rem)"
  section-narrow: "2.5rem"
  grid-gap: "1.75rem"
  card: "1.75rem"
  card-roomy: "2rem"
  title-to-subtitle: "0.875rem"
  title-to-content: "clamp(1.75rem, 1rem + 2.5vw, 3.25rem)"
components:
  button-primary:
    backgroundColor: "{colors.signal-blue}"
    textColor: "{colors.surface}"
    rounded: "{rounded.pill}"
    padding: "0.8125rem 1.75rem"
  button-on-picture:
    backgroundColor: "{colors.aqua-splash}"
    textColor: "{colors.navy}"
    rounded: "{rounded.pill}"
    padding: "0.8125rem 1.75rem"
  button-on-picture-hover:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.navy}"
  button-on-aqua:
    backgroundColor: "{colors.navy}"
    textColor: "{colors.aqua-splash}"
    rounded: "{rounded.pill}"
    padding: "0.8125rem 1.75rem"
  button-on-aqua-hover:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.navy}"
  round-button:
    backgroundColor: "{colors.aqua-splash}"
    textColor: "{colors.navy}"
    rounded: "50%"
    size: "3rem"
  round-button-hover:
    backgroundColor: "{colors.navy}"
    textColor: "{colors.surface}"
  filter-chip:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.navy}"
    rounded: "{rounded.frame}"
    padding: "0.5rem 1.25rem"
    height: "2.75rem"
  filter-chip-hover:
    backgroundColor: "{colors.aqua-soft}"
  filter-chip-selected:
    backgroundColor: "{colors.aqua-splash}"
    textColor: "{colors.navy}"
  card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.slate-text}"
    rounded: "{rounded.lg}"
    padding: "{spacing.card}"
  icon-tile:
    backgroundColor: "{colors.aqua-splash}"
    textColor: "{colors.navy}"
    rounded: "{rounded.icon}"
    size: "4rem"
  date-tile:
    backgroundColor: "{colors.aqua-splash}"
    textColor: "{colors.navy}"
    rounded: "{rounded.lg}"
    padding: "0.75rem 0"
    width: "5rem"
  field-in-block:
    rounded: "{rounded.lg}"
    height: "3.25rem"
  search-field:
    backgroundColor: "{colors.surface}"
    rounded: "{rounded.pill}"
    padding: "0.4375rem"
---

# Design System: Educa

## Overview

**Creative North Star: "The Aqua Marker"**

Educa treats Aqua Splash like a broad marker on a clean page. It fills the things a learner should find first: the button on a picture, the icon tile, the date, the chosen filter, the recommended column. Navy carries the words, on aqua as well as on white, and a night-blue gradient with an aqua glow in its lower corner opens the page. Blue is kept for the action itself on light ground.

The type is one friendly, rounded family set very heavy. Headings are short, dense and tight; the text around them is calm and has room. Cards lie flat on a hairline and rise only when the pointer reaches them. Pictures have generous corners. The result is lively at the top of a page and quiet where people read and work.

Educa is a theme, so a site makes it its own. An administrator can replace both main colours, upload fonts and choose among 15 headers and 10 footers; 120 blocks share the same tokens. The system therefore speaks in roles, never in fixed values. Educa is a fork of Edumy; its stylesheets and visual design are PROJEKTRA's own work and use none of Edumy's CSS, images or icon fonts.

**Key Characteristics:**

- Aqua leads as a filled surface with navy text on it.
- One variable family, Figtree, with headings at weights 800 and 900.
- Full-width bands of colour, with the content in one column of 77.5rem.
- Flat cards with a hairline; a deep, soft lift on hover only.
- Pill buttons, gently curved cards, rounder pictures.
- Light and dark mode from the same role tokens.

## Colors

A clear aqua over deep navy, with one saturated blue for action. The values above are the defaults; several are mixed from the two main colours when the theme is compiled.

### Primary

- **Aqua Splash** (#85ced1, `--educa-accent`): the leading colour. Fills icon tiles, date tiles, badges, selected chips, round buttons, notice lines, counter and call-to-action bands, the title band of Moodle pages, and buttons on dark or pictured ground.
- **Deep Aqua** (#0a5866, `--educa-accent-ink`): the readable form of aqua, for icons and marks on white or on soft aqua.
- **Soft Aqua** (#d8eff0, `--educa-accent-soft`): quiet highlight for icon tiles, tags, the recommended column of a comparison, and finished states.
- **Aqua Mist** (#eef8f9, `--educa-mist`): the tinted ground of alternating sections and quiet panels.

### Secondary

- **Signal Blue** (#005eff, `--educa-brand`): the primary button on light ground, and links and hover text through `--educa-brand-text`.
- **Midnight Blue** (#002776, `--educa-brand-deep`): the brand as a large dark surface, as in action panels and mosaic tiles.

### Neutral

- **Navy** (#06122b, `--educa-heading` and `--educa-on-accent`): headings, and all text and icons on aqua.
- **Ink** (#050b1f, `--educa-ink`) and **Ink Panel** (#11204a, `--educa-ink-2`): dark sections and footers, and the cards inside them. Running text there is pale blue (#c9d5e8).
- **Slate Text** (#414c61, `--educa-text`): running text on light ground.
- **Line** (#dde4ed, `--educa-line`): hairlines, card edges, list dividers. Decorative only: at 1.28:1 on white it cannot carry meaning.
- **Surface** (#ffffff, `--educa-surface`): cards, menus and fields.
- **Price Green** (#0a6b60, `--educa-go`): prices and positive marks in tables.

### Dark mode

`[data-bs-theme="dark"]` changes the roles, not the components. The page becomes #0a1229 and surfaces #0f1a38, headings #f3f7fd, text #c6d0e0. Lines are white at 17%, mist is white at 5%, soft aqua is the accent at 20%. Aqua Splash itself stays unchanged. Blue text lightens to #85b2ff, aqua ink to #aadddf, and Price Green gives way to aqua. A block for which an editor chose colours of its own stays in light mode inside a dark page.

Moodle 5.3 brings the switch itself. On Moodle 4.5 to 5.2 it belongs to the theme and stays off until the setting "Dark mode" is chosen. The colours written into Moodle's own rules are converted when the stylesheet is built (`classes/dark_styles.php`), `scss/educa/dark.scss` holds what is left, and the light mode keeps every colour. New styles of Educa need no conversion: they use the role tokens. The text editor stays light.

### Colours of the site

- The main colour is Moodle's `$primary`; the second colour sets `$educa-accent`. Deep, soft and mist tones, the gradients and the glow follow by mixing, never by hand.
- Links, `--educa-brand-text` and all gradients use `$educa-brand-readable`: the main colour itself, or its lightest darker form that reaches 5:1 with white. A yellow brand stays yellow on buttons and never becomes yellow text.
- With a replaced second colour, Deep Aqua becomes that colour mixed with 58% near-black (#000012).
- Text on both colours is calculated (`--educa-on-accent`, `--educa-on-brand`): white below a luminance of 0.179, navy above it, and black where navy does not reach 4.5:1. The header and footer colours of the settings use black or white.
- Text on primary buttons is left to the contrast function of Bootstrap.

### Named Rules

**The Navy On Aqua Rule.** Text on aqua uses `--educa-on-accent`: navy, at 10.4:1. White on the default aqua reaches only 1.79:1 and is not used.

**The Aqua Fills Rule.** On light ground aqua is a surface, not a text colour. Where aqua has to be read, use `--educa-accent-ink`, at 8.07:1 on white.

**The Role Rule.** Write `var(--educa-…)`, not the hex value. A fixed colour is right only on a ground that is itself fixed, such as white text on a dark picture layer.

## Typography

**Display, Body and Label Font:** Figtree, with system-ui, -apple-system, Segoe UI, Roboto and sans-serif behind it.

One variable font (weights 300 to 900) does everything. It is delivered with the theme in two files, Latin and Latin Extended, so the letters of Bosnian are covered and no font service is called. A site may choose another text font and heading font among 20 open Google fonts delivered with the theme, or upload its own as woff2. Fonts from Google itself are possible too, but only after an administrator allows it.

### Hierarchy

- **Display** (900, fluid from 2.375rem to 4.75rem, line height 1.05, tracking -0.03em): the hero title, at most 15 characters wide in the standard hero. Slide titles reach 5rem, the call of footer 10 reaches 5.5rem.
- **Headline** (900, fluid from 1.875rem to 2.875rem, 1.12, -0.022em): the centred title of a section, at most 24ch. In narrow regions it is 1.75rem.
- **Title** (800, usually 1.3125rem to 1.4375rem, 1.28, -0.015em): card, step and entry titles; 1.375rem is the most common size.
- **Figure** (900, fluid, line height 1, -0.035em): counters and prices. Countdown figures are tabular.
- **Subtitle** (1.125rem, 1.6, at most 56ch): one centred sentence under a section title. The hero lead is 600 and at most 52ch.
- **Body** (1rem, Slate Text): long reading text grows to 1.0625rem or 1.125rem, with a line height of 1.7 to 1.75.
- **Label** (700 to 800, 0.875rem to 0.9375rem): badges, tags, course facts, dates.

### Named Rules

**The Weight Before Size Rule.** Rank comes from weight first: 900 for page and section titles and figures, 800 for card titles and buttons, 700 for navigation and labels, regular for reading.

**The Sentence Case Rule.** Text stands as it was written. Capitals exist only in header 13 and in the breadcrumb option, and only because the administrator chose them.

## Layout

Two full-width regions, at the top and the bottom of a page, let block backgrounds reach the window edges while a gutter holds the content in a column of 77.5rem (`max(1.25rem, (100% - 77.5rem) / 2)`). The regions above and below the content keep the width of the Moodle page. Headers and footers use a slightly wider 82rem.

- **Rhythm:** a full-width section has fluid padding from 3rem to 5rem above and below; a narrow one has 2.5rem. Title to subtitle is 0.875rem, then a fluid 1.75rem to 3.25rem to the content.
- **Grid:** `repeat(auto-fit, minmax(min(16.5rem, 100%), 1fr))` with a 1.75rem gap. Blocks change the minimum (18rem for course grids), not the method, so columns fall away without a breakpoint.
- **Rows:** carousels are native horizontal scroll rows with snap points and columns up to 23.5rem. Round arrow buttons come from the script.
- **Breakpoints:** 576px, 768px and 992px; 1200px only for the text of the contacts in the bar. Below 992px every header becomes one compact bar of 64px.
- **One edge:** on pages with cards the logo, the title and the content start at the same edge (77.5rem wide); on a phone the margin is 1.25rem on every page. The artwork in the title band is cut at the joints of its tiles.
- **Reading width:** answers 72ch, single blog entries 52rem, questions 56rem.

Backgrounds alternate between plain ground, mist, aqua, ink and night gradient, so neighbouring sections separate without lines. No more than two neighbours share the same ground. On wide screens the timeline and the learning path stand in two columns: title and the artwork of the theme on the left, the steps on the right. If two aqua bands would meet, the second turns soft aqua.

## Elevation & Depth

Flat at rest, lifted on contact. Depth comes from tonal bands and a 1px line; shadow is mainly a reply to the pointer and the mark of things that really float, such as menus and the search field on a picture.

### Shadow Vocabulary

- **Lift** (`0 1.75rem 3rem -1.5rem rgba(3, 9, 30, 0.42)`, `--educa-lift`): cards under the pointer, open menus and drawers. In dark mode the same shape in solid black.
- **Panel** (`0 1.25rem 2.5rem -1.25rem rgba(3, 9, 30, 0.35)`): the text panel that overlaps the picture in course grid 7.
- **Float** (`0 1rem 2.5rem -1rem rgba(3, 9, 30, 0.4), 0 0 0 1px var(--educa-line)`): the floating bar of header 11.
- **Bar line** (`0 1px 0 var(--educa-line)`): the edge under a light header.

### The night gradient

`--educa-hero-solid` runs at 108 degrees from near-black (#000012) through #00379b to #0053e3, with a radial aqua glow at the lower right. The settings may give the first and the last colour (`$educa-start`, `$educa-end`); the middle is mixed from them, and a colour too light for white text is darkened. `--educa-hero-paint` is the translucent version that lies over photographs. `--educa-panel` has a much smaller glow and stands behind panels with text up to their lower right edge (live counters, footer 5). Other picture surfaces use a navy layer; its strength follows the place of the text.

### Motion

Hover moves a card up by 0.375rem in 0.45s and enlarges its picture slightly, up to 1.06, in 0.7s to 0.9s, with `cubic-bezier(0.16, 1, 0.3, 1)` (`--educa-ease`). Colours change in 0.25s to 0.3s. When the visitor prefers reduced motion, transitions and animations stop and rows jump instead of sliding.

### Named Rules

**The Flat Until Touched Rule.** A card at rest has a hairline and no shadow. Lift belongs to hover and to layers that open over the page.

**The Shaded Picture Rule.** Text never stands on a bare photograph. A dark layer lies between them, whatever picture the editor chose; the white picture band uses a white layer of 90% and dark text.

## Shapes

Corners grow with the object. Small parts are gently curved (0.5rem to 0.625rem), cards and fields have 0.875rem (`--educa-radius`), icon tiles 1.125rem, pictures 1.25rem to 1.5rem, and large frames such as slider 7 and footer 9 have 2rem. Buttons, chips, badges, search fields and progress bars are full pills. Numbers, portraits, arrows and social icons are circles.

Lines are 1px and neutral. Heavier rules are aqua and mean something: 4px above text columns and counters, 2px around the numbers of a learning path. Two pictures have shapes of their own: the arched portrait of hero 2 (12rem at the top, 1.5rem below) and the slanted course picture of course page 2.

Full-width bands always keep square corners.

## Components

### Buttons

Rounded, heavy and few. All buttons are pills; inside blocks they have weight 800 and a padding of 0.8125rem by 1.75rem, larger than the buttons of activities.

- **On light ground:** Signal Blue with calculated text.
- **On dark or pictured ground:** aqua with navy text. Hover turns white with navy text on sliders and picture bands, and navy with white text in heroes 1 and 4 and the pictured subscribe band.
- **On an aqua band:** navy with aqua text; hover white with navy text.
- **Second button:** a 2px outline in the current text colour, as in heroes and action panels.
- **Round buttons:** 3rem aqua circles for arrows; on light ground hover swaps to the heading and surface colours. Focus is a 3px outline at a 3px distance.

### Chips

- **Filter chip:** a pill 2.75rem high with a hairline on the surface. Hover is soft aqua, the pressed state (`aria-pressed`) full aqua.
- **Badge and rating:** a small aqua pill with navy text at weight 800, such as the mark on a course picture.
- **Tag:** the quiet version on soft aqua at weight 700.

### Cards

Calm containers that put the content first.

- **Shape:** 0.875rem corners, 1px line, surface colour, no shadow.
- **Padding:** 1.5rem to 2rem, most often 1.75rem.
- **Pictures:** flush with the top edge, 16:10 in course and blog cards.
- **Hover:** cards that lead somewhere rise by 0.375rem and take the Lift shadow.

### Course card

The signature component. Picture with an optional badge, title, teacher, description, facts with small icons, an aqua rating pill, and the price in Price Green below a hairline. Eight course grids arrange this same card: standard, open, text on picture, dark ground, picture at the side, leading first course, overlapping panel, and list.

### Icon tiles

A 4rem tile with 1.125rem corners in full aqua with navy icon, or in soft aqua with deep aqua icon that fills on hover. The icons are those of Font Awesome, which Moodle supplies.

### Date tile

A 5rem tile with a large day (900) over the month (700). Course starts use full aqua; event lists use soft aqua and fill on hover.

### Inputs and fields

- **In blocks and on the login page:** at least 3.25rem high, corners 0.875rem in blocks and 0.75rem on the login page, labels at weight 700.
- **Search:** a pill that holds the field and its button. Focus colours the edge and draws a 2px outline in `--educa-brand-text`.
- **Errors and disabled states:** Educa adds no styles of its own; they come from Boost.

### Questions

Rows between hairlines, title at weight 800, with a round soft-aqua marker at the end that turns by 45 degrees when the row opens. The rows are native `details` elements.

### Navigation

A header is a row of the table in `theme_educa_header_styles()`: height, colour and a list of parts. Parts combine; new headers should be new combinations.

- **Transparent (1, 4, 10):** lies on a dark opening picture with its own shade, and turns into a solid near-black bar on pages without one.
- **Dark or blue (3, 8, 12):** 76 to 84px; 8 has a framed pill menu.
- **Light with one row (2, 9, 11, 15):** 60 to 92px; 11 floats as a pill, 15 adds a tab bar on phones.
- **Two rows or a contact line (5, 6, 7, 13, 14):** 118 to 132px.

Menu entries have weight 700, the active one 800 with a mark below it. The contact button is aqua in every header.

### Footer

Ten footers share one structure: call, brand, columns, bottom line. Dark ink is the default (1, 2, 6, 8). Footers 3, 7 and 9 are light aqua, 4 is transparent, 5 uses the panel gradient, and 10 ends the page with a glow and a very large call. Social icons are 2.75rem circles.

### Title band

Moodle pages open with an aqua band from edge to edge, with the breadcrumb and the title in navy, and a drawing from the theme fading in from the right. With a course or heading picture, the band becomes the picture under a dark layer with white text. An administrator chooses large, small or none.

## Do's and Don'ts

### Do:

- **Do** use the role tokens (`--educa-accent`, `--educa-heading`, `--educa-surface`), so both modes and the colours of the site keep working.
- **Do** pair `--educa-accent` with `--educa-on-accent`, always together.
- **Do** check a new block with both main colours replaced, in light and in dark mode.
- **Do** build blocks from `.educa-section`, `.educa-section__title` and `.educa-grid` before adding rules.
- **Do** put a dark layer on a picture before white text goes on it.
- **Do** keep keyboard focus visible, with a 2px to 3px outline.

### Don't:

- **Don't** put white text on aqua (1.79:1), or use Aqua Splash for text on light ground.
- **Don't** give resting cards a shadow. Use the 1px line and keep `--educa-lift` for hover and open layers.
- **Don't** add a second font family to the theme. Other fonts are the choice of the site.
- **Don't** load fonts, icons or styles from an outside service. The only exception is a font from Google that the administrator of a site has allowed in the settings; it is off by default.
- **Don't** use a colour as the only sign of a state; selected and finished items also carry text or an ARIA state.
- **Don't** take CSS, images or icon fonts from Edumy.
