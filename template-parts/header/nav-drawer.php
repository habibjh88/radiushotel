<?php
/**
 * Template part for displaying header offcanvas
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Options\Opt;
use RadiusHotel\Helpers\Fns;

$logo_h1 = ! is_singular( [ 'post' ] );
?>


<div class="radiushotel-offcanvas-drawer layout-1">
	<div class="offcanvas-logo site-branding">
		<?php radiushotel_site_logo( 'main' ); ?>
	</div>

	<div class="drawer-close-btn trigger-off-canvas radiushotel-cursor">
		<span class="cross-line top-left"></span>
		<span class="cross-line top-right"></span>
		<span class="cross-line bottom-left"></span>
		<span class="cross-line bottom-right"></span>
	</div>
	<div class="menu-wrapper">
		<?php if ( radiushotel_option( 'radiushotel_about_label' ) || radiushotel_option( 'radiushotel_about_text' ) ) { ?>
			<div class="offcanvas-about offcanvas-address">
				<?php
				if ( radiushotel_option( 'radiushotel_about_label' ) ) {
					?>
					<label><?php radiushotel_html( radiushotel_option( 'radiushotel_about_label' ), 'allow_title' ); ?></label><?php } ?>
				<?php
				if ( radiushotel_option( 'radiushotel_about_text' ) ) {
					?>
					<p><?php radiushotel_html( radiushotel_option( 'radiushotel_about_text' ), 'allow_title' ); ?></p><?php } ?>
			</div>
		<?php } ?>

		<div class="navigation-menu-wrap">
			<nav class="offcanvas-navigation" role="navigation">
				<?php
				if ( has_nav_menu( 'primary' ) ) :
					wp_nav_menu(
						[
							'theme_location' => 'primary',
							'walker'         => new RadiusHotel\Core\WalkerNav(),
						]
					);
				endif;
				?>
			</nav><!-- .radiushotel-navigation -->
		</div>
	</div>

	<?php radiushotel_menu_icons_group(); ?>

	<div class="offcanvas-contact">
		<?php radiushotel_contact_info( 'offcanvas' ); ?>
	</div>

	<?php if ( radiushotel_option( 'radiushotel_offcanvas_social' ) ) { ?>
		<div class="offcanvas-social-icon">
			<?php radiushotel_get_social_html( 'color' ); ?>
		</div>
	<?php } ?>

</div><!-- .container -->

<div class="radiushotel-body-overlay"></div>
