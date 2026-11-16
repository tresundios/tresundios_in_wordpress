# Redesign v1.0 — section specifications and QA checklist

Scope: visual layer only. Content, page structure, navigation, URLs, SEO markup (Rank Math), forms and `data-track` attributes are unchanged, with two deliberate exceptions approved by the owner: the home hero was rebuilt (new ledger hero, unproven metrics removed) and the footer logo file was swapped for the light version on the dark footer. Design tokens and rules: `DESIGN.md`.

## Files

| File | Role |
|---|---|
| `theme.json` | Palette (brand colours on existing slugs), fluid type scale, spacing scale, element styles for headings, links, buttons |
| `assets/css/ledger.css` | The design system's components; loads last on every page |
| `assets/css/hero-ledger.css`, `assets/js/hero-ledger.js` | Home hero and its one load animation (front page only) |
| `patterns/hero.php` | Hero markup: copy, CTA, contact links, ledger table |
| `assets/js/vendor/gsap.min.js` | GSAP 3.13, self-hosted, front page only |
| Removed | `neumorph.css`, `theme-growth.css`, `hero-growth.*`, `site-motion.js`, `immersive.js`, ScrollTrigger, SplitText, Lucide icon set |

`site.css`, `base.css`, `products.css`, `immersive.css` still provide layout and grid; `ledger.css` overrides their visual rules. A later clean-up can fold the surviving layout rules into one file.

## Section specifications

**Header.** Sticky, paper at 94% with light blur; hairline rule appears after 8px of scroll. Logo left, eight links (Archivo 500, 15px, ink), red underline draws on hover and marks the current page, "Free audit" primary button right. <992px: "Menu" outline button; open state fills ink and shows a full-height panel of ruled rows in Sora 20px with a full-width primary action.

**Home hero.** Two columns ≥992px. Left: h1 "Small business. Big-brand presence.", lede (branding first, then digital marketing, for clinics, schools, builders and other SMEs), "Book a free consultation" + "See our work", WhatsApp / Email / Call links, mono fact line (Chennai-based · DPIIT-recognised · websites from ₹34,999 excl. GST). Right: the ledger reel — five real client case studies (Maria Beauty Care, The Delightful Pantry, St. Anne’s Church, LàmViệc360, RoboMed Innovations), each with the client’s logo, delivered work, a quoted outcome and a “Read the case study” link, 60s loop, with brand shapes around the page (slow dashed ring, red dot that zooms on each turn, charcoal square that turns a quarter per page, drifting outlined triangle, a three-spark burst from each logo), each with its own brand palette, three marketing channels, two enquiry messages and a "Your business next — Free audit" total. No figures in the reel. Controls: account tabs with progress line, pause/play button (44px). Content: the `$lg_accounts` array at the top of `patterns/hero.php`; timing: `CONFIG` at the top of `hero-ledger.js`.

**Home section order.** Services → case studies → Technology & growth → packages → process (case studies are moved at render time in functions.php; the stored front-page content is unchanged).

**Services index row (marquee pattern).** Static, centred mono list of eight services between hairlines.

**Services (#services).** Charcoal band. Section head with margin label. Five ruled entries in two columns (fifth spans): red-on-ink icon, mono tag top right, Sora title, muted description, two-column ruled list with red dashes. Outline buttons in paper.

**Growth system / feature grids.** Ruled entries on paper; numbers in mono red where present.

**Pricing / packages.** Text tabs on a hairline. Three ruled entries (ink rule on top, no box); the popular package carries the red double margin rule and a red mono badge; Sora title; price with accounting double underline; mono "One-time · excl. GST" and "Includes" labels; ruled feature list; outcome above a rule; CTA pinned to the bottom (primary on popular, outline elsewhere).

**Case studies (work).** Text filter tabs. Featured case: image in a ruled frame, mono meta, Sora title, "Read case study" primary + outline link. Grid cards: 1px border, 6px radius, image zooms 1.025 on hover, card lifts 2px.

**Process.** Four ruled steps: mono red step marker, Sora title, muted text.

**About.** Story card on paper; people with charcoal round initials; timeline on paper shade with ink rules.

**Testimonial.** Charcoal panel, red-on-ink quote mark in Sora, quote in Sora 500 20→28px, paper avatar.

**Credentials.** Paper cards with ruled definition lists.

**Audit CTA / contact.** Left: charcoal panel (label, Sora heading, checklist, contact links, ruled copy-to-clipboard rows with outline "Copy"). Right: enquiry form on paper (labels 14px 600, 48px fields, 9rem textarea, red submit).

**FAQ.** Ink rule on top, ruled rows, Sora questions, drawn red plus/cross.

**Blog / resources / prose.** 72ch measure, 17px/1.75 body, red-text links, ruled post list with Sora titles, hub cards with 1px border.

**Footer.** Charcoal; light logo; mono column heads in soft paper; paper links with red-on-ink hover; legal line in mono above a hairline.

## QA checklist

Verified in this pass (Chrome, local, 1440 and 390 widths; pages /, /services/, /packages/, /work/, /about/, /contact/, /process/, /resources/):

- [x] All pages return 200; no JavaScript errors (one 404 is a case-study image missing from local uploads, unrelated).
- [x] No horizontal scroll at 1440 or 390.
- [x] No element left invisible after load; reduced-motion renders final state.
- [x] First Tab focuses the skip link; focus ring visible (2px red).
- [x] Text contrast: body 13.0:1, muted 6.9:1, red-text 6.0:1, white on red 5.1:1, red-on-ink 5.6:1, soft paper on ink ≥ 8:1.
- [x] Headline and copy render immediately (not hidden before JS); ledger is a real `<table>` with row/column headers; placeholder text 5.4:1.
- [x] Tap targets ≥ 44px for nav links, buttons, contact links, tabs, FAQ rows.
- [x] Fonts self-hosted, two preloaded (Sora, Archivo); GSAP only on the front page; no ScrollTrigger.

To check before launch:

- [ ] Full keyboard pass of the mobile menu (open, Tab through, Escape closes and returns focus) on a real phone.
- [ ] Forms: submit, validation errors and success message in the tresundios-core plugin's live setup.
- [ ] Rank Math active: breadcrumb renders (locally the raw shortcode shows), titles/meta unchanged — compare `view-source` before/after.
- [ ] Lighthouse mobile on production: LCP < 2.5s, CLS < 0.1, INP < 200ms; confirm hero LCP is the h1 text.
- [ ] Block editor: palette, font sizes and headings in the editor match the front end (`add_editor_style` loads ledger.css).
- [ ] Rebuild or retire `site.min.css` (production loads it in place of base.css + site.css; ledger.css overrides both either way).
- [ ] Safari and Firefox spot-check: `color-mix()`, `:has()` and `backdrop-filter` degrade cleanly.
- [ ] Screen reader pass (VoiceOver/NVDA) of the hero table and FAQ.
