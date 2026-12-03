<?php

namespace RadiusHotel\Custom;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Helpers\Fns;
use RadiusHotel\Modules\Svg;
use RadiusHotel\Modules\Thumbnail;
use RadiusHotel\Traits\SingletonTraits;
use RadiusHotel\Options\Opt;

/**
 * MenuMeta Class
 */
class MenuMeta {

	use SingletonTraits;

	/**
	 * Hooks for Menu Meta
	 */
	public function __construct() {
		// Menu Customization.
		add_filter( 'wp_setup_nav_menu_item', [ $this, 'add_menu_item_image' ] );
		add_action( 'wp_nav_menu_item_custom_fields', [ $this, 'menu_customize' ], 10, 2 );
		add_action( 'wp_update_nav_menu_item', [ $this, 'menu_update' ], 10, 2 );
		add_filter( 'wp_get_nav_menu_items', [ $this, 'menu_modify' ], 11, 3 );
	}

	/**
	 * @param $menu_item
	 *
	 * @return mixed
	 */
	public function add_menu_item_image( $menu_item ) {
		$menu_item->radiushotel_menu_image = get_post_meta( $menu_item->ID, 'radiushotel_menu_image', true );
		$menu_item->radiushotel_menu_qs    = get_post_meta( $menu_item->ID, 'radiushotel_menu_qs', true );
		$menu_item->radiushotel_mega_menu  = get_post_meta( $menu_item->ID, 'radiushotel_mega_menu', true );

		return $menu_item;
	}

	/**
	 * Menu Customize
	 *
	 * @param $item_id
	 * @param $item
	 *
	 * @return void
	 */
	public function menu_customize( $item_id, $item ) {
		?>

		<?php if ( $item->menu_item_parent < 1 ) : ?>
			<p class="description mega-menu-wrapper widefat">
				<label for="radiushotel_mega_menu-<?php echo esc_attr( $item_id ); ?>" class="widefat">
					<?php echo esc_html__( 'Make as Mega Menu', 'radiushotel' ); ?><br>
					<select class="widefat" id="radiushotel_mega_menu-<?php echo esc_attr( $item_id ); ?>" name="radiushotel_mega_menu[<?php echo esc_attr( $item_id ); ?>]">
						<?php
						$options = [
							''                      => __( 'Choose Mega Menu', 'radiushotel' ),
							'mega-menu'             => __( 'Mega menu', 'radiushotel' ),
							'mega-menu hide-header' => __( 'Mega menu - Hide Col Title', 'radiushotel' ),
						];

						foreach ( $options as $value => $label ) {
							$selected = ( $item->radiushotel_mega_menu == $value ) ? ' selected="selected"' : '';
							echo '<option value="' . esc_attr( $value ) . '"' . esc_attr( $selected ) . '>' . esc_html( $label ) . '</option>';
						}
						?>
					</select>
				</label>
			</p>
		<?php endif; ?>

		<p class="description widefat">
			<label class="widefat" for="radiushotel_menu_qs_<?php echo esc_attr( $item_id ); ?>">
				<?php echo esc_html__( 'Query String', 'radiushotel' ); ?><br>
				<input type="text"
					   class="widefat"
					   id="radiushotel_menu_qs_<?php echo esc_attr( $item_id ); ?>"
					   name="radiushotel_menu_qs[<?php echo esc_attr( $item_id ); ?>]"
					   value="<?php echo esc_attr( $item->radiushotel_menu_qs ); ?>"
				/>
			</label>
		</p>

		<p class="field-custom description description-wide">
			<label for="radiushotel-menu-image-<?php echo esc_attr( $item->ID ); ?>">
				Image<br>
				<input type="hidden" class="radiushotel-menu-image" id="radiushotel-menu-image-<?php echo esc_attr( $item->ID ); ?>" name="radiushotel_menu_image[<?php echo esc_attr( $item->ID ); ?>]" value="<?php echo esc_url( $item->radiushotel_menu_image ); ?>"/>
				<img src="<?php echo esc_url( $item->radiushotel_menu_image ); ?>" style="max-width: 100px; display: <?php echo $item->radiushotel_menu_image ? 'block' : 'none'; ?>" class="radiushotel-menu-image-preview"/>
				<br>
				<button class="button upload-radiushotel-menu-image">Upload Image</button>
				<button class="button remove-radiushotel-menu-image" style="display: <?php echo $item->radiushotel_menu_image ? 'inline-block' : 'none'; ?>;">Remove</button>
			</label>
		</p>
		<?php
	}

	/**
	 * Menu Update
	 *
	 * @param $menu_id
	 * @param $menu_item_db_id
	 *
	 * @return void
	 */
	public function menu_update( $menu_id, $menu_item_db_id ) {
		// The fields come only from the Menus screen, which sends core's update-nav_menu nonce.
		// Other menu saves (Customizer, REST, importers) must not wipe the stored values.
		if ( ! current_user_can( 'edit_theme_options' )
		     || ! isset( $_POST['update-nav-menu-nonce'] )
		     || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['update-nav-menu-nonce'] ) ), 'update-nav_menu' ) ) {
			return;
		}

		$mega_menu = isset( $_POST['radiushotel_mega_menu'][ $menu_item_db_id ] ) ? sanitize_text_field( wp_unslash( $_POST['radiushotel_mega_menu'][ $menu_item_db_id ] ) ) : '';
		if ( ! in_array( $mega_menu, [ '', 'mega-menu', 'mega-menu hide-header' ], true ) ) {
			$mega_menu = '';
		}
		$query_string = isset( $_POST['radiushotel_menu_qs'][ $menu_item_db_id ] ) ? sanitize_text_field( wp_unslash( $_POST['radiushotel_menu_qs'][ $menu_item_db_id ] ) ) : '';
		$menu_image   = isset( $_POST['radiushotel_menu_image'][ $menu_item_db_id ] ) ? esc_url_raw( wp_unslash( $_POST['radiushotel_menu_image'][ $menu_item_db_id ] ) ) : '';

		update_post_meta( $menu_item_db_id, 'radiushotel_mega_menu', $mega_menu );
		update_post_meta( $menu_item_db_id, 'radiushotel_menu_qs', $query_string );
		update_post_meta( $menu_item_db_id, 'radiushotel_menu_image', $menu_image );
	}

	/**
	 * Modify Menu item
	 *
	 * @param $items
	 * @param $menu
	 * @param $args
	 *
	 * @return mixed
	 */
	public function menu_modify( $items, $menu, $args ) {
		foreach ( $items as $item ) {
			$menu_query_string = get_post_meta( $item->ID, 'radiushotel_menu_qs', true );
			if ( $menu_query_string ) {
				$item->url = add_query_arg( $menu_query_string, '', $item->url );
			}
		}

		return $items;
	}
}
