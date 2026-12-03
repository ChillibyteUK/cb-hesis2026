<?php
/**
 * Block template for CB Team.
 *
 * Grid of people cards: circular headshot (or the person's initials until
 * one is uploaded), name, role, short bio and a LinkedIn link.
 *
 * @package cb-hesis2026
 */

defined( 'ABSPATH' ) || exit;

$kicker  = $attributes['kicker'] ?? '';
$heading = $attributes['heading'] ?? '';
$intro   = $attributes['intro'] ?? '';
$members = array_filter(
	(array) ( $attributes['members'] ?? array() ),
	function ( $item ) {
		return ! empty( $item['name'] );
	}
);

if ( ! $members ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="block-note">CB Team: add a member with a name to show the grid.</p>';
	}
	return;
}

// Names are h3 under the block's own heading, h2 when the page hero is the only heading above.
$name_tag           = $heading ? 'h3' : 'h2';
$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => 'team section' ) );
?>
<section <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() already escapes. ?>>
	<div class="container">
		<?php
		if ( $kicker || $heading || $intro ) {
			?>
		<header class="team__header fade-in">
			<?php
			if ( $kicker ) {
				?>
			<span class="kicker"><?php echo esc_html( $kicker ); ?></span>
				<?php
			}
			if ( $heading ) {
				?>
			<h2><?php echo esc_html( $heading ); ?></h2>
				<?php
			}
			if ( $intro ) {
				?>
			<div class="team__intro prose"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div>
				<?php
			}
			?>
		</header>
			<?php
		}
		?>
		<ul class="team__grid">
			<?php
			foreach ( $members as $item ) {
				$name     = trim( $item['name'] );
				$role     = $item['role'] ?? '';
				$bio      = $item['bio'] ?? '';
				$linkedin = trim( $item['linkedinUrl'] ?? '' );
				$photo_id = absint( $item['photo'] ?? 0 );
				$words    = preg_split( '/\s+/', $name );
				$first    = $words[0];
				$initials = mb_strtoupper( mb_substr( $first, 0, 1 ) . ( count( $words ) > 1 ? mb_substr( end( $words ), 0, 1 ) : '' ) );
				?>
			<li class="team-card fade-in">
				<div class="team-card__photo">
					<?php
					if ( $photo_id ) {
						echo wp_get_attachment_image( $photo_id, 'medium', false, array( 'alt' => $name, 'loading' => 'lazy' ) );
					} else {
						?>
					<span class="team-card__initials" aria-hidden="true"><?php echo esc_html( $initials ); ?></span>
						<?php
					}
					?>
				</div>
				<<?php echo $name_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- h2 or h3, set above. ?> class="team-card__name"><?php echo esc_html( $name ); ?></<?php echo $name_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php
				if ( $role ) {
					?>
				<p class="team-card__role"><?php echo esc_html( $role ); ?></p>
					<?php
				}
				if ( $bio ) {
					?>
				<div class="team-card__bio"><?php echo wp_kses_post( wpautop( $bio ) ); ?></div>
					<?php
				}
				if ( $linkedin ) {
					?>
				<a class="team-card__link" href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person's full name. */ __( 'Connect with %s on LinkedIn', 'cb-hesis2026' ), $name ) ); ?>">
					<span class="team-card__link-icon"><?php echo get_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG. ?></span>
					<?php echo esc_html( sprintf( /* translators: %s: person's first name. */ __( 'Connect with %s', 'cb-hesis2026' ), $first ) ); ?>
				</a>
					<?php
				}
				?>
			</li>
				<?php
			}
			?>
		</ul>
	</div>
</section>
