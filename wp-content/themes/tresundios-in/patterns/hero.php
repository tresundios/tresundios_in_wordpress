<?php
/**
 * Title: Hero — Ledger reel
 * Slug: tresundios/hero
 * Categories: tresundios
 * Description: Home hero: promise, consultation CTA, contact options and a 60-second motion piece. A ledger page turns through five real client case studies, showing brand first, then visibility, then a quoted outcome, each linking to its case study. Motion: assets/js/hero-ledger.js.
 *
 * Truth rule: every line in the reel comes from the client's case study (deliverables and a quoted result); no invented messages or figures.
 * Verified facts only in the copy (registration, dates, published prices, scope).
 *
 * @package Tresundios\Theme\In
 */

defined( 'ABSPATH' ) || exit;

// Real accounts from the case studies (brand first, then visibility, then a quoted outcome).
// Each: tab, name, place, logo (theme image) or monogram, steps, identity chip, rollout rows, outcome, case study slug.
$lg_accounts = array(
	array(
		'tab'      => 'Salon',
		'name'     => 'Maria Beauty Care',
		'place'    => 'Women’s beauty salon, Nagercoil',
		'logo'     => 'case-studies/maria-brand/logo-color.webp',
		'steps'    => array( 'Salon identity', 'Visibility', 'Outcome' ),
		'chip'     => '4 logo versions',
		'rows'     => array( array( 'page', 'Custom WordPress website', 'Live' ), array( 'pin', 'Online appointment booking', 'Live' ), array( 'reel', 'Portfolio gallery', 'Live' ) ),
		'outcome'  => 'An elegant, mobile-friendly design that reinforces the salon’s premium positioning.',
		'slug'     => 'maria-beauty-care-portfolio',
	),
	array(
		'tab'      => 'Food & retail',
		'name'     => 'The Delightful Pantry',
		'place'    => 'Botanical syrups, Australia',
		'logo'     => 'case-studies/pantry-brand/logo.webp',
		'steps'    => array( 'Brand & print', 'Visibility', 'Outcome' ),
		'chip'     => 'Logo · brochure · merch',
		'rows'     => array( array( 'page', 'WooCommerce online store', 'Live' ), array( 'search', 'Product pages & sale pricing', 'Live' ), array( 'ad', 'Tasting banner & feedback card', 'Printed' ) ),
		'outcome'  => 'Clearer product presentation: each product page answers what it is, what is in it and what it costs.',
		'slug'     => 'the-delightful-pantry-brand-identity',
	),
	array(
		'tab'      => 'Parish',
		'name'     => 'St. Anne’s Church',
		'place'    => 'Rajakrishnapuram, since 1910',
		'logo'     => 'case-studies/st-annes-logo/logo.webp',
		'steps'    => array( 'Parish emblem', 'Visibility', 'Outcome' ),
		'chip'     => 'Emblem in Tamil',
		'rows'     => array( array( 'page', 'Tamil & English website', 'Live' ), array( 'reel', 'Mass live stream', 'Linked' ), array( 'pin', 'Feasts, prayers & readings', 'Live' ) ),
		'outcome'  => 'Mass timings, the live stream, feast programmes, prayers and readings are each a tap away on a phone.',
		'slug'     => 'st-annes-church-rajakrishnapuram-website',
	),
	array(
		'tab'      => 'Job portal',
		'name'     => 'LàmViệc360',
		'place'    => 'Job portal, Vietnam',
		'logo'     => 'case-studies/lamviec360/logo.webp',
		'steps'    => array( 'Brand identity', 'Rollout', 'Outcome' ),
		'chip'     => 'Logo + 33-page guide',
		'rows'     => array( array( 'page', 'Brand guidelines', '33 pages' ), array( 'search', 'Colour, type & icon system', 'Delivered' ), array( 'ad', 'Letterhead & business cards', 'Delivered' ) ),
		'outcome'  => 'One reference document so every team and partner applies the brand the same way.',
		'slug'     => 'lamviec360-brand-identity',
	),
	array(
		'tab'      => 'Healthcare',
		'name'     => 'RoboMed Innovations',
		'place'    => 'Medical devices, B2B healthcare',
		'monogram' => 'RM',
		'steps'    => array( 'Visual identity', 'Visibility', 'Outcome' ),
		'chip'     => 'Clinical visual style',
		'rows'     => array( array( 'page', 'Redesigned website', 'Live' ), array( 'search', 'Device portfolio pages', 'Live' ), array( 'reel', 'Professional product photography', 'Live' ) ),
		'outcome'  => 'A modern, responsive design lifts trust and user experience for B2B clients.',
		'slug'     => 'robomed-innovations-website-redesign',
	),
);

$lg_icons = array(
	'pin'    => '<path d="M8 14s5-4.2 5-8A5 5 0 0 0 3 6c0 3.8 5 8 5 8z"/><circle cx="8" cy="6" r="1.8"/>',
	'reel'   => '<rect x="2" y="2" width="12" height="12" rx="2"/><path d="M6.5 5.5v5l4-2.5z"/>',
	'search' => '<circle cx="7" cy="7" r="4.5"/><path d="M10.5 10.5L14 14"/>',
	'page'   => '<rect x="3" y="2" width="10" height="12" rx="1"/><path d="M5.5 5.5h5M5.5 8h5M5.5 10.5h3"/>',
	'ad'     => '<path d="M2 6v4h3l5 3V3L5 6z"/><path d="M12.5 6.5c.7.8.7 2.2 0 3"/>',
);
?>
<!-- wp:html -->
<section class="lg-hero container" data-lg-hero aria-labelledby="lg-title">
	<div class="lg-copy">
		<h1 id="lg-title" class="lg-title">Small business. <span class="lg-accent">Big-brand presence.</span></h1>
		<p class="lg-sub">Branding first, then the digital marketing that gets it seen—websites, ads, content and apps for growing clinics, schools, builders and other Indian businesses, from one Chennai studio.</p>
		<div class="wp-block-buttons lg-actions">
			<div class="wp-block-button has-arrow"><a class="wp-block-button__link wp-element-button"<?php echo tresundios_booking_attrs( 'hero' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>>Book a free consultation<span class="visually-hidden"> (opens booking calendar)</span></a></div>
			<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/work/' ) ); ?>">See our work</a></div>
		</div>
		<?php tresundios_lead_buttons( 'hero' ); ?>
		<p class="lg-facts">Chennai-based · DPIIT-recognised startup · Websites from ₹34,999 excl. GST</p>
	</div>

	<figure class="lg-reel" data-lg-reel>
		<div class="lg-shapes" aria-hidden="true">
			<svg class="lg-ring" viewBox="0 0 200 200" data-lg-shape="ring"><circle cx="100" cy="100" r="96"/></svg>
			<i class="lg-dot" data-lg-shape="dot"></i>
			<i class="lg-square" data-lg-shape="square"></i>
			<svg class="lg-tri" viewBox="0 0 40 40" data-lg-shape="tri"><path d="M20 5l16 28H4z"/></svg>
		</div>
		<div class="lg-ledger lg-pages" data-lg-ledger>
			<?php
			foreach ( $lg_accounts as $i => $a ) :
				$lg_case = get_page_by_path( $a['slug'], OBJECT, 'case_study' );
				$lg_link = $lg_case ? get_permalink( $lg_case ) : home_url( '/work/' );
				?>
				<article class="lg-page<?php echo 0 === $i ? ' is-active' : ''; ?>" data-lg-page="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( sprintf( 'Case study: %s', $a['name'] ) ); ?>">
					<div class="lg-head" data-lg-part="head">
						<span><img class="lg-stamp" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/brand-icon/emblem-charcoal.webp' ) ); ?>" alt="" width="18" height="18">Client 0<?php echo (int) $i + 1; ?> · <?php echo esc_html( $a['tab'] ); ?></span>
						<span>Case study</span>
					</div>

					<div class="lg-block">
						<span class="lg-step" data-lg-part="label"><?php echo esc_html( $a['steps'][0] ); ?></span>
						<div class="lg-brand">
							<span class="lg-mark-wrap<?php echo empty( $a['logo'] ) ? ' is-mono' : ''; ?>" data-lg-part="tile">
								<?php if ( ! empty( $a['logo'] ) ) : ?>
									<img class="lg-logo" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/' . $a['logo'] ) ); ?>" alt="<?php echo esc_attr( $a['name'] . ' logo' ); ?>" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>" decoding="async">
								<?php else : ?>
									<span class="lg-mono" aria-hidden="true"><?php echo esc_html( $a['monogram'] ); ?></span>
								<?php endif; ?>
								<i class="lg-spark lg-spark-c" data-lg-part="spark" aria-hidden="true"></i><i class="lg-spark lg-spark-s" data-lg-part="spark" aria-hidden="true"></i><i class="lg-spark lg-spark-p" data-lg-part="spark" aria-hidden="true"></i>
							</span>
							<div class="lg-brand-text">
								<b data-lg-part="name"><?php echo esc_html( $a['name'] ); ?></b>
								<span data-lg-part="tagline"><?php echo esc_html( $a['place'] ); ?></span>
							</div>
							<div class="lg-kit"><span class="lg-chip" data-lg-part="swatch"><?php echo esc_html( $a['chip'] ); ?></span></div>
						</div>
					</div>

					<div class="lg-block">
						<span class="lg-step" data-lg-part="label"><?php echo esc_html( $a['steps'][1] ); ?></span>
						<ul class="lg-channels">
							<?php foreach ( $a['rows'] as $row ) : ?>
								<li data-lg-part="channel">
									<svg class="lg-ic" viewBox="0 0 16 16" aria-hidden="true"><?php echo $lg_icons[ $row[0] ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></svg>
									<span><?php echo esc_html( $row[1] ); ?></span>
									<em data-lg-part="status"><?php echo esc_html( $row[2] ); ?></em>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<div class="lg-block">
						<span class="lg-step" data-lg-part="label"><?php echo esc_html( $a['steps'][2] ); ?></span>
						<p class="lg-outcome" data-lg-part="msg"><?php echo esc_html( $a['outcome'] ); ?></p>
					</div>

					<div class="lg-total" data-lg-part="total">
						<span><?php echo esc_html( $a['name'] ); ?></span>
						<a class="lg-free" href="<?php echo esc_url( $lg_link ); ?>" data-track="case_study_click" data-track-location="hero-reel">Read the case study<span aria-hidden="true"> →</span></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="lg-controls" data-lg-controls hidden>
			<div class="lg-tabs" role="group" aria-label="Client case studies">
				<?php foreach ( $lg_accounts as $i => $a ) : ?>
					<button type="button" class="lg-tab" data-lg-go="<?php echo (int) $i; ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>">
						<span><?php echo esc_html( $a['tab'] ); ?></span><i class="lg-progress" aria-hidden="true"></i>
					</button>
				<?php endforeach; ?>
			</div>
			<button type="button" class="lg-pause" data-lg-pause aria-pressed="false" aria-label="Pause animation">
				<svg viewBox="0 0 16 16" aria-hidden="true"><path class="lg-pause-ic" d="M5 3v10M11 3v10"/><path class="lg-play-ic" d="M5 3l8 5-8 5z"/></svg>
			</button>
		</div>
	</figure>
</section>
<!-- /wp:html -->
