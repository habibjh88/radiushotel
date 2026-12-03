<?php
/**
 * The template for displaying archive pages
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Helpers\Fns;
use RadiusHotel\Modules\Pagination;

get_header();
$blog_classes = radiushotel_option( 'radiushotel_blog_masonry' ) ? 'radiushotel-masonry-grid' : '';
$blog_style = Fns::request_param( 'style', 'slug', radiushotel_option( 'radiushotel_blog_style' ) );
?>
	<div id="primary" class="content-area">
		<div class="container">
			<div class="row">
				<div class="<?php echo esc_attr( Fns::content_columns() ); ?>">
					<main id="main" class="site-main" role="main">
						<?php if ( ! Fns::has_banner() ) : // Without the banner the page still needs its title. ?>
							<header class="archive-header">
								<h1 class="archive-title"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
								<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
								<?php
								/** Same hook as the banner: RadiusHotel Core adds a "Follow" button on category and tag pages. */
								do_action( 'radiushotel_banner_after_title' );
								?>
							</header>
						<?php endif; ?>
						<div class="row <?php echo esc_attr( $blog_classes ); ?> ">
							<?php
							if ( have_posts() ) :
								/* Start the Loop */
								while ( have_posts() ) :
									the_post();
									get_template_part( 'template-parts/blog/content', $blog_style );
								endwhile;
							else :
								get_template_part( 'template-parts/content', 'none' );
							endif;
							?>
						</div>
						<?php Pagination::pagination(); ?>
					</main><!-- #main -->
				</div><!-- .col- -->
				<?php get_sidebar(); ?>
			</div><!-- .row -->
		</div><!-- .container -->
	</div><!-- #primary -->
<?php
get_footer();
