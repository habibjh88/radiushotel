<?php
/**
 * Template part for displaying banner content
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Modules\Breadcrumb;
use RadiusHotel\Options\Opt;
use RadiusHotel\Helpers\Fns;

if ( ! Fns::has_banner() ) {
	return;
}

if ( radiushotel_option( 'radiushotel_breadcrumb_thumb_enable' ) && is_single() && has_post_thumbnail( get_the_ID() ) ) {
	$image_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
} else {
	$_image_url = wp_get_attachment_image_src( Opt::$banner_image, 'full' );
	$image_url  = $_image_url[0] ?? '';
}
$banner_height    = is_numeric( rtrim( (string) Opt::$banner_height, 'px' ) ) ? (int) rtrim( (string) Opt::$banner_height, 'px' ) : 0;
$banner_image_css = '';
$banner_image_css .= ! empty( $image_url ) ? "background-image:url({$image_url});" : '';
$banner_image_css .= Fns::customize_image_attr_css( 'radiushotel_banner_image_attr' );
$has_image        = ! empty( $image_url );
$classes          = Fns::class_list( [
	'radiushotel-breadcrumb-wrapper',
	$has_image ? 'has-bg' : 'no-bg',
	Opt::$banner_color ? 'has-color' : 'no-color',
	radiushotel_option( 'radiushotel_banner_color_mode' ),
] );

$args        = [
	'delimiter' => "<i class='raw-icon-angle-right'></i>",
	'before'    => '',
	'after'     => '',
];
$breadcrumbs = new Breadcrumb();
$home_title  = _x( 'Home', 'breadcrumb', 'radiushotel' );
$breadcrumbs->add_crumb( $home_title, home_url() ); //Home crumb
$args['breadcrumb'] = $breadcrumbs->generate();

if ( empty( $args['breadcrumb'] ) ) {
	return;
}
// Posts never show the title in the banner, so without a breadcrumb the banner would be empty.
if ( is_single() && ! Opt::$has_breadcrumb ) {
	return;
}
?>

<div class="<?php echo esc_attr( $classes ) ?>"<?php echo $banner_height ? ' style="min-height:' . esc_attr( $banner_height ) . 'px"' : ''; ?>>
	<?php if ( $has_image ) : ?>
        <span class="banner-image" style="<?php echo esc_attr( $banner_image_css ) ?>"></span>
	<?php endif; ?>
    <div class="container d-flex flex-column <?php echo esc_attr( radiushotel_option( 'radiushotel_breadcrumb_alignment' ) ) ?>">
		<?php if ( Opt::$breadcrumb_title && ! is_single() ) : ?>
            <h1 class="bread-title">
				<?php
				$page_title = end( $args['breadcrumb'] );
				if ( is_post_type_archive() ) {
					$post_type     = str_replace( '-', '_', get_post_type() );
					$archive_title = radiushotel_option( "{$post_type}_banner_title" );
					if ( $archive_title ) {
						radiushotel_html( $archive_title, 'allow_title' );
					} elseif ( is_array( $page_title ) && isset( $page_title[0] ) ) {
						echo esc_html( $page_title[0] );
					}
				} elseif ( is_array( $page_title ) && isset( $page_title[0] ) ) {
					echo esc_html( $page_title[0] );
				}
				?>
            </h1>
		<?php endif; ?>

		<?php
		/**
		 * After the banner title: RadiusHotel Core adds a "Follow" button on category and tag pages.
		 */
		do_action( 'radiushotel_banner_after_title' );
		?>

		<?php
		if ( Opt::$has_breadcrumb ) { // The Page Layout box, else the Customizer.
			$breadcrumbs->print_breadcrumb( $args );
		}
		?>
    </div>
</div>
