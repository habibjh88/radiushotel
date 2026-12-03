<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Modules\Svg;

?>

<form role="search" method="get" class="radiushotel-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<div class="search-box">
		<input type="text" class="search-query form-control" placeholder="<?php esc_attr_e( 'Search here ...', 'radiushotel' ) ?>" value="<?php echo get_search_query(); ?>" name="s">
		<button class="item-btn" type="submit">
			<span class="radiushotel-icon-search"><i class="raw-icon-search"></i></span>
		</button>
	</div>
</form>
