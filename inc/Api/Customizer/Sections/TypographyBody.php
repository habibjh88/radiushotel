<?php
/**
 * Theme Customizer - Body Typography
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api\Customizer\Sections;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Api\Customizer;
use RadiusHotel\Framework\Customize\Customize;

/**
 * TypographyBody class
 */
class TypographyBody extends Customizer {

	protected $section_id = 'radiushotel_body_typo_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_id,
			'title'       => __( 'Body Typography', 'radiushotel' ),
			'description' => __( 'Body Typography Section', 'radiushotel' ),
			'panel'       => 'radiushotel_typography_panel',
			'priority'    => 1
		] );

		Customize::add_controls( $this->section_id, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {

		return apply_filters( 'radiushotel_body_typo_section', [

			'radiushotel_body_typo' => [
				'type'    => 'typography',
				'label'   => __( 'Body Typography', 'radiushotel' ),
				'default' => json_encode(
					[
						'font'          => 'Inter',
						'regularweight' => '400',
						'size'          => '15',
						'lineheight'    => '26',
					]
				)
			],

		] );

	}

}
