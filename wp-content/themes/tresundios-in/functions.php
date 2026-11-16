<?php
/**
 * Tresundios India theme setup.
 *
 * @package Tresundios\Theme\In
 */

defined( 'ABSPATH' ) || exit;

define( 'TRESUNDIOS_THEME_VERSION', wp_get_theme()->get( 'Version' ) );

require_once __DIR__ . '/inc/content.php';
require_once __DIR__ . '/inc/seed-case-studies.php';

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		remove_theme_support( 'core-block-patterns' );
		add_editor_style( array( 'assets/css/base.css', 'assets/css/site.css', 'assets/css/products.css', 'assets/css/immersive.css', 'assets/css/ledger.css', 'assets/css/hero-ledger.css' ) );
		add_post_type_support( 'page', 'excerpt' );
	}
);

add_action(
	'init',
	static function () {
		register_block_pattern_category( 'tresundios', array( 'label' => __( 'Tresundios', 'tresundios' ) ) );
		register_block_style(
			'core/button',
			array(
				'name'  => 'ghost',
				'label' => __( 'Ghost', 'tresundios' ),
			)
		);
		register_block_style(
			'core/list',
			array(
				'name'  => 'checks',
				'label' => __( 'Checks', 'tresundios' ),
			)
		);
	}
);

/**
 * Contact email addresses: navis@tresundios.com is primary, navis@tresundios.in secondary.
 * The secondary falls back to the saved Settings → Tresundios address, so a later change there still shows.
 *
 * @return array{primary:string,secondary:string}
 */
function tresundios_emails() {
	$primary   = (string) apply_filters( 'tresundios_primary_email', 'navis@tresundios.com' );
	$saved     = function_exists( 'tresundios_get' ) ? (string) tresundios_get( 'contact_email' ) : '';
	$secondary = (string) apply_filters( 'tresundios_secondary_email', $saved && strcasecmp( $saved, $primary ) ? $saved : 'navis@tresundios.in' );
	return array(
		'primary'   => $primary,
		'secondary' => strcasecmp( $secondary, $primary ) ? $secondary : '',
	);
}

/**
 * Free consultation booking (Google Calendar appointment page, meets on Google Meet).
 * Public link: the short calendar link. Embed link: the saved `booking_url` setting (same schedule,
 * `gv=true` form) so site.js can show the calendar in a dialog; Google blocks framing the short link.
 *
 * @return array{url:string,embed:string}
 */
function tresundios_booking() {
	$embed = function_exists( 'tresundios_get' ) ? (string) tresundios_get( 'booking_url' ) : '';
	return array(
		'url'   => (string) apply_filters( 'tresundios_booking_link', 'https://calendar.app.google/QVEPY84z4yXZEAEj6' ),
		'embed' => false !== strpos( $embed, 'gv=true' ) ? $embed : '',
	);
}

/**
 * Attributes for a booking link: opens the calendar in a new tab, or in the booking dialog when JS can embed it.
 *
 * @param string $location data-track-location value.
 * @return string Escaped attribute string (starts with a space).
 */
function tresundios_booking_attrs( $location = 'site' ) {
	$b = tresundios_booking();
	return sprintf(
		' href="%1$s" target="_blank" rel="noopener" data-book-call%2$s data-track="book_call" data-track-location="%3$s"',
		esc_url( $b['url'] ),
		$b['embed'] ? ' data-embed="' . esc_url( $b['embed'] ) . '"' : '',
		esc_attr( $location )
	);
}

/**
 * WhatsApp / email / phone links built from the site settings (Settings → Tresundios), so the
 * numbers live in one place. Used by the lead-buttons, audit-cta and package patterns.
 *
 * @param string $context Short label added to the WhatsApp message and data-track-location (e.g. "hero").
 * @return array<string, array<string, string>>
 */
function tresundios_lead_links( $context = 'site' ) {
	$s     = function_exists( 'tresundios_settings' ) ? tresundios_settings() : array();
	$wa    = preg_replace( '/\D/', '', isset( $s['whatsapp'] ) ? $s['whatsapp'] : '' );
	$tel   = preg_replace( '/[^\d+]/', '', isset( $s['phone'] ) ? $s['phone'] : '' );
	$email = tresundios_emails()['primary'];
	$msg   = rawurlencode( __( 'Hi Tresundios, I would like a free website & growth audit.', 'tresundios' ) );
	return array(
		'whatsapp' => array(
			'label' => __( 'WhatsApp us', 'tresundios' ),
			'url'   => $wa ? 'https://wa.me/' . $wa . '?text=' . $msg : '',
		),
		'email'    => array(
			'label' => __( 'Email us', 'tresundios' ),
			'url'   => $email ? 'mailto:' . $email . '?subject=' . rawurlencode( __( 'Free website & growth audit', 'tresundios' ) ) : '',
		),
		'phone'    => array(
			'label' => __( 'Call us', 'tresundios' ),
			'url'   => $tel ? 'tel:' . $tel : '',
		),
	);
}

/**
 * Echo the WhatsApp / email / phone button row. Each link carries data-track="lead_click",
 * data-channel and data-track-location for GA4 (see docs/ANALYTICS.md). No tracking code here.
 *
 * @param string $context Where the row sits (hero, audit, package-launch …).
 */
function tresundios_lead_buttons( $context = 'site' ) {
	echo '<div class="lead-btns" role="group" aria-label="' . esc_attr__( 'Contact options', 'tresundios' ) . '"><span class="lead-label">' . esc_html__( 'Or reach us:', 'tresundios' ) . '</span>';
	// The hero's primary button already books the call; elsewhere the meeting link leads the row.
	if ( 'hero' !== $context ) {
		printf(
		'<a class="btn-tr btn-tr-ghost lead-btn lead-meet"%1$s>%2$s<span class="visually-hidden"> %3$s</span></a>',
		tresundios_booking_attrs( $context ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
		esc_html__( 'Book a Google Meet', 'tresundios' ),
		esc_html__( '(opens booking calendar)', 'tresundios' )
		);
	}
	foreach ( tresundios_lead_links( $context ) as $channel => $l ) {
		if ( ! $l['url'] ) {
			continue;
		}
		$ext = 'whatsapp' === $channel ? ' target="_blank" rel="noopener"' : '';
		printf(
			'<a class="btn-tr btn-tr-ghost lead-btn lead-%1$s" href="%2$s"%3$s data-track="lead_click" data-channel="%1$s" data-track-location="%4$s">%5$s%6$s</a>',
			esc_attr( $channel ),
			esc_url( $l['url'], array( 'https', 'mailto', 'tel' ) ),
			$ext, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static.
			esc_attr( $context ),
			esc_html( $l['label'] ),
			$ext ? '<span class="visually-hidden"> ' . esc_html__( '(opens WhatsApp)', 'tresundios' ) . '</span>' : ''
		);
	}
	echo '</div>';
}

/**
 * Styles on every page; scripts only where they are used (all deferred, no jQuery).
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$v = TRESUNDIOS_THEME_VERSION;
		// One minified stylesheet in production (npm run build); the two source files while developing.
		if ( 'local' !== wp_get_environment_type() && file_exists( get_theme_file_path( 'assets/css/site.min.css' ) ) ) {
			wp_enqueue_style( 'tresundios-site', get_theme_file_uri( 'assets/css/site.min.css' ), array(), $v . '.' . filemtime( get_theme_file_path( 'assets/css/site.min.css' ) ) );
		} else {
			wp_enqueue_style( 'tresundios-base', get_theme_file_uri( 'assets/css/base.css' ), array(), $v );
			wp_enqueue_style( 'tresundios-site', get_theme_file_uri( 'assets/css/site.css' ), array( 'tresundios-base' ), $v );
		}

		// Products styles: small, separate file so the prebuilt site.min.css does not need a rebuild.
		wp_enqueue_style( 'tresundios-products', get_theme_file_uri( 'assets/css/products.css' ), array( 'tresundios-site' ), $v . '.' . filemtime( get_theme_file_path( 'assets/css/products.css' ) ) );

		$defer = array(
			'strategy'  => 'defer',
			'in_footer' => true,
		);
		wp_enqueue_script( 'tresundios-site', get_theme_file_uri( 'assets/js/site.js' ), array(), $v, $defer );
		wp_add_inline_script( 'tresundios-site', 'window.tresundiosEmblem=' . wp_json_encode( get_theme_file_uri( 'assets/img/brand-icon/emblem-red.webp' ) ) . ';', 'before' );
		// 2026 "3D & immersive" layer: CSS 3D + a small script, no WebGL library. Off under prefers-reduced-motion.
		wp_enqueue_style( 'tresundios-immersive', get_theme_file_uri( 'assets/css/immersive.css' ), array( 'tresundios-products' ), $v . '.' . filemtime( get_theme_file_path( 'assets/css/immersive.css' ) ) );
		// Ledger design system: loads last and owns the visual layer (site.css keeps layout).
		wp_enqueue_style( 'tresundios-ledger', get_theme_file_uri( 'assets/css/ledger.css' ), array( 'tresundios-immersive' ), $v . '.' . filemtime( get_theme_file_path( 'assets/css/ledger.css' ) ) );
		// Home hero: the ledger is written once on load (GSAP, self-hosted). No scroll-linked motion anywhere.
		if ( is_front_page() ) {
			wp_enqueue_style( 'tresundios-hero', get_theme_file_uri( 'assets/css/hero-ledger.css' ), array( 'tresundios-ledger' ), $v . '.' . filemtime( get_theme_file_path( 'assets/css/hero-ledger.css' ) ) );
			wp_enqueue_script( 'gsap', get_theme_file_uri( 'assets/js/vendor/gsap.min.js' ), array(), '3.13.0', $defer );
			wp_enqueue_script( 'tresundios-hero', get_theme_file_uri( 'assets/js/hero-ledger.js' ), array( 'gsap' ), $v . '.' . filemtime( get_theme_file_path( 'assets/js/hero-ledger.js' ) ), $defer );
		}
		if ( is_front_page() || is_post_type_archive( 'case_study' ) ) {
			wp_enqueue_script( 'tresundios-work', get_theme_file_uri( 'assets/js/work.js' ), array(), $v, $defer );
		}
	}
);

/**
 * Preload only the two fonts used above the fold.
 */
add_action(
	'wp_head',
	static function () {
		foreach ( array( 'sora', 'archivo' ) as $font ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( get_theme_file_uri( 'assets/fonts/' . $font . '.woff2' ) )
			);
		}
	},
	1
);

/**
 * Front page: hide the hero's animated parts until hero-ledger.js has set their start state, so
 * there is no flash of the final layout. Skipped under reduced motion; a timeout reveals
 * everything if the script never runs.
 */
add_action(
	'wp_head',
	static function () {
		if ( ! is_front_page() ) {
			return;
		}
		echo "<script>(function(d){if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;d.classList.add('lg-intro');setTimeout(function(){d.classList.remove('lg-intro')},2500)})(document.documentElement);</script>\n";
	},
	2
);

/**
 * Any booking link rendered from the saved calendar URL (e.g. the `#book-a-call` placeholder in the
 * editor, handled by tresundios-core) uses the new public link and keeps the saved URL for the dialog.
 */
add_filter(
	'render_block',
	static function ( $html ) {
		$b = tresundios_booking();
		if ( ! $b['embed'] || false === strpos( $html, 'data-book-call' ) ) {
			return $html;
		}
		return str_replace( 'href="' . esc_url( $b['embed'] ) . '"', 'href="' . esc_url( $b['url'] ) . '" data-embed="' . esc_url( $b['embed'] ) . '"', $html );
	},
	20
);

/**
 * Work: only the seven work types are public. Any other (empty) work-type page redirects to /work/.
 */
add_action(
	'template_redirect',
	static function () {
		if ( ! is_tax( 'work_type' ) || ! function_exists( 'tresundios_work_types' ) ) {
			return;
		}
		$term = get_queried_object();
		if ( $term && ! isset( tresundios_work_types()[ $term->slug ] ) && 0 === (int) $term->count ) {
			wp_safe_redirect( home_url( '/work/' ), 301 );
			exit;
		}
	}
);

/**
 * Work page meta description (Rank Math falls back to "Case studies Archive" otherwise);
 * work-type pages use their category intro.
 */
add_filter(
	'rank_math/frontend/description',
	static function ( $desc ) {
		if ( is_post_type_archive( 'case_study' ) ) {
			return 'Case studies from Tresundios: branding, websites, e-commerce, landing pages, apps, DevOps and graphics for businesses in India, the UK, Australia, Vietnam, Kuwait and the Netherlands.';
		}
		if ( is_tax( 'work_type' ) ) {
			$term = get_queried_object();
			return $term && $term->description ? wp_strip_all_tags( $term->description ) : $desc;
		}
		return $desc;
	}
);

/**
 * Favicon from the theme when no Site Icon is set.
 */
add_action(
	'wp_head',
	static function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" type="image/png" sizes="48x48" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/brand-icon/favicon-48.png' ) ) );
			printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/brand-icon/apple-touch-icon.png' ) ) );
		}
		echo '<meta name="theme-color" content="#FEFEFD">' . "\n";
	}
);

/**
 * Homepage (2026 restructure) without editing the stored page: the front page only holds
 * pattern references, so on the front page only we
 *  - drop the DentalPin teaser (DentalPin stays reachable from the footer),
 *  - show the Packages teaser instead of the full pricing table (/pricing/ keeps the table).
 */
add_filter(
	'render_block_core/pattern',
	static function ( $html, $block ) {
		if ( ! is_front_page() ) {
			return $html;
		}
		$slug = $block['attrs']['slug'] ?? '';
		if ( 'tresundios/home-product-teaser' === $slug && ! apply_filters( 'tresundios_home_product_teaser', false ) ) {
			return '';
		}
		if ( 'tresundios/pricing' === $slug ) {
			return do_blocks( '<!-- wp:pattern {"slug":"tresundios/packages-home"} /-->' );
		}
		// Case studies sit before "Technology & growth" (which closes the services pattern):
		// render them there once, and drop them from their stored position further down.
		static $work_moved = false, $inserting = false;
		if ( 'tresundios/growth-system' === $slug && ! $work_moved ) {
			$work_moved = true;
			$inserting  = true;
			$work       = do_blocks( '<!-- wp:pattern {"slug":"tresundios/work"} /-->' );
			$inserting  = false;
			return $work . $html;
		}
		if ( 'tresundios/work' === $slug && $work_moved && ! $inserting ) {
			return '';
		}
		return $html;
	},
	10,
	2
);

/**
 * Homepage: show the DentalPin India teaser right after the services section, for homepages built
 * before the teaser existed. Skipped when the page content already contains the teaser pattern.
 */
add_filter(
	'render_block_core/group',
	static function ( $html, $block ) {
		static $done = false;
		if ( $done || ! is_front_page() || 'services' !== ( $block['attrs']['anchor'] ?? '' ) ) {
			return $html;
		}
		$done = true;
		// 2026 restructure: DentalPin is reachable from the footer only; no homepage teaser.
		if ( ! apply_filters( 'tresundios_home_product_teaser', false ) ) {
			return $html;
		}
		$page = get_post( (int) get_option( 'page_on_front' ) );
		if ( $page && false !== strpos( $page->post_content, 'tresundios/home-product-teaser' ) ) {
			return $html;
		}
		return $html . do_blocks( '<!-- wp:pattern {"slug":"tresundios/home-product-teaser"} /-->' );
	},
	10,
	2
);

/**
 * Create the /packages/ page once (approved 2026 restructure), so the Packages menu link never 404s.
 * Runs on the first request after the theme update; skipped if a "packages" page already exists
 * (any status) or it has been created before. Content is two pattern references, editable in the editor.
 */
add_action(
	'init',
	static function () {
		if ( get_option( 'tresundios_packages_page_created' ) || wp_installing() ) {
			return;
		}
		$existing = get_page_by_path( 'packages', OBJECT, 'page' );
		if ( ! $existing ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => 'packages',
					'post_title'   => 'Packages',
					'post_excerpt' => 'Three clear packages for Indian SMEs: Launch, Lead Growth and E-commerce Growth. Prices in INR, excluding GST.',
					'post_content' => "<!-- wp:pattern {\"slug\":\"tresundios/packages\"} /-->\n\n<!-- wp:pattern {\"slug\":\"tresundios/audit-cta\"} /-->",
					'menu_order'   => 2,
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				return;
			}
		}
		update_option( 'tresundios_packages_page_created', 1, false );
	},
	20
);

/**
 * Highlight the current section in the header menu. The menu uses custom links, which WordPress
 * never marks as current, so match the link path against the request path (sub-pages count:
 * /work/<case>/ highlights Work, /services/<service>/ highlights Services). Home matches only "/".
 */
add_filter(
	'render_block_core/navigation-link',
	static function ( $html, $block ) {
		$url = $block['attrs']['url'] ?? '';
		if ( ! $url || false !== strpos( $html, 'aria-current' ) ) {
			return $html;
		}
		$link = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		$req  = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/', PHP_URL_PATH ) );
		$home = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
		$hit  = $link === $home ? $req === $home : 0 === strpos( $req, $link );
		// Legacy/related URLs that belong to a menu section.
		$aliases = array(
			'/packages/' => array( '/pricing/' ),
			'/work/'     => array( '/work-type/' ),
			'/resources/' => array( '/faq/', '/glossary/', '/blog/' ),
		);
		foreach ( $aliases[ $link ] ?? array() as $alias ) {
			$hit = $hit || 0 === strpos( $req, $alias );
		}
		if ( ! $hit ) {
			return $html;
		}
		$html = preg_replace( '/class="wp-block-navigation-item /', 'class="wp-block-navigation-item current-menu-item ', $html, 1 );
		return preg_replace( '/<a /', '<a aria-current="page" ', $html, 1 );
	},
	10,
	2
);
