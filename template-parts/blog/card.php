<?php
/**
 * Shared post card for the Grid and List blog styles.
 *
 * The content-grid-* / content-list-* parts load this file. The markup is the
 * same for every style; the `blog-<style>` class on the article sets the look.
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Modules\PostMeta;
use RadiusHotel\Modules\Thumbnail;

$radiushotel_is_featured = is_sticky() && ! is_paged();
$radiushotel_above_meta  = radiushotel_option( 'radiushotel_blog_above_meta_visibility' );
$radiushotel_card_class  = 'radiushotel-layout-card';
if ( radiushotel_option( 'radiushotel_blog_card_hover_lift' ) ) {
	$radiushotel_card_class .= ' card-hover-lift';
}
?>

<article data-post-id="<?php the_ID(); ?>" <?php post_class( radiushotel_post_class( $radiushotel_card_class ) ); ?>>
	<div class="article-inner-wrapper">

		<?php Thumbnail::get_thumbnail(); ?>

		<div class="entry-wrapper">
			<header class="entry-header">
				<?php if ( $radiushotel_is_featured || $radiushotel_above_meta ) : ?>
					<div class="card-eyebrow">
						<?php if ( $radiushotel_is_featured ) : ?>
							<span class="sticky-badge"><?php esc_html_e( 'Featured', 'radiushotel' ); ?></span>
						<?php endif; ?>
						<?php
						if ( $radiushotel_above_meta ) {
							radiushotel_separate_meta();
						}
						?>
					</div>
				<?php endif; ?>

				<?php the_title( sprintf( '<h3 class="entry-title"><a class="card-link" href="%s">', esc_url( get_permalink() ) ), '</a></h3>' ); ?>
			</header>

			<?php
			if ( radiushotel_option( 'radiushotel_meta_visibility' ) ) {
				PostMeta::get_meta();
			}
			?>

			<?php if ( radiushotel_option( 'radiushotel_blog_content_visibility' ) ) : ?>
				<div class="entry-content">
					<?php radiushotel_entry_content(); ?>
				</div>
			<?php endif; ?>

			<?php
			if ( radiushotel_option( 'radiushotel_blog_readmore_visibility' ) ) {
				radiushotel_entry_footer();
			}
			?>
		</div>
	</div>
</article>
