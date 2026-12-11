# HESIS Design Breakdown

Built from "Hesis HP Layout [BUILD for MATT PDFcomp].ai" (the PDF-compatible
Illustrator file, October 2026) and "Homepage content - V2.docx" on
`cb-js-skeleton2026` (native blocks, no ACF). Logo, tile icons, photography and
the five accreditation badges were lifted straight from that file; colours and
Poppins weights were read from its vectors and fonts.

Read `CLAUDE.md` first - it is the skeleton's own rulebook (no Sass, no Bootstrap,
Grid-based `.row`/`.col-*`, `.grid` for card layouts, tokens in `src/css/tokens.css`).
This file only adds what is specific to HESIS.

## Implementation Decisions

- Every page opens with a CB Hero. `body.has-hero` (set in `inc/setup.php`) lets
  the fixed header start transparent and flip to white on scroll
  (`src/css/header.css`, `src/js/header-scroll.js`). Pages without a hero get a
  solid header from load.
- Blocks were generated with the **CBP Block Builder** plugin (sidecar
  `.block-builder.json` in each block folder), then `render.php` and
  `src/blocks/{slug}.css` were hand-finished. Re-editing fields in the builder
  rewrites `src/edit.js` and `block.json` only; `render.php` is yours.
- Grid: `offset-*` classes set an absolute `grid-column-start`, so they cannot
  follow a spanning column in the same row - size the columns to add up to 12
  instead (see `footer.php`).
- Curved edges are 120vw masked pseudo-elements (`.curve-bottom` in
  `src/css/components.css`, the sectors block's own `.sectors__curve`, the
  footer's `::before`). The parent carries `overflow-x: clip`.
- Carousels are Swiper 11 from the jsDelivr CDN, registered in `inc/enqueue.php`
  and only enqueued when a block has added an init with
  `wp_add_inline_script( 'swiper', ... )`. Fade-ups and the logo marquee use the
  vendored GSAP (smooth-scroll module).
- Icons are inline SVG from `img/icons/` via `get_icon()`. The ten `icon-*.svg`
  files are the design's own tile icons (coral disc included, drawn in
  `currentColor`); the plain-named ones are generic line icons that get a disc
  from CSS. Service tiles take an icon slug, or an uploaded image to override it.
- `img/logo.svg` is the brand logo as vectors from the design file, with the
  tagline outlined. `cb_hesis2026_logo_svg()` inlines it with colour classes.
- The "We are an andwis group company" section is the shared `[andwis_block]`
  shortcode from the `cbp-andwisco` plugin, dropped in as a core Shortcode block;
  only its CTA colour is overridden (`src/css/forms.css`).
- Copy style: plain hyphens, never em or en dashes. `cb_hesis2026_plain_hyphens()`
  in `inc/helpers.php` reverts what `wptexturize()` does.

## Tokens

`src/css/tokens.css` is the source of truth; `theme.json` is generated from it.
Colours read from the design file's vector fills:

| Token | Value | Used for |
| --- | --- | --- |
| `--col-navy` | `#1f2441` | stats band, footer, outline buttons |
| `--col-charcoal` | `#1d1d1d` | accreditation band, hero fallback |
| `--col-orange` | `#ef7c23` | primary buttons, kickers, testimonials band |
| `--col-coral` | `#eb5a3d` | service tile icons, sectors curve, CTA band |
| `--col-coral-light` | `#fef4eb` | sectors accordion |
| `--col-grey-50` | `#f5f5f5` | case study cards |
| `--col-grey-100` | `#f0f0f0` | services and LinkedIn bands |

Font: Poppins, self-hosted in `fonts/` (400-800), declared in `src/css/typography.css`.

## Content Model

| Post type | Slug | Renders through | Notes |
| --- | --- | --- | --- |
| `service` | `/services/{slug}/` | `page.php` | Built from blocks. |
| `sector` | `/sectors/{slug}/` | `page.php` | Built from blocks. A CB Sectors row with no link links to the Sector post of the same name. |
| `case_study` | `/case-studies/{slug}/` | `single-case_study.php` | Taxonomies `case_study_sector` (card kicker) and `case_study_service` (card tags). Cards via `cb_hesis2026_case_study_card()`. |

## Blocks (homepage order)

1. **CB Hero** - kicker, heading, intro, two CTAs, background image with focal point, optional bottom curve.
2. **CB Accreditations** - label + gallery of logos on the charcoal band; marquee when they overflow; carries the white curve into the page.
3. **CB Image Text** - copy + circular photo with optional second circle and rotating dot ring. Image left/right. With no main image it becomes a centred text band on grey with the first paragraph as a lede (used for a case study's results).
4. **CB Service Tiles** - repeater of tiles (icon slug or image, title, link) in a `.grid`, text link under.
5. **CB Stats** - repeater of value/label on navy.
6. **CB Sectors** - photo background, coral curve, cream `<details>` accordion (one open at a time via a shared `name`).
7. **CB Case Studies** - the latest N `case_study` posts as a Swiper carousel, or as a grid (Layout: Grid, limit 0 = all) on the Case Studies index page. On a single case study it leaves out the one being read.
8. **CB Testimonials** - orange band, Swiper of quote cards two-up.
9. **CB LinkedIn** - Source: *Live feed* reads the cache kept by the
   `cbp-linkedin-feed` plugin (`cbp_linkedin_feed_get_posts()`), falling back
   to the manual rows while nothing is cached; *Manual rows* uses the repeater.
10. `[andwis_block]` shortcode.
11. **CB CTA** - coral band, heading, office line + phone from Site-Wide Settings, navy button. Goes last: the footer curve rises into it.

Added for the About page (9 Nov 2026):

- **CB Timeline** - kicker, heading, intro, repeater of milestones (year, title, description) on a navy band along a rule; vertical on phones.
- **CB Link Cards** - kicker, heading, intro, repeater of cards (title, text, link) as white cards on grey with an arrow link. Signposting to other pages.

Meet the Team (3 Dec 2026):

- **CB Team** - optional kicker, heading and intro, then a repeater of members
  (photo, name, role, bio, LinkedIn URL) as a three-up grid of grey cards. The
  photo is a circle; with none set the card shows the person's initials on
  navy, so the page works before headshots arrive. The link reads "Connect
  with {first name}". Content came from the client's "Meet the team page.docx"
  (`~/DevKinsta/private/hesis-seed/seed-team.php`, which keeps any photos
  already chosen in the editor).
- Primary nav: About is a dropdown (About us, Meet the Team). Dropdown parents
  in this theme are toggles, not links, so the parent page must be repeated as
  the first child or it drops out of the menu.

Culture & Values (11 Dec 2026):

- `/about/culture-values/` (the holding page under About), from the client's
  "Culture and values page content V2.docx". No new blocks: hero, CB Image Text
  (People like us), CB Link Cards without links (Our brand compass: vision,
  mission, values), CB Stats spelling E / P / I / C with the four values as
  labels, CB Image Text x2 (Giving back with the three-circle cluster,
  Sustainability linking out to andwis.com in a new tab), CB CTA to Careers.
- No photos were supplied. The image slots use three marked placeholders in
  the media library, "Placeholder photo (light / navy / cream)". Replace them
  in each CB Image Text block; the client suggested several photos for Giving
  back (Maggie's, Easter egg donations, cycling and abseiling fundraisers,
  Christmas toy drive), which is why that block has three circles.
- Primary nav: second in the About dropdown.
- Seeded by `~/DevKinsta/private/hesis-seed/seed-culture.php` (placeholders in
  `dec11/`; a re-run keeps any real photo chosen since).

Sectors overview and Accreditations (4 Dec 2026):

- **Sectors page** - hero, CB Link Cards (one card per sector linking to its
  Sector page; link text "Explore {sector}"), CB CTA "Don't see your sector?".
  Copy from the client's "Sector overview page.docx".
- **Accreditations page** - hero, CB Accreditations with Layout: Grid, CB Image
  Text with Image Style: Logo for the Honeywell Fire Platinum Partner feature,
  CB CTA. Copy from "Accreditations content.docx". Its "Technology partners"
  section is not built: the document marks the logo list as andwis F&S's, for
  HESIS to confirm.
- **CB Accreditations, Layout: Grid** - every logo in colour on a white card
  with its name under it (the image's caption, else its title), 2 / 3 / 6
  across. The homepage band keeps Layout: Band.
- **CB Image Text, Image Style: Logo** - the main image whole on a white panel
  instead of a circle; extra circles and dot ring are left out.
- **CB Link Cards** - the whole card is now the link target, and a hero curve
  directly above takes the section's grey.
- The grid needs colour marks; the band's ISO 9001, ISO 45001, CHAS,
  SafeContractor, NICEIC and Gas Safe files are white-on-transparent for the
  dark band and vanish on white. So the Accreditations page has its own colour
  versions of those (titled "..., colour" in the media library), plus ISO 14001
  and the dhf lockup with strapline. Do not put the colour ones in the band or
  the white ones in the grid.
- Primary nav: Sectors dropdown starts with "All sectors"; About dropdown gains
  "Accreditations".
- Seeded by `~/DevKinsta/private/hesis-seed/seed-sectors-accreditations.php`
  (logo files in `dec4/` beside it).

Case studies (1 Dec 2026):

- A single case study (`single-case_study.php`) prints its own short hero:
  sector as the kicker, title, the post excerpt as a strapline and the service
  tags as chips. The body is blocks, in this order for Liverpool John Lennon
  Airport: CB Stats (key numbers), CB Image Text x2 (challenge, solution),
  CB Image Text with no image (results), CB Case Studies carousel, CB CTA.
- To add one: Case Studies > Add New, set the featured image (card circle and
  hero), excerpt, Sector and Service tags, then build the body from the blocks
  above. Duplicating the airport entry is the quickest start.

## Site-Wide Settings

`inc/options.php`: email, phone, Client Portal URL (header pill, hidden when blank),
footer tagline, offices repeater (footer Contact column), social URLs, legal
disclosure, tracking IDs and raw script slots (CookieYes goes in Head).

## Still needed from the client

Received 9 Nov 2026 and applied: Client Portal URL, LinkedIn company URL,
registered company details, three office addresses (Liverpool HQ, Crawley,
Nantwich), the ten homepage services (five new service holding pages and five
new `img/icons/icon-*.svg` drawn in the design's disc style), and LIFT CERT
removed from the accreditation band.

- Accreditation marks: the client is checking them all. Cyber Essentials is now
  the Cyber Essentials Certified Plus badge, cut out from a screenshot the
  client sent on 10 Nov 2026 (125 x 150px, `~/DevKinsta/private/hesis-seed/ce-plus.php`);
  the original artwork from their IASME / certification-body portal would be
  better. The client's attached marks
  arrived 9 Nov 2026 (REFCOM F-Gas Certification, SSIP Accredited, LPCB with
  the UKAS mark, and a new F-Gas Register badge) and replaced ours in the band
  via `~/DevKinsta/private/hesis-seed/logos-nov.php`; they are small files (106 to 155px
  wide, fine at the band's 48px height but soft on retina), so higher-res
  versions would be welcome. FIA, BAFE, Gas Safe and dhf are still the
  bodies' corporate logos pending member versions. Sources for the rest: five
  from the design file, NICEIC Approved Contractor from the scheme rules PDF,
  NSI Gold from nsi.org.uk, the others from the bodies' public sites.
- Accreditations page logos (4 Dec 2026): the client pointed us at the brochure
  InDesign package for logos, but it only holds dhf, REFCOM, SSIP, NSI Gold,
  plain Cyber Essentials and the Honeywell Platinum lockup. REFCOM and SSIP
  were replaced with the brochure's sharper files (same attachments, so the
  band too). The colour ISO 45001 / 14001 / 9001, CHAS, SafeContractor, NICEIC
  and Gas Safe marks were cut from the small composite image in the Word
  document (about 110px originals, doubled), so originals are wanted for all
  seven. ISO does not license its own logo to certified companies; the
  certification body's marks would be the correct ones. ISO 14001 is on the
  Accreditations page but not in the homepage band (no white version).
- Culture & Values photos: one for People like us, up to three for Giving
  back, one for Sustainability. Square crops work best (they sit in circles).
- Technology partners for the Accreditations page: HESIS to confirm the list
  and supply logos.
- LinkedIn: the `cbp-linkedin-feed` plugin is installed and the block reads
  from it. It goes live once Chillibyte's LinkedIn app is approved for the
  Community Management API and a HESIS Page Super Admin clicks Connect
  (Settings > LinkedIn Feed). No third-party feed service is needed.
- YouTube or other social URLs if wanted (only LinkedIn supplied), cookie
  consent script, analytics IDs, stats figures decision.
- Team headshots (client offered placeholders ahead of a photoshoot); square crops work best. Also to confirm: Barry Juggins and Sean Carroll are both listed as Managing Director, and Daniel Sawyer's LinkedIn was flagged as out of date but is linked.
- Case study copy for Royal Liverpool University Hospital, Everton FC and Clatterbridge Cancer Centre; those three still carry the design's titles and photos only. Liverpool John Lennon Airport is real (client doc and photos, 1 Dec 2026, `~/DevKinsta/private/hesis-seed/seed-case-studies.php`).
- Copy for the five new service pages and the pre-existing ones.

## Seeding

`~/DevKinsta/private/hesis-seed/seed-native.php` (outside the theme, not committed)
built the local homepage, pages, sectors, services, case studies, menus and
options; `gen-blocks.php` alongside it generated the blocks through the builder.
Both are idempotent (`wp eval-file`).
