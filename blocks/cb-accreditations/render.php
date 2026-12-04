<?php
/**
 * Block template for CB Accreditations.
 *
 * Dark band of accreditation logos under the hero. Carries the white curve
 * that leads into the page. Logos scroll (src/js/marquee.js) when they
 * overflow and Scroll Continuously is on.
 *
 * Layout: Grid instead lists every logo in colour on a white card with its
 * name underneath, for the Accreditations page.
 *
 * @package cb-hesis2026
 */

defined( 'ABSPATH' ) || exit;

$label        = $attributes['label'] ?? '';
$logos        = array_filter( array_map( 'absint', (array) ( $attributes['logos'] ?? array() ) ) );
$marquee      = ! empty( $attributes['scrollContinuously'] );
$bottom_curve = ! empty( $attributes['bottomCurve'] );

if ( ! $logos && ! $label ) {
	return;
}

if ( 'Grid' === ( $attributes['layout'] ?? 'Band' ) ) {
	if ( ! $logos ) {
		return;
	}
	$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'accreditations-grid section' ) );
	?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container">
		<?php
		if ( $label ) {
			?>
		<h2 class="kicker accreditations-grid__label"><?php echo esc_html( $label ); ?></h2>
			<?php
		}
		?>
		<ul class="accreditations-grid__list">
			<?php
			foreach ( $logos as $logo_id ) {
				$name = wp_get_attachment_caption( $logo_id );
				if ( ! $name ) {
					$name = get_the_title( $logo_id );
				}
				// The name is printed under the mark, so the image itself is decorative.
				$image = wp_get_attachment_image( $logo_id, 'medium', false, array( 'loading' => 'lazy', 'alt' => '' ) );
				if ( ! $image ) {
					continue;
				}
				?>
			<li class="accreditations-grid__item fade-in">
				<span class="accreditations-grid__mark"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core image markup. ?></span>
				<span class="accreditations-grid__name"><?php echo esc_html( $name ); ?></span>
			</li>
				<?php
			}
			?>
		</ul>
	</div>
</section>
	<?php
	return;
}

$classes = array( 'accreditations', 'on-dark' );
if ( $bottom_curve ) {
	$classes[] = 'curve-bottom';
}

$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container accreditations__inner">
		<?php
		if ( $label ) {
			?>
		<span class="kicker accreditations__label"><?php echo esc_html( $label ); ?></span>
			<?php
		}
		if ( $logos ) {
			?>
		<div class="accreditations__logos"<?php echo $marquee ? ' data-marquee' : ''; ?>>
			<ul class="accreditations__track"<?php echo $marquee ? ' data-marquee-track' : ''; ?>>
				<?php
				foreach ( $logos as $logo_id ) {
					?>
				<li class="accreditations__logo"><?php echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'loading' => 'lazy' ) ); ?></li>
					<?php
				}
				?>
			</ul>
		</div>
			<?php
		}
		?>
	</div>
</section>
