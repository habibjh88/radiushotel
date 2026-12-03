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
 * Image Radio Button Custom Control
 */
class ImageRadioControl extends WP_Customize_Control {

	/**
	 * The type of control being rendered
	 */
	public $type = 'image_radio_button';

	/**
	 * Choices per row. 1 suits wide style previews, 3 suits small layout icons.
	 */
	public $columns = 1;

	/**
	 * Enqueue our scripts and styles
	 */
	public function enqueue() {
		wp_enqueue_style( 'radiushotel-custom-controls-css', radiushotel_get_assets('customize/css/customizer.css'), [], '2.0', 'all' );
	}

	/**
	 * Render the control in the customizer
	 */
	public function render_content() {
		?>
		<div class="image_radio_button_control">
			<?php if ( ! empty( $this->label ) ) { ?>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php } ?>
			<?php if ( ! empty( $this->description ) ) { ?>
				<span class="customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php } ?>

			<div class="radio-buttons" style="--columns: <?php echo absint( $this->columns ) ?: 1; ?>">
			<?php foreach ( $this->choices as $key => $value ) { ?>
				<label class="radio-button-label">
					<input type="radio" name="<?php echo esc_attr( $this->id ); ?>"
					       value="<?php echo esc_attr( $key ); ?>" <?php $this->link(); ?> <?php checked( esc_attr( $key ), $this->value() ); ?>/>
					<span class="radio-button-card">
						<img src="<?php echo esc_url( $value['image'] ); ?>" alt="<?php echo esc_attr( $value['name'] ); ?>" title="<?php echo esc_attr( $value['name'] ); ?>"/>
						<span class="radio-button-check" aria-hidden="true"></span>
					</span>
					<span class="radio-button-name"><?php echo esc_html( $value['name'] ); ?></span>
				</label>
			<?php } ?>
			</div>
		</div>
		<?php
	}
}

