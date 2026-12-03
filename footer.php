<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Options\Opt;
use RadiusHotel\Helpers\Fns;

$classes = Fns::class_list( [
	'site-footer',
	Opt::$footer_schema
] );
?>
</div><!-- #content -->
<?php if ( ! radiushotel_render_builder( 'footer' ) && radiushotel_option( 'radiushotel_footer_display' ) ) { // An Elementor footer from Raw Addons replaces only this block. ?>
	<footer class="<?php echo esc_attr( $classes ); ?>" role="contentinfo">
		<?php get_template_part( 'template-parts/footer/footer', Opt::$footer_style ); ?>
	</footer><!-- #colophon -->
<?php } ?>

</div><!-- #page -->
<?php radiushotel_scroll_top(); ?>
<?php wp_footer(); ?>
<!--<div class="radiushotel-mouse-cursor outer"></div>-->
<!--<div class="radiushotel-mouse-cursor inner"></div>-->
</body>
</html>
