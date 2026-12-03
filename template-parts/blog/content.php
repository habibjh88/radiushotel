<?php
/**
 * Template part for displaying content
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Modules\PostMeta;
use RadiusHotel\Modules\Thumbnail;

$radiushotel_is_featured = is_sticky() && ! is_paged();
$radiushotel_above_meta  = radiushotel_option( 'radiushotel_blog_above_meta_visibility' );
$radiushotel_card_class  = radiushotel_option( 'radiushotel_blog_card_hover_lift' ) ? 'radiushotel-post-card card-hover-lift' : 'radiushotel-post-card';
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

			<?php if ( radiushotel_option( 'radiushotel_blog_content_visibility' ) ) : ?>
				<div class="entry-content">
					<?php radiushotel_entry_content(); ?>
				</div>
			<?php endif; ?>

			<footer class="card-footer">
				<?php
				if ( radiushotel_option( 'radiushotel_meta_visibility' ) ) {
					PostMeta::get_meta(
						'post',
						[
							'class'       => 'card-meta',
							'with_avatar' => true,
							'avatar_size' => 56,
						]
					);
				}
				?>

				<span class="card-more" aria-hidden="true">
					<?php if ( radiushotel_option( 'radiushotel_blog_readmore_visibility' ) ) : ?>
						<span class="card-more-label"><?php echo esc_html( radiushotel_option( 'radiushotel_blog_read_more', __( 'Read More', 'radiushotel' ) ) ); ?></span>
					<?php endif; ?>
					<span class="card-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg></span>
				</span>
			</footer>
		</div>
	</div>
</article>
