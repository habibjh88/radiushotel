<?php
/**
 * @author  radiushotel
 * @since   1.0
 * @version 1.0
 */

namespace RadiusHotel\Framework\Customize\Controls;

defined( 'ABSPATH' ) || exit;

use WP_Customize_Control;

/**
 * Toggle Switch Custom Control
 */
class HeadingControl extends WP_Customize_Control {

	public $type = 'custom_heading';

	public $reset;

	public function render_content() {
		?>
		<div class="radiushotel-framework-custom-headding">
			<?php
			if ( isset( $this->label ) && '' !== $this->label ) {
				echo '<span class="customize-control-heading">' . esc_html( $this->label ) . '</span>';
			}

			if ( isset( $this->reset ) ) {
				$reset_url = wp_nonce_url( add_query_arg( 'reset_theme_mod', 1, admin_url( 'customize.php' ) ), 'radiushotel_reset_customize' );
				?>
				<br>
				<a class="button" href="<?php echo esc_url( $reset_url ); ?>"
				   onclick="return confirm('<?php echo esc_js( __( 'Reset all theme options to their defaults? This cannot be undone.', 'radiushotel' ) ); ?>');">
					<?php esc_html_e( 'Reset Customize', 'radiushotel' ); ?>
				</a>
			<?php } ?>
		</div>
		<!--<input class="wp-editor-area" id="--><?php // echo esc_attr( $this->id ); ?><!--" type="text" --><?php // $this->link(); ?><!-- value="--><?php // echo esc_attr( $this->value() ); ?><!--">-->
		<?php
	}
}

