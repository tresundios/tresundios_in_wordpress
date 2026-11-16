<?php
/**
 * One-time content seed: case studies added Nov 2026 (The Delightful Pantry, Dr. Natesan Park
 * Walkers Association, St. Anne’s Church Rajakrishnapuram) and Nov 2026 batch 2 (branding, graphics,
 * landing pages: LàmViệc360, Maria Beauty Care, The Delightful Pantry, St. Anne’s emblem, GVR Groups,
 * Life Insurance NI). Works on shared hosting without a command line: it runs once, the first
 * time an administrator opens wp-admin after the theme update, then records that it has run.
 * Idempotent: a case study whose slug already exists is skipped. Covers ship with the theme in
 * assets/img/case-studies/. Claims are limited to what the live sites show; no metrics.
 *
 * To run it again (e.g. after deleting a case study by mistake): delete the option
 * `tresundios_seed_case_studies_2026_11` (or run `php db/seeds/2026-11-case-studies.php` where CLI exists).
 *
 * @package Tresundios\Theme\In
 */

defined( 'ABSPATH' ) || exit;

// Bump when case studies are added, so the next admin visit adds the new ones (existing ones are skipped).
const TRESUNDIOS_SEED_VERSION = '2026-11-v5';

/**
 * Case study records.
 *
 * @return array<int, array<string, mixed>>
 */
function tresundios_seed_case_studies_2026_11_data() {
	return array(
		array(
			'slug'       => 'the-delightful-pantry-australia-ecommerce',
			'title'      => 'The Delightful Pantry, Australia — botanical wellness e-commerce',
			'excerpt'    => 'A clean WooCommerce store for an Australian natural-health brand, making botanical syrups easy to browse, understand and buy.',
			'work_type'  => 'e-commerce',
			'cover'      => 'delightful-pantry-cover.webp',
			'cover_alt'  => 'The Delightful Pantry product page for a cinnamon and molasses botanical syrup, with sale price and add-to-cart button',
			'menu_order' => 8,
			'meta'       => array(
				'translation_key' => 'case:delightful-pantry',
				'client'          => 'The Delightful Pantry',
				'industry'        => 'E-commerce',
				'location'        => 'Australia',
				'duration'        => 'Ongoing',
				'challenge'       => 'The Delightful Pantry sells premium natural wellness products, such as traditional botanical syrups, to shoppers across Australia. Products like these are bought on trust: shoppers want to understand the ingredients, how each product is made and what it costs before they add it to the cart. The store needed to present each product clearly, look credible to first-time buyers, and give mobile shoppers a short, simple path from browsing to checkout.',
				'solution'        => 'We built a responsive WordPress and WooCommerce store with a product catalogue organised by category (such as Natural Health) and product pages that bring together photography, a plain-language description of ingredients and preparation, price, sale pricing and stock status, with a clear Add to cart action. Shoppers get a cart, a secure checkout and a customer account area for repeat orders. The layout is mobile-first, with search, account and cart always within reach, and About and Contact pages give shoppers a direct support path.',
				'results'         => array(
					array( 'label' => 'Shopping experience', 'text' => 'Clearer product presentation: each product page answers what it is, what is in it and what it costs before the shopper reaches the cart.' ),
					array( 'label' => 'Mobile', 'text' => 'A mobile-first layout with search, account and cart in the header, so shoppers can browse and buy comfortably on a phone.' ),
					array( 'label' => 'Foundation', 'text' => 'A scalable WooCommerce foundation with categories and sale pricing that the client can extend with new products and promotions.' ),
				),
				'tech_stack'      => array( 'WordPress', 'WooCommerce', 'Elementor', 'PHP', 'CSS', 'Responsive design' ),
				'live_url'        => 'https://thedelightfulpantry.com.au/',
				'featured'        => false,
				'focal'           => '50% 30%',
				'card_tag'        => 'AU · Wellness',
				'card_cat'        => 'E-commerce',
				'card_meta'       => array( 'Australia' ),
				'card_title'      => 'The Delightful Pantry, botanical wellness store',
			),
		),
		array(
			'slug'       => 'dr-natesan-park-walkers-association-website',
			'title'      => 'Dr. Natesan Park Walkers Association, Chennai — community website',
			'excerpt'    => 'A warm, mobile-friendly one-page website for the walkers’ association at Dr. Natesan Park, T. Nagar, Chennai.',
			'work_type'  => 'web',
			'cover'      => 'dr-natesan-park-cover.webp',
			'cover_alt'  => 'Dr. Natesan Park Walkers Association website hero over a photo of the park entrance in T. Nagar, Chennai',
			'menu_order' => 9,
			'meta'       => array(
				'translation_key' => 'case:dr-natesan-park',
				'client'          => 'Dr. Natesan Park Walkers Association',
				'industry'        => 'Community',
				'location'        => 'Chennai, India',
				'duration'        => 'Ongoing',
				'challenge'       => 'The Dr. Natesan Park Walkers Association brings together residents who walk at the park in T. Nagar, Chennai. Its news, events and membership details were shared informally, which made them hard for new walkers and the wider neighbourhood to find. The association needed one place that presents it professionally, introduces the people behind it, records its community events and makes joining simple.',
				'solution'        => 'We built a responsive, mobile-first one-page website with a clear section structure: about the association, key figures, office bearers, members, an events archive (including Independence Day celebrations and a tree plantation drive), a photo gallery from the park and a membership subscription section. Navigation jumps straight to each section, the page loads quickly as lightweight static HTML, and descriptive titles and metadata help local searches find the association. New events and photos are added as self-contained sections, so the site is straightforward to update.',
				'results'         => array(
					array( 'label' => 'Online presence', 'text' => 'A clear, professional online home for the association and its community at Dr. Natesan Park.' ),
					array( 'label' => 'Access', 'text' => 'Events, office bearers and membership details in one place, easy for residents and new walkers to find on a phone.' ),
					array( 'label' => 'Maintainable', 'text' => 'A simple section-based structure that can be updated as new events and photos come in.' ),
				),
				'tech_stack'      => array( 'HTML', 'CSS', 'Bootstrap 5', 'JavaScript', 'Responsive design' ),
				'live_url'        => 'https://drnatesanpark.in/',
				'featured'        => false,
				'focal'           => '50% 40%',
				'card_tag'        => 'Community',
				'card_cat'        => 'Website',
				'card_meta'       => array( 'Chennai' ),
				'card_title'      => 'Dr. Natesan Park Walkers Association, community website',
			),
		),
		array(
			'slug'       => 'st-annes-church-rajakrishnapuram-website',
			'title'      => 'St. Anne’s Church, Rajakrishnapuram — bilingual parish community website',
			'excerpt'    => 'A bilingual Tamil and English website that gives a parish community, serving since 1910, one place for Mass times, live-streamed Masses, feasts, prayers and parish life.',
			'work_type'  => 'web',
			'cover'      => 'st-annes-rajakrishnapuram-cover.webp',
			'cover_alt'  => 'St. Anne’s Church, Rajakrishnapuram website home page in Tamil, with Mass times, live stream and feast buttons and the parish emblem',
			'menu_order' => 10,
			'meta'       => array(
				'translation_key' => 'case:st-annes-rajakrishnapuram',
				'client'          => 'St. Anne’s Church, Rajakrishnapuram (Diocese of Tuticorin)',
				'industry'        => 'Community · Parish',
				'location'        => 'Rajakrishnapuram, Kanyakumari, Tamil Nadu, India',
				'duration'        => 'Ongoing',
				'challenge'       => 'St. Anne’s Church in Rajakrishnapuram, in the Diocese of Tuticorin, has served its parish community since 1910. Its members include families in the village and parishioners living elsewhere in Tamil Nadu and beyond, who read in Tamil, English or both. Mass timings, live-streamed Masses, feast-day programmes, prayers and ways to support the parish needed one welcoming home that is easy to use on a phone, in either language, and that reflects the church’s place at the centre of community life.',
				'solution'        => 'We built a responsive, mobile-first parish website in Tamil and English, with a language switcher in the header and Tamil as the default. Clear navigation leads to worship and Mass timings, the live stream of Sunday and weekday morning Masses on the parish YouTube channel, feast days with the full programme, Catholic prayers and prayers to St. Anne, daily Mass readings, a Catholic Bible to read in Tamil and English, ministries, community life and a donation page to support the parish’s mission. Content is organised in self-contained pages and sections so parish updates are simple to make, with readable Tamil typography, descriptive page titles and metadata for search.',
				'results'         => array(
					array( 'label' => 'Bilingual presence', 'text' => 'A clear online home for the parish in both Tamil and English, welcoming to members and visitors alike.' ),
					array( 'label' => 'Access', 'text' => 'Mass timings, the live stream, feast programmes, prayers and readings are each a tap away on a phone.' ),
					array( 'label' => 'Maintainable', 'text' => 'A page-by-page structure that supports future parish updates, feasts and community announcements.' ),
				),
				'tech_stack'      => array( 'HTML', 'CSS', 'Bootstrap 5', 'JavaScript', 'Responsive design' ),
				'live_url'        => 'https://rajakai.com/',
				'featured'        => false,
				'focal'           => '50% 30%',
				'card_tag'        => 'Parish',
				'card_cat'        => 'Website',
				'card_meta'       => array( 'Kanyakumari' ),
				'card_title'      => 'St. Anne’s Church, bilingual parish website',
			),
		),
		array(
			'slug'       => 'lamviec360-brand-identity',
			'title'      => 'LàmViệc360, Vietnam — job portal brand identity & guidelines',
			'excerpt'    => 'A logo and a complete brand guideline for LàmViệc360, a Vietnamese job portal: one clear, consistent identity for every screen and document.',
			'work_type'  => 'branding',
			'cover'      => 'lamviec360/cover.webp',
			'cover_alt'  => 'LàmViệc360 logo in white on the brand blue, from the brand guidelines',
			'menu_order' => 11,
			'heading'    => 'The identity',
			'gallery'    => array( array( 'lamviec360/logo.webp', 'LàmViệc360 full-colour logo: blue and red wordmark with a four-arrow logomark' ), array( 'lamviec360/guideline-01.webp', 'Brand guidelines cover page' ), array( 'lamviec360/guideline-09.webp', 'Guideline page: the logomark of four coloured arrows' ), array( 'lamviec360/guideline-13.webp', 'Guideline page: logo on the primary blue' ), array( 'lamviec360/guideline-18.webp', 'Guideline page: approved logo backgrounds' ), array( 'lamviec360/guideline-21.webp', 'Guideline page: colour palette' ), array( 'lamviec360/guideline-23.webp', 'Guideline page: Be Vietnam Pro typeface' ), array( 'lamviec360/guideline-26.webp', 'Guideline page: brand pattern' ), array( 'lamviec360/guideline-30.webp', 'Guideline page: business card design' ) ),
			'meta'       => array(
				'translation_key' => 'case:lamviec360-brand',
				'client'          => 'LàmViệc360',
				'industry'        => 'Job portal · Branding',
				'location'        => 'Vietnam',
				'duration'        => 'Brand identity',
				'challenge'       => 'LàmViệc360 is a Vietnamese job portal connecting job seekers with employers. A new platform in a crowded market needs to look trustworthy from the first visit, and it needs to look the same everywhere: on the website, in the app, on social media and in printed documents. The brand needed a distinctive mark and a clear set of rules that designers, developers and partners could follow without guesswork.',
				'solution'        => 'We designed the LàmViệc360 logo: a wordmark in blue and red with a logomark of four coloured arrows turning in a circle, signalling continuous movement between people and opportunities. We then produced a 33-page brand guideline covering the brand overview (positioning, core values and tone of voice); logo construction, clear space, minimum sizes, approved backgrounds and misuse; the colour palette; typography built on Be Vietnam Pro; visual elements including a brand pattern and an icon set; corporate assets such as letterhead and business cards; and photography direction.',
				'results'         => array( array( 'label' => 'Recognisable mark', 'text' => 'A distinctive logo that works at every size, from an app icon to a printed letterhead.' ), array( 'label' => 'Consistency', 'text' => 'One reference document so every team and partner applies the brand the same way.' ), array( 'label' => 'Ready to scale', 'text' => 'Colour, type, pattern and icon rules ready for the website, app, marketing and corporate documents.' ) ),
				'tech_stack'      => array( 'Logo design', 'Brand guidelines', 'Colour palette', 'Typography', 'Brand pattern', 'Icon set', 'Corporate assets' ),
				'live_url'        => '',
				'featured'        => false,
				'focal'           => '50% 50%',
				'card_tag'        => 'Vietnam · Brand',
				'card_cat'        => 'Branding',
				'card_meta'       => array( 'Vietnam' ),
				'card_title'      => 'LàmViệc360, job portal brand identity',
			),
		),
		array(
			'slug'       => 'maria-beauty-care-brand-identity',
			'title'      => 'Maria Beauty Care, Nagercoil — salon logo & brand identity',
			'excerpt'    => 'An elegant logo family for a women’s beauty salon in Nagercoil, in colour, black, white and an embossed version for signage.',
			'work_type'  => 'branding',
			'cover'      => 'maria-brand/cover.webp',
			'cover_alt'  => 'Maria Beauty Care colour logo: a woman’s profile with flowing hair inside a circle, with leaves and a lotus',
			'menu_order' => 12,
			'heading'    => 'The logo family',
			'gallery'    => array( array( 'maria-brand/logo-color.webp', 'Maria Beauty Care logo in full colour, plum and rose with green leaves' ), array( 'maria-brand/logo-black.webp', 'Maria Beauty Care logo in black' ), array( 'maria-brand/logo-white.webp', 'Maria Beauty Care logo in white, for dark backgrounds' ), array( 'maria-brand/logo-shade.webp', 'Maria Beauty Care logo, embossed version for signage' ) ),
			'meta'       => array(
				'translation_key' => 'case:maria-beauty-care-brand',
				'client'          => 'Maria Beauty Care',
				'industry'        => 'Beauty salon · Branding',
				'location'        => 'Nagercoil, Tamil Nadu, India',
				'duration'        => 'Brand identity',
				'challenge'       => 'Maria Beauty Care is a women’s beauty salon in Nagercoil. A salon is chosen on trust and taste, so its name needs to feel caring, feminine and professional wherever clients see it: on the shop sign, on social media, on price cards and on the website. The salon needed a logo that carries that feeling and works across very different backgrounds and materials.',
				'solution'        => 'We designed the Maria Beauty Care logo: a woman’s profile with flowing hair inside a circle crowned with dots, framed by swirls and leaves, with a lotus beneath the name and the line “Your Trusted Beautician in Nagercoil”. We delivered it as a logo family so it reads well everywhere: a full-colour version in plum and rose with green leaves, a single-colour black version for print and stamps, a white version for dark backgrounds and photos, and an embossed version for signage and premium materials.',
				'results'         => array( array( 'label' => 'Recognisable identity', 'text' => 'A distinctive, feminine mark that reflects the care and quality the salon offers.' ), array( 'label' => 'Works everywhere', 'text' => 'Colour, black, white and embossed versions for signage, social media, print and the web.' ), array( 'label' => 'Connected brand', 'text' => 'The same identity carries through to the salon’s website and online booking.' ) ),
				'tech_stack'      => array( 'Logo design', 'Colour version', 'Black version', 'White version', 'Embossed version' ),
				'live_url'        => '',
				'featured'        => false,
				'focal'           => '50% 50%',
				'card_tag'        => 'Salon · Brand',
				'card_cat'        => 'Branding',
				'card_meta'       => array( 'Nagercoil' ),
				'card_title'      => 'Maria Beauty Care, salon logo & identity',
			),
		),
		array(
			'slug'       => 'the-delightful-pantry-brand-identity',
			'title'      => 'The Delightful Pantry, Australia — brand identity, print & merchandise',
			'excerpt'    => 'Logo, product brochure, feedback card, T-shirt graphics and a table banner for an Australian botanical syrup brand.',
			'work_type'  => 'branding',
			'cover'      => 'pantry-brand/cover.webp',
			'cover_alt'  => 'The Delightful Pantry table banner: Botanical Syrups, Crafted the Slow Way, with a Try a sample badge',
			'menu_order' => 13,
			'heading'    => 'Brand, print and merchandise',
			'gallery'    => array( array( 'pantry-brand/logo.webp', 'The Delightful Pantry badge logo with cinnamon, roots, herbs and a ribbon' ), array( 'pantry-brand/brochure-1.webp', 'Brochure page 1: which blend suits your palate' ), array( 'pantry-brand/brochure-2.webp', 'Brochure page 2: whole roots, spices and natural sweeteners' ), array( 'pantry-brand/brochure-3.webp', 'Brochure page 3: why we craft the slow way' ), array( 'pantry-brand/card.webp', 'Feedback card with a QR code: help us improve our botanical syrups' ), array( 'pantry-brand/t-shirt-front.webp', 'T-shirt front graphic: The Delightful Pantry script logo' ), array( 'pantry-brand/t-shirt-back.webp', 'T-shirt back graphic: Rooted in tradition. Crafted with intention.' ), array( 'pantry-brand/table-banner.webp', 'Table banner: Botanical Syrups, Crafted the Slow Way, Try a sample' ) ),
			'meta'       => array(
				'translation_key' => 'case:delightful-pantry-brand',
				'client'          => 'The Delightful Pantry',
				'industry'        => 'Botanical syrups · Branding',
				'location'        => 'Australia',
				'duration'        => 'Brand identity & print',
				'challenge'       => 'The Delightful Pantry makes small-batch botanical syrups, slow-simmered from whole roots, warming spices and honest ingredients. To introduce them to Australian shoppers at markets, tastings and online, the brand needed an identity with a handcrafted, traditional character, and printed pieces that explain each blend and invite people to try it and share feedback.',
				'solution'        => 'We created a badge logo built from the ingredients themselves (cinnamon, roots, herbs and dandelion inside a rustic frame), alongside the brand’s script wordmark. Around it we designed a three-page product brochure explaining the two blends, the whole-root, spice and natural-sweetener ingredients and the slow decoction method; a feedback card with a QR code inviting tasters to rate flavour and sweetness; front and back T-shirt graphics (“Rooted in tradition. Crafted with intention.”); and a wide table banner for tastings, “Botanical Syrups, Crafted the Slow Way”, with a “Try a sample” call to action.',
				'results'         => array( array( 'label' => 'One voice', 'text' => 'A warm, handcrafted identity that carries from the label to the stall to the online store.' ), array( 'label' => 'Explains the product', 'text' => 'The brochure tells shoppers what is in each blend and how it is made, in plain language.' ), array( 'label' => 'Ready for tastings', 'text' => 'Banner, T-shirts and feedback card give the team a complete kit for markets and sampling events.' ) ),
				'tech_stack'      => array( 'Logo design', 'Brochure', 'Feedback card', 'T-shirt graphics', 'Table banner' ),
				'live_url'        => 'https://thedelightfulpantry.com.au/',
				'featured'        => false,
				'focal'           => '50% 50%',
				'card_tag'        => 'AU · Brand',
				'card_cat'        => 'Branding',
				'card_meta'       => array( 'Australia' ),
				'card_title'      => 'The Delightful Pantry, brand & print',
			),
		),
		array(
			'slug'       => 'st-annes-church-rajakrishnapuram-logo',
			'title'      => 'St. Anne’s Church, Rajakrishnapuram — parish emblem',
			'excerpt'    => 'A devotional parish emblem for St. Anne’s Church, Rajakrishnapuram, used across the parish website and community materials.',
			'work_type'  => 'branding',
			'cover'      => 'st-annes-logo/cover.webp',
			'cover_alt'  => 'St. Anne’s Church emblem: St. Anne with the young Mary inside a gold and green circle with the parish name in Tamil',
			'menu_order' => 14,
			'heading'    => 'The emblem',
			'gallery'    => array( array( 'st-annes-logo/logo.webp', 'St. Anne’s Church, Rajakrishnapuram emblem' ) ),
			'meta'       => array(
				'translation_key' => 'case:st-annes-logo',
				'client'          => 'St. Anne’s Church, Rajakrishnapuram (Diocese of Tuticorin)',
				'industry'        => 'Parish · Branding',
				'location'        => 'Rajakrishnapuram, Kanyakumari, Tamil Nadu, India',
				'duration'        => 'Emblem',
				'challenge'       => 'St. Anne’s Church has been at the heart of Rajakrishnapuram since 1910. The parish needed an emblem that parishioners would recognise and feel connected to: one that honours its patroness, carries the parish name in Tamil, and works on the website, on feast-day materials and in print.',
				'solution'        => 'We designed a circular parish emblem showing St. Anne with the young Mary, crowned and set against a gold field of stars, framed by a deep green band carrying the church’s name and the village name in Tamil, with fleur-de-lis accents. The emblem leads the parish website and is ready for feast programmes, notices and other community materials.',
				'results'         => array( array( 'label' => 'Recognisable symbol', 'text' => 'A devotional emblem that honours the parish’s patroness and its long history.' ), array( 'label' => 'Bilingual community', 'text' => 'The parish and village names in Tamil, matching how the community speaks and reads.' ), array( 'label' => 'Used everywhere', 'text' => 'One mark for the website, feast materials and print, so the parish is recognised wherever it appears.' ) ),
				'tech_stack'      => array( 'Emblem design', 'Tamil lettering', 'Digital & print versions' ),
				'live_url'        => 'https://rajakai.com/',
				'featured'        => false,
				'focal'           => '50% 50%',
				'card_tag'        => 'Parish · Brand',
				'card_cat'        => 'Branding',
				'card_meta'       => array( 'Kanyakumari' ),
				'card_title'      => 'St. Anne’s Church, parish emblem',
			),
		),
		array(
			'slug'       => 'gvr-groups-smart-automation-poster',
			'title'      => 'GVR Groups, Chennai — smart automation poster',
			'excerpt'    => 'A poster for GVR Groups, a smart home automation and security company, showing its range of solutions in one picture.',
			'work_type'  => 'graphics',
			'cover'      => 'gvr-poster/cover.webp',
			'cover_alt'  => 'GVR Groups poster: an oval of smart home and security icons around the GVR Groups logo',
			'menu_order' => 15,
			'heading'    => 'The poster',
			'gallery'    => array( array( 'gvr-poster/poster.webp', 'GVR Groups poster: smart home and security icons arranged in an oval around the logo, Makes Life Easy' ) ),
			'meta'       => array(
				'translation_key' => 'case:gvr-groups-poster',
				'client'          => 'GVR Groups',
				'industry'        => 'Smart home automation & security · Graphics',
				'location'        => 'Chennai & Coimbatore, Tamil Nadu, India',
				'duration'        => 'Poster',
				'challenge'       => 'GVR Groups provides smart home automation, electronic security and related solutions for homes and offices in Chennai and Coimbatore. Its range is wide (lighting control, CCTV, video door phones, access control, sensors, gate automation, home theatre and more), which is hard to explain in a few words. The company needed a single visual that shows the breadth of what it does at a glance, for display and sharing.',
				'solution'        => 'We designed a tall-format poster that arranges the company’s solutions as a field of clean line icons inside an oval, from cameras, door phones and biometric locks to sensors, lighting, gates, home theatre and robotic cleaners, all orbiting the GVR Groups logo and its line “Makes Life Easy”. A single light-blue palette keeps the many icons calm and readable, and puts the brand at the centre.',
				'results'         => array( array( 'label' => 'At a glance', 'text' => 'The full range of solutions understood in one look, without a long list.' ), array( 'label' => 'On brand', 'text' => 'A clean, consistent icon style built around the GVR Groups logo and its promise.' ), array( 'label' => 'Flexible use', 'text' => 'A tall format suited to display, print and social sharing.' ) ),
				'tech_stack'      => array( 'Poster design', 'Icon illustration', 'Print & digital' ),
				'live_url'        => 'https://www.gvrgroups.in/',
				'featured'        => false,
				'focal'           => '50% 50%',
				'card_tag'        => 'Poster',
				'card_cat'        => 'Graphics',
				'card_meta'       => array( 'Chennai' ),
				'card_title'      => 'GVR Groups, smart automation poster',
			),
		),
		array(
			'slug'       => 'life-insurance-northern-ireland-landing-page',
			'title'      => 'Life Insurance NI, UK — lead-generation landing page',
			'excerpt'    => 'A conversion-focused WordPress landing page for a Northern Ireland life insurance adviser, built around a simple quote request.',
			'work_type'  => 'landing-pages',
			'cover'      => 'life-insurance-ni-cover.webp',
			'cover_alt'  => 'Life Insurance Northern Ireland landing page hero with a quote button and a Free quote bar',
			'menu_order' => 16,
			'heading'    => '',
			'gallery'    => array(  ),
			'meta'       => array(
				'translation_key' => 'case:life-insurance-ni',
				'client'          => 'Life Insurance Northern Ireland',
				'industry'        => 'Insurance · Landing page',
				'location'        => 'Northern Ireland, United Kingdom',
				'duration'        => 'Ongoing',
				'challenge'       => 'Life Insurance NI helps families and homeowners in Northern Ireland compare life insurance and get advice on the right cover. Most visitors arrive from search with one question (what will cover cost me?), so the page has to explain the service quickly, earn trust and make asking for a quote the obvious next step on any device.',
				'solution'        => 'We built a WordPress landing page with Elementor around a single action: getting a quote. The hero states the offer and leads to the quote request, and a “Free quote” bar stays on screen as visitors scroll. A three-step “How it works” section (fill out a simple form, compare providers and get a call, pick your cover) sets clear expectations, followed by why to choose the service, what cover can include, and FAQs. Supporting pages on cover and costs and a news section answer common questions and support search visibility.',
				'results'         => array( array( 'label' => 'Clear next step', 'text' => 'One obvious action, the quote request, on every screen and every device.' ), array( 'label' => 'Easy to understand', 'text' => 'A three-step explanation of the service that sets expectations before the visitor enquires.' ), array( 'label' => 'Built to grow', 'text' => 'A WordPress structure with guides and news that can keep adding answers to customer questions.' ) ),
				'tech_stack'      => array( 'WordPress', 'Elementor', 'Lead form', 'Responsive design' ),
				'live_url'        => 'https://lifeinsurancenorthernireland.co.uk/',
				'featured'        => false,
				'focal'           => '50% 30%',
				'card_tag'        => 'UK · Insurance',
				'card_cat'        => 'Landing page',
				'card_meta'       => array( 'Northern Ireland' ),
				'card_title'      => 'Life Insurance NI, lead-generation landing page',
			),
		),
		array(
			// Exists on the live site with placeholder text: fill it in (title, slug, cover and work type unchanged).
			'slug'      => 'devops-for-lamviec360-ai-job-seeker-platform',
			'update'    => true,
			'title'     => 'DevOps for LàmViệc360 – AI job seeker platform',
			'excerpt'   => 'Capacity planning, VPC infrastructure and a Jenkins CI/CD pipeline with a GitHub branching strategy for an AI-powered HR job platform.',
			'work_type' => 'devops',
			'meta'      => array(
				'client'     => 'LàmViệc360',
				'industry'   => 'HR · AI job platform',
				'location'   => 'Vietnam',
				'challenge'  => 'LàmViệc360 is an AI-powered HR job platform, built with a FastAPI backend and a React frontend. As development picked up, the backend needed a dependable way to build and deploy every change to the right environment without manual steps, on infrastructure sized for the platform’s load. That meant a CI/CD pipeline, built on Jenkins, with a clear branching strategy behind it.',
				'solution'   => 'Tresundios Software started with capacity planning for the FastAPI backend, sizing the infrastructure for the platform’s expected load, and then deployed that infrastructure on a VPC (virtual private cloud) provider. The core of the work was the CI/CD pipeline: Jenkins connected to GitHub, with a branching strategy that maps each branch to its environment, so changes are built and deployed to the right development environment automatically. We also advised the team on the setup as part of the engagement.',
				'results'    => array(
					array( 'label' => '60% efficiency', 'text' => 'Developer efficiency improved by about 60% once builds and deployments ran through the pipeline.' ),
					array( 'label' => 'Smooth environments', 'text' => 'A smooth development workflow, with each environment deployed from its own branch.' ),
					array( 'label' => 'Faster delivery', 'text' => 'Swifter development: changes reach a running environment without waiting on manual releases.' ),
				),
				'tech_stack' => array( 'Jenkins', 'GitHub', 'CI/CD', 'FastAPI', 'React', 'VPC' ),
				'services'   => array( 'DevOps', 'Consultation', 'Capacity planning', 'Infrastructure' ),
				'card_cat'   => 'DevOps',
				'card_tag'   => 'HR · AI',
				'card_meta'  => array( 'Vietnam' ),
			),
		),
	);
}

/**
 * The seven work types shown on /work/, with the intro each category page shows (term description).
 * A description is only written when the term has none, so edits made in wp-admin are kept.
 *
 * @return array<string, array{0:string,1:string}>
 */
function tresundios_work_types() {
	return array(
		'branding'      => array( 'Branding', 'Logos, brand guidelines, print and merchandise that help growing businesses look as credible as the biggest names in their market.' ),
		'devops'        => array( 'DevOps', 'Capacity planning, cloud infrastructure and CI/CD pipelines that let product teams build and deploy with confidence.' ),
		'e-commerce'    => array( 'E-commerce', 'Online stores on WooCommerce and other platforms that make products easy to understand and simple to buy on any phone.' ),
		'graphics'      => array( 'Graphics', 'Posters and print graphics that explain a business and its range at a glance.' ),
		'landing-pages' => array( 'Landing pages', 'Focused pages built around one action, such as a quote request, for visitors arriving from search and ads.' ),
		'mobile-app'    => array( 'Mobile app', 'Flutter apps for iOS and Android, from community challenges with live leaderboards to customer-facing tools.' ),
		'web'           => array( 'Web', 'Websites and web platforms for salons, nonprofits, education consultancies, parishes, community groups and B2B companies.' ),
	);
}

/**
 * Create any missing case studies with their meta, work type and cover image.
 *
 * @return string[] Lines describing what happened.
 */
function tresundios_seed_case_studies_2026_11() {
	if ( ! post_type_exists( 'case_study' ) ) {
		return array( 'Skipped: the case_study post type is not registered (tresundios-core missing).' );
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	// The seven work types: create any that are missing and give empty ones their intro.
	foreach ( tresundios_work_types() as $slug => $wt ) {
		$term = get_term_by( 'slug', $slug, 'work_type' );
		if ( ! $term ) {
			wp_insert_term( $wt[0], 'work_type', array( 'slug' => $slug, 'description' => $wt[1] ) );
		} elseif ( '' === trim( $term->description ) ) {
			wp_update_term( $term->term_id, 'work_type', array( 'description' => $wt[1] ) );
		}
	}

	$log = array();
	foreach ( tresundios_seed_case_studies_2026_11_data() as $c ) {
		$existing = get_page_by_path( $c['slug'], OBJECT, 'case_study' );
		if ( $existing && ! empty( $c['update'] ) ) {
			// Fill in an existing case study: text fields only; title, slug, cover and work type stay as they are.
			wp_update_post( array( 'ID' => $existing->ID, 'post_excerpt' => $c['excerpt'] ) );
			foreach ( $c['meta'] as $key => $value ) {
				update_post_meta( $existing->ID, $key, $value );
			}
			$log[] = 'Updated: ' . $existing->post_title;
			continue;
		}
		if ( $existing ) {
			$log[] = 'Already there: ' . $c['title'];
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'case_study',
				'post_status'  => 'publish',
				'post_name'    => $c['slug'],
				'post_title'   => $c['title'],
				'post_excerpt' => $c['excerpt'],
				'menu_order'   => $c['menu_order'],
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$log[] = 'Could not create ' . $c['title'] . ': ' . $id->get_error_message();
			continue;
		}
		foreach ( $c['meta'] as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		if ( ! term_exists( $c['work_type'], 'work_type' ) ) {
			wp_insert_term( ucwords( str_replace( '-', ' ', $c['work_type'] ) ), 'work_type', array( 'slug' => $c['work_type'] ) );
		}
		wp_set_object_terms( $id, $c['work_type'], 'work_type' );

		if ( empty( $c['cover'] ) ) {
			$log[] = 'Created: ' . $c['title'] . ' (no cover)';
			continue;
		}
		// Cover: sideload a copy of the theme file into the media library.
		$tmp = wp_tempnam( $c['cover'] );
		copy( get_theme_file_path( 'assets/img/case-studies/' . $c['cover'] ), $tmp );
		$att = media_handle_sideload( array( 'name' => $c['cover'], 'tmp_name' => $tmp ), $id, $c['title'] );
		if ( is_wp_error( $att ) ) {
			$log[] = 'Created ' . $c['title'] . ' (cover failed: ' . $att->get_error_message() . ')';
			continue;
		}
		update_post_meta( $att, '_wp_attachment_image_alt', $c['cover_alt'] );
		set_post_thumbnail( $id, $att );

		// Gallery of the delivered work, saved as editable blocks in the case study content.
		if ( ! empty( $c['gallery'] ) ) {
			$images = '';
			foreach ( $c['gallery'] as $item ) {
				$tmp = wp_tempnam( basename( $item[0] ) );
				copy( get_theme_file_path( 'assets/img/case-studies/' . $item[0] ), $tmp );
				$gid = media_handle_sideload( array( 'name' => sanitize_file_name( $c['slug'] . '-' . basename( $item[0] ) ), 'tmp_name' => $tmp ), $id, $item[1] );
				if ( is_wp_error( $gid ) ) {
					continue;
				}
				update_post_meta( $gid, '_wp_attachment_image_alt', $item[1] );
				$src     = wp_get_attachment_image_url( $gid, 'large' );
				$images .= '<!-- wp:image {"id":' . (int) $gid . ',"sizeSlug":"large","linkDestination":"media"} -->' . "\n"
					. '<figure class="wp-block-image size-large"><a href="' . esc_url( wp_get_attachment_url( $gid ) ) . '"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $item[1] ) . '" class="wp-image-' . (int) $gid . '"/></a></figure>' . "\n"
					. '<!-- /wp:image -->' . "\n";
			}
			$content  = '<!-- wp:heading {"className":"cs-gallery-title"} -->' . "\n" . '<h2 class="wp-block-heading cs-gallery-title">' . esc_html( $c['heading'] ) . '</h2>' . "\n" . '<!-- /wp:heading -->' . "\n\n";
			$content .= '<!-- wp:gallery {"linkTo":"media","className":"cs-gallery","imageCrop":false} -->' . "\n" . '<figure class="wp-block-gallery has-nested-images columns-default cs-gallery">' . "\n" . $images . '</figure>' . "\n" . '<!-- /wp:gallery -->';
			wp_update_post( array( 'ID' => $id, 'post_content' => $content ) );
		}
		$log[] = 'Created: ' . $c['title'];
	}
	return $log;
}

add_action(
	'admin_init',
	static function () {
		if ( TRESUNDIOS_SEED_VERSION === get_option( 'tresundios_seed_case_studies_2026_11' ) || ! current_user_can( 'manage_options' ) || wp_doing_ajax() ) {
			return;
		}
		$log = tresundios_seed_case_studies_2026_11();
		update_option( 'tresundios_seed_case_studies_2026_11', TRESUNDIOS_SEED_VERSION, false );
		set_transient( 'tresundios_seed_notice', $log, HOUR_IN_SECONDS );
	}
);

/**
 * Tools → Add case studies: shows whether the two case studies exist and a button to add any that are missing.
 */
add_action(
	'admin_menu',
	static function () {
		add_management_page(
			__( 'Add case studies', 'tresundios' ),
			__( 'Add case studies', 'tresundios' ),
			'manage_options',
			'tresundios-seed',
			static function () {
				$log = array();
				if ( isset( $_POST['tresundios_seed_run'] ) && check_admin_referer( 'tresundios_seed_run' ) ) {
					$log = tresundios_seed_case_studies_2026_11();
					update_option( 'tresundios_seed_case_studies_2026_11', TRESUNDIOS_SEED_VERSION, false );
				}
				echo '<div class="wrap"><h1>' . esc_html__( 'Add case studies', 'tresundios' ) . '</h1>';
				if ( $log ) {
					echo '<div class="notice notice-success"><ul>';
					foreach ( $log as $line ) {
						echo '<li>' . esc_html( $line ) . '</li>';
					}
					echo '</ul></div>';
				}
				echo '<table class="widefat striped" style="max-width:720px"><tbody>';
				foreach ( tresundios_seed_case_studies_2026_11_data() as $c ) {
					$p = get_page_by_path( $c['slug'], OBJECT, 'case_study' );
					echo '<tr><td>' . esc_html( $c['title'] ) . '</td><td>' . ( $p
						? '<a href="' . esc_url( get_permalink( $p ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Added — view', 'tresundios' ) . '</a>'
						: esc_html__( 'Not added yet', 'tresundios' ) ) . '</td></tr>';
				}
				echo '</tbody></table><form method="post" style="margin-top:16px">';
				wp_nonce_field( 'tresundios_seed_run' );
				submit_button( __( 'Add missing case studies', 'tresundios' ), 'primary', 'tresundios_seed_run', false );
				echo '</form><p class="description">' . esc_html__( 'Safe to click more than once: case studies that already exist are skipped.', 'tresundios' ) . '</p></div>';
			}
		);
	}
);

add_action(
	'admin_notices',
	static function () {
		$log = get_transient( 'tresundios_seed_notice' );
		if ( ! $log ) {
			return;
		}
		delete_transient( 'tresundios_seed_notice' );
		echo '<div class="notice notice-success is-dismissible"><p><strong>' . esc_html__( 'Tresundios: case studies added', 'tresundios' ) . '</strong></p><ul>';
		foreach ( (array) $log as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul></div>';
	}
);
