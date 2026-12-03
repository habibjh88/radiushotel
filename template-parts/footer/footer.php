<?php
/**
 * Template part for displaying footer
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

$footer_width     = 'container' . radiushotel_option( 'radiushotel_footer_width' );
$copyright_center = radiushotel_option( 'radiushotel_social_footer' ) ? 'justify-content-between' : 'justify-content-center';
?>

<?php if ( is_active_sidebar( 'radiushotel-footer-sidebar' ) ) : ?>
	<div class="footer-widgets-wrapper">

		<div class="footer-shape">
			<ul>
				<li></li>
				<li></li>
			</ul>
		</div>

		<div class="footer-container <?php echo esc_attr( $footer_width ) ?>">
			<div class="footer-widgets row">
				<?php dynamic_sidebar( 'radiushotel-footer-sidebar' ); ?>
			</div>
		</div>
	</div><!-- .site-info -->
<?php endif; ?>

<?php if ( ! empty( radiushotel_option( 'radiushotel_footer_copyright' ) ) ) : ?>
	<div class="footer-copyright-wrapper text-center">
		<div class="footer-container <?php echo esc_attr( $footer_width ) ?>">

				<div class="d-flex align-items-center <?php echo esc_attr( $copyright_center ); ?>">
					<div class="copyright-text">
						<?php radiushotel_html( str_replace( '[y]', date( 'Y' ), radiushotel_option( 'radiushotel_footer_copyright' ) ) ); ?>
					</div>
					<?php if ( radiushotel_option( 'radiushotel_social_footer' ) ) { ?>
						<div class="social-icon d-flex gap-20 align-items-center">
							<div class="social-icon d-flex column-gap-10">
								<?php if ( radiushotel_option( 'radiushotel_follow_us_label' ) ) { ?><label><?php radiushotel_html( radiushotel_option( 'radiushotel_follow_us_label' ), 'allow_title' ) ?></label><?php } ?>
								<?php radiushotel_get_social_html(); ?>
							</div>
						</div>
					<?php } ?>

			</div>
		</div>
	</div>
<?php endif; ?>
