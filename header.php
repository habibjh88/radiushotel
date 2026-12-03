<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Options\Opt;
use RadiusHotel\Modules\Svg;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// Preloader
if ( radiushotel_option( 'radiushotel_preloader' ) ) {
	if ( ! empty( radiushotel_option( 'radiushotel_preloader_logo' ) ) ) { ?>
		<div
			id="preloader"><?php echo wp_get_attachment_image( radiushotel_option( 'radiushotel_preloader_logo' ), 'full', true ); ?></div>
	<?php } else { ?>
		<div id="preloader" class="loader">
			<div class="cssload-loader">
				<div class="cssload-inner cssload-one"></div>
				<div class="cssload-inner cssload-two"></div>
				<div class="cssload-inner cssload-three"></div>
			</div>
		</div>
	<?php }
}
?>
<div id="radiushotel-sticky-placeholder"></div>
<div class="radiushotel-focus"></div>
<div id="page" class="site">

	<?php if ( ! radiushotel_render_builder( 'header' ) ) : // An Elementor header from Raw Addons replaces only this block. ?>
	<header id="masthead" class="site-header e-con" role="banner">
		<?php get_template_part( 'template-parts/header/topbar', Opt::$topbar_style ); ?>
		<?php get_template_part( 'template-parts/header/header', Opt::$header_style ); ?>
	</header><!-- #masthead -->
	<?php endif; ?>

	<?php get_template_part( 'template-parts/header/nav-drawer', Opt::$nav_drawer_style ); ?>

	<?php
	/** Below the site header, e.g. RadiusHotel Core's leaderboard ad. */
	do_action( 'radiushotel_after_header' );
	?>

	<div id="radiushotel-header-search" class="header-search">
		<button type="button" aria-label="close button" class="close">×</button>
		<form role="search" method="get" class="header-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<input type="search" value="<?php echo get_search_query(); ?>" name="s"
				   placeholder="<?php esc_html_e( 'Type your search........', 'radiushotel' ); ?>">
			<button type="submit" aria-label="submit button" class="search-btn"><i class="raw-icon-search"></i></button>
		</form>
	</div>

	<div id="content" class="site-content <?php echo esc_attr( radiushotel_option( 'radiushotel_blend' ) ); ?>">
		<?php get_template_part( 'template-parts/content-banner', Opt::$banner_style ); ?>
