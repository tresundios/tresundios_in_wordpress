# Design system — Tresundios ledger

The site is a well-kept business ledger: ruled paper, ink, a red margin rule, figures in right-aligned columns, totals double-underlined. It signals the studio's promise to the SME owner reading it: plain entries, honest totals, nothing hidden. Source of truth: `theme.json` (tokens) → `assets/css/ledger.css` (components) → `assets/css/hero-ledger.css` (home hero only).

## Colour

| Role | Token | Hex | Use |
|---|---|---|---|
| Paper (ground) | `--wp--preset--color--white` / `--paper` | #FEFEFD | Page background, cards, form fields |
| Paper shade | `grey-1` / `--shade` | #F6F4F1 | Quiet fills: notes, results, map facade |
| Ink / cover cloth | `ink`, `black` / `--ink` | #312D2A | Text, headings, rules under heads, dark bands (services, testimonial, CTA panel, footer) |
| Accent red | `red` / `--red` | #C84637 | Primary buttons, margin rules, active nav underline, icons, the one live action |
| Red for small text | `red-deep` / `--red-text` | #A93A2D | Links and small red text on paper (6.0:1) |
| Red on ink | `red-bright` / `--red-on-ink` | #F08A7C | Icons, rules and hover text on charcoal (5.6:1) |
| Rule | `grey-2` / `--rule` | #E4DFD9 | Hairline row rules, card borders |
| Rule strong | `--rule-strong` | #CFC7BF | Input borders, underline decoration |
| Muted text | `grey-4` / `--muted` | #5F5853 | Secondary text on paper (6.9:1) |
| Soft paper on ink | `--ink-soft` | rgba(254,254,253,.74) | Secondary text on charcoal |

Strategy: restrained. Paper carries the page; charcoal owns whole bands for rhythm; red appears once per view as the action, plus rules. Never gradients, glows, tints of other hues, or red as a large fill except the primary button.

## Type

| Voice | Face | Weights | Where |
|---|---|---|---|
| Display | Sora (self-hosted variable, OFL) | 600–650 | h1–h3, figures (prices, stats), FAQ questions, quote |
| Body | Archivo (self-hosted variable, OFL) | 400–600 | Paragraphs, UI, buttons, labels on forms |
| Column heads | JetBrains Mono (self-hosted, OFL) | 500 | Section labels, table heads, breadcrumbs, meta, legal line — always 12px, uppercase, +0.08em |

Scale (theme.json, fluid): display 38→68px, h2 30→44px, h3 20→24px, lede 18→20px, body 17px, small 14px. Tracking −0.03em on display, −0.02em on h3, never below −0.04em. Line height 1.02–1.08 display, 1.65 body, 1.75 long prose. Measure ≤ 72ch. Figures use tabular lining numerals.

## Spacing & layout

- Wrap 1240px, gutters `clamp(1.25rem, 4vw, 2.5rem)`.
- Spacing scale (theme.json): 8 / 16 / 24 / 40 / 48–80 / 72–128px; section padding uses `--space-section`.
- More space above a heading than below it; tight groups inside entries.
- Section head: 1px ink rule on top; on ≥992px a two-column ledger page — label in an 11rem margin column with a red **4px double** rule, heading and intro in the main column.

## Components

- **Surface:** paper, 1px rule border, 4px radius, no shadow. Linked surfaces lift 2px and darken their border on hover. Elevation is declared by border only.
- **Ruled entry** (services, steps, case blocks, FAQ rows, price features): no box; 1px rule above (ink for heads, rule for rows), content flush left, a 0.6rem red dash as the bullet.
- **Buttons:** primary = red fill, paper text, 4px radius, 48px min height, 600 weight; secondary = 1px ink outline, fills ink on hover; press moves 1px down. Arrow buttons nudge the arrow 3px on hover. Contact alternatives (WhatsApp/Email/Call) are underlined text links, 44px tap height.
- **Tabs and filters:** text tabs on a hairline; active = ink text + 2px red underline.
- **Price card:** a ruled entry (1px ink rule on top, no box); popular = red double margin rule at its left; amount in Sora with an accounting **3px double underline**; badge = small red mono tag.
- **Navigation:** sticky paper header, hairline appears after scroll; links ink 15px with a red underline that draws on hover and stays on the current page. Mobile: full-height panel of ruled rows in Sora, full-width primary action.
- **Forms:** paper fields, 1px strong rule, 4px radius, 48px; focus = ink border + 3px red ring at 22%; invalid = red border.
- **FAQ:** ruled rows, Sora question, drawn red plus that turns 45° to a cross.
- **Dark bands:** charcoal ground, paper text, `--ink-rule` hairlines, red-on-ink accents; footer uses the light logo (`logo-dark.webp`).
- **Index row** (former marquee): static mono list of services between hairlines; no motion.

## Motion

One authored piece: the **ledger reel** in the home hero (`assets/js/hero-ledger.js`, GSAP, front page only). A ledger page turns through five real client case studies (Maria Beauty Care, The Delightful Pantry, St. Anne’s Church, LàmViệc360, RoboMed Innovations), 12s each, 60s loop; each page shows the client’s real logo, delivered work, a quoted outcome and a link to the case study. Brand shapes answer it: a dashed ring turning once per 90s, a red dot zooming in on every page turn, a charcoal square turning 90° per page, an outlined triangle drifting, and a three-spark burst from each logo as it completes (all in brand colours, all stopped by pause, static under reduced motion; outer shapes hidden on phones). Every page plays the offer in order: 01 Brand (mark draws, name sets, palette stamps), 02 Visibility (channels written in, statuses switch on), 03 Enquiries (two messages arrive), then a quoted outcome and the link to the case study. Entrances `expo.out`, page turns `power3.inOut` forward (in from the right, out to the left). Tabs with a progress line jump between accounts; a pause button stops it (WCAG 2.2.2); it also pauses off-screen and in background tabs. The headline and copy never animate. Reduced motion: no autoplay, page 1 in its final state, tabs switch instantly. Everything else on the site is hover/press feedback ≤ 300ms; no scroll-linked motion.

## Browser surfaces

Selection red on paper; caret red; focus ring 2px red, 3px offset; scrollbar rule-strong on paper; link underline offset 0.22em, 1px.
