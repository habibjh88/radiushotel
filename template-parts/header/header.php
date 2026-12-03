<?php
/**
 * Template part for displaying header
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Helpers\Fns;
use RadiusHotel\Options\Opt;

$logo_h1      = ! is_singular( [ 'post' ] );
$menu_classes = Fns::menu_alignment( 'end' );
$_fullwidth   = Opt::$header_width == 'full' ? '-fluid' : '';
?>

	<div class="main-header-section">
		<div class="header-container container<?php echo esc_attr( $_fullwidth ) ?>">
			<div class="navigation-menu-wrap align-middle d-flex">
				<div class="site-branding">
					<?php radiushotel_site_logo(); ?>
				</div><!-- .site-branding -->
				<nav class="radiushotel-navigation  <?php echo esc_attr( $menu_classes ) ?>" role="navigation">
					<?php
					wp_nav_menu( [
						'theme_location' => 'primary',
						'menu_class'     => 'radiushotel-navbar',
						'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
						'fallback_cb'    => 'radiushotel_custom_menu_cb',
						'walker'         => has_nav_menu( 'primary' ) ? new RadiusHotel\Core\WalkerNav() : '',
					] );
					?>
				</nav><!-- .radiushotel-navigation -->
				<?php radiushotel_menu_icons_group(); ?>
			</div><!-- .row -->
		</div><!-- .container -->
	</div>
<?php

