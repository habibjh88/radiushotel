<?php
/**
 * Template part for displaying content
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Modules\Thumbnail;

?>
<article data-post-id="<?php the_ID(); ?>" <?php post_class( radiushotel_post_class( '',true ) ); ?>>
	<div class="single-inner-wrapper">
		<?php Thumbnail::get_thumbnail( 'full', true ); ?>
		<div class="entry-wrapper">
			<?php radiushotel_single_entry_header(); ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>
			<?php radiushotel_single_entry_footer(); ?>
			<?php radiushotel_author_info(); ?>
		</div>
	</div>
</article>

