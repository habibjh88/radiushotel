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
 * Separator Custom Control
 */
class SeparatorControl extends WP_Customize_Control {

	public $type = 'separator';

	public function render_content() {
		?>
		<hr class="radiushotel-customize-separator"/>
		<?php
	}
}
