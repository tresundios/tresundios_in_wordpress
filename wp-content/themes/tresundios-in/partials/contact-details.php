<?php
/**
 * Contact details (.in). Variants: "lines" (contact band, with copy buttons), "footer" (NAP list), "map" (/contact/ embedded map).
 *
 * @package Tresundios\Theme\In
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var array<string, mixed> $data       Site settings.
 */

defined( 'ABSPATH' ) || exit;

// Included from tresundios_render_template(), so these variables are function-scoped, not globals.
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound, WordPress.WP.GlobalVariablesOverride.Prohibited

$tresundios_addr = sprintf( '%s, %s %s, %s, India', $data['street_address'], $data['locality'], substr( $data['postal_code'], 0, 3 ) . ' ' . substr( $data['postal_code'], 3 ), $data['region_name'] );
$tresundios_tel  = preg_replace( '/[^\d+]/', '', $data['phone'] );
$tresundios_mail = tresundios_emails();

if ( 'footer' === $attributes['variant'] ) :
	?>
	<address class="nap" style="font-style:normal">
		<ul>
			<li><a href="mailto:<?php echo esc_attr( $tresundios_mail['primary'] ); ?>"><?php echo esc_html( $tresundios_mail['primary'] ); ?></a></li>
			<?php if ( $tresundios_mail['secondary'] ) : ?>
				<li><a href="mailto:<?php echo esc_attr( $tresundios_mail['secondary'] ); ?>"><?php echo esc_html( $tresundios_mail['secondary'] ); ?></a></li>
			<?php endif; ?>
			<li><a href="tel:<?php echo esc_attr( $tresundios_tel ); ?>"><?php echo esc_html( $data['phone'] ); ?></a></li>
			<li><?php echo esc_html( $data['legal_name'] ); ?>, <?php echo esc_html( $tresundios_addr ); ?></li>
		</ul>
	</address>
	<?php
	return;
endif;

if ( 'map' === $attributes['variant'] ) :
	$tresundios_q   = rawurlencode( $data['legal_name'] . ', ' . $tresundios_addr );
	$tresundios_map = $data['map_embed_url'] ? $data['map_embed_url'] : 'https://www.google.com/maps?q=' . $tresundios_q . '&output=embed';
	$tresundios_dir = $data['gbp_url'] ? $data['gbp_url'] : 'https://www.google.com/maps/search/?api=1&query=' . $tresundios_q;
	?>
	<div class="map-facade glass">
		<iframe src="<?php echo esc_url( $tresundios_map ); ?>" title="<?php esc_attr_e( 'Map', 'tresundios' ); ?>" loading="eager" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	</div>
	<p class="text-center mt-3 mb-0">
		<a class="btn-tr btn-tr-ghost" href="<?php echo esc_url( $tresundios_dir ); ?>" target="_blank" rel="noopener"><span><?php esc_html_e( 'Open in Google Maps', 'tresundios' ); ?></span><i class="arrow" aria-hidden="true">↗</i></a>
	</p>
	<?php
	return;
endif;

$tresundios_lines = array(
	array( __( 'Phone', 'tresundios' ), $data['phone'], 'tel:' . $tresundios_tel ),
	array( __( 'Email', 'tresundios' ), $tresundios_mail['primary'], 'mailto:' . $tresundios_mail['primary'] ),
	array( __( 'Registered office', 'tresundios' ), $tresundios_addr, '' ),
);
if ( $tresundios_mail['secondary'] ) {
	array_splice( $tresundios_lines, 2, 0, array( array( __( 'Email (India)', 'tresundios' ), $tresundios_mail['secondary'], 'mailto:' . $tresundios_mail['secondary'] ) ) );
}
?>
<div class="lines">
	<?php foreach ( $tresundios_lines as $i => $line ) : ?>
		<div class="line">
			<div>
				<small><?php echo esc_html( $line[0] ); ?></small>
				<?php if ( $line[2] ) : ?>
					<a href="<?php echo esc_url( $line[2] ); ?>" style="text-decoration:none;color:inherit"><span><?php echo esc_html( $line[1] ); ?></span></a>
				<?php else : ?>
					<span><?php echo esc_html( $line[1] ); ?></span>
				<?php endif; ?>
			</div>
			<button class="copy" type="button" data-copy="<?php echo esc_attr( $line[1] ); ?>"><?php esc_html_e( 'Copy', 'tresundios' ); ?><span class="visually-hidden"> <?php echo esc_html( $line[0] ); ?></span></button>
		</div>
	<?php endforeach; ?>
</div>
