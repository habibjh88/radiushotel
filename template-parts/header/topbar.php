<?php
/**
 * Template part for displaying header
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Options\Opt;

if ( ! Opt::$has_top_bar ) {
	return;
}
$_fullwidth = Opt::$header_width == 'full' ? '-fluid' : '';
?>

<div class="radiushotel-topbar">
	<div class="topbar-container container<?php echo esc_attr( $_fullwidth ) ?>">
		<div class="row topbar-row">
			<nav id="topbar-menu" class="radiushotel-navigation pr-10" role="navigation">
				<?php
				wp_nav_menu( [
					'theme_location' => 'topbar',
					'menu_class'     => 'radiushotel-navbar',
					'items_wrap'     => '<ul id="%1$s" class="%2$s radiushotel-topbar-menu">%3$s</ul>',
					'fallback_cb'    => 'radiushotel_custom_menu_cb',
					'walker'         => has_nav_menu( 'primary' ) ? new RadiusHotel\Core\WalkerNav() : '',
				] );
				?>
			</nav><!-- .topbar-navigation -->

			<ul class="topbar-right d-flex gap-15 align-items-center">
				<li class="social-icon">
					<?php if ( radiushotel_option( 'radiushotel_follow_us_label' ) ) { ?>
						<label><?php radiushotel_html( radiushotel_option( 'radiushotel_follow_us_label' ), 'allow_title' ); ?></label>
					<?php } ?>
					<?php radiushotel_get_social_html(); ?>
				</li>
			</ul>
		</div>
	</div>
</div>
