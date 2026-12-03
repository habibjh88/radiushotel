<?php
/**
 * Theme Customizer - Header
 *
 * @package radiushotel
 */

namespace RadiusHotel\Api\Customizer\Sections;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Api\Customizer;
use RadiusHotel\Helpers\Fns;
use RadiusHotel\Framework\Customize\Customize;

/**
 * Blog class
 */
class Blog extends Customizer {

	protected $section_blog = 'radiushotel_blog_section';


	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_blog,
			'title'       => __( 'Blog Settings', 'radiushotel' ),
			'description' => __( 'Blog Section', 'radiushotel' ),
			'priority'    => 25
		] );

		Customize::add_controls( $this->section_blog, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {
		$blog_layout = [
			'default' => __( 'Default From Theme', 'radiushotel' ),
			'grid-1'  => __( 'Grid 1 - Classic', 'radiushotel' ),
			'list-1'  => __( 'List 1 - Classic', 'radiushotel' ),
		];

		if ( is_raw_addons_pro() ) {
			$blog_layout = [
				'default' => __( 'Default From Theme', 'radiushotel' ),
				'grid-1'  => __( 'Grid 1 - Classic', 'radiushotel' ),
				'grid-2'  => __( 'Grid 2 - Boxed', 'radiushotel' ),
				'grid-3'  => __( 'Grid 3 - Overlay', 'radiushotel' ),
				'list-1'  => __( 'List 1 - Classic', 'radiushotel' ),
				'list-2'  => __( 'List 2 - Boxed', 'radiushotel' ),
				'list-3'  => __( 'List 3 - Alternating', 'radiushotel' ),
			];
		}

		$blog_settings = apply_filters( 'radiushotel_blog_controls', [
			'radiushotel_blog_visibility' => [
				'type'  => 'heading',
				'label' => __( 'Visibility Section', 'radiushotel' ),
			],

			'radiushotel_meta_visibility' => [
				'type'    => 'switch',
				'label'   => __( 'Meta Visibility', 'radiushotel' ),
				'default' => 1
			],

			'radiushotel_blog_above_meta_visibility' => [
				'type'  => 'switch',
				'label' => __( 'Title Above Meta Visibility', 'radiushotel' ),
			],

			'radiushotel_blog_content_visibility' => [
				'type'    => 'switch',
				'label'   => __( 'Entry Content Visibility', 'radiushotel' ),
				'default' => 1
			],

			'radiushotel_blog_readmore_visibility' => [
				'type'    => 'switch',
				'label'   => __( 'Read More Visibility', 'radiushotel' ),
				'default' => 0
			],

			'radiushotel_different_category_color' => [
				'type'    => 'switch',
				'label'   => __( 'Enable Different Category Color', 'radiushotel' ),
				'default' => 1
			],

			'radiushotel_blog_card_hover_lift' => [
				'type'        => 'switch',
				'label'       => __( 'Card Hover Lift', 'radiushotel' ),
				'description' => __( 'Move the post card up on hover. Works for the default blog style.', 'radiushotel' ),
				'default'     => 0
			],

			'radiushotel_blog_hr1' => [
				'type' => 'separator',
			],

			'radiushotel_blog_style' => [
				'type'        => 'select',
				'label'       => __( 'Blog Style', 'radiushotel' ),
				'description' => __( 'This option works only for blog layout', 'radiushotel' ),
				'default'     => 'default',
				'choices'     => $blog_layout
			],

			'radiushotel_blog_column' => [
				'type'        => 'select',
				'label'       => __( 'Grid Column', 'radiushotel' ),
				'description' => __( 'Columns on large screens for grid styles. List styles show one post per row.', 'radiushotel' ),
				'default'     => 'default',
				'choices'     => [
					'default'            => __( 'Default From Theme', 'radiushotel' ),
					'col-lg-12'          => __( '1 Column', 'radiushotel' ),
					'col-lg-6'           => __( '2 Column', 'radiushotel' ),
					'col-lg-4 col-md-6'  => __( '3 Column', 'radiushotel' ),
					'col-lg-3 col-md-6'  => __( '4 Column', 'radiushotel' ),
					'col-lg-20 col-md-4' => __( '5 Column', 'radiushotel' ),
				]
			],

			'radiushotel_blog_sticky_full' => [
				'type'        => 'switch',
				'label'       => __( 'First Sticky Post Full Width', 'radiushotel' ),
				'description' => __( 'Show the first sticky post in one column. When off, it follows the grid column.', 'radiushotel' ),
				'default'     => 1
			],

			'radiushotel_excerpt_limit' => [
				'type'    => 'text',
				'label'   => __( 'Content Limit', 'radiushotel' ),
				'default' => '20',
			],

			'radiushotel_blog_pagination_style' => [
				'type'        => 'select',
				'label'       => __( 'Pagination Style', 'radiushotel' ),
				'description' => __( 'This option works only for blog pagination style', 'radiushotel' ),
				'default'     => 'pagination-area',
				'choices'     => [
					'pagination-area'   => __( 'Default', 'radiushotel' ),
					'pagination-area-2' => __( 'Style 2', 'radiushotel' ),
				]
			],

			'radiushotel_blog_masonry' => [
				'type'  => 'switch',
				'label' => __( 'Enable Masonry Layout', 'radiushotel' ),
			],

			'radiushotel_meta_heading' => [
				'type'  => 'heading',
				'label' => __( 'Post Meta Settings', 'radiushotel' ),
			],

			'radiushotel_blog_meta_style' => [
				'type'    => 'select',
				'label'   => __( 'Meta Style', 'radiushotel' ),
				'default' => 'meta-style-default',
				'choices' => Fns::meta_style()
			],

			'radiushotel_blog_meta' => [
				'type'        => 'select2',
				'label'       => __( 'Choose Meta', 'radiushotel' ),
				'description' => __( 'You can sort meta by drag and drop', 'radiushotel' ),
				'placeholder' => __( 'Choose Meta', 'radiushotel' ),
				'multiselect' => true,
				'default'     => 'author,date,category',
				'choices'     => Fns::blog_meta_list(),
			],

			'radiushotel_thumbnail_heading' => [
				'type'  => 'heading',
				'label' => __( 'Thumbnail Gallery Settings', 'radiushotel' ),
			],

			'radiushotel_blog_gallery_arrows' => [
				'type'    => 'switch',
				'label'   => __( 'Thumbnail Gallery Arrows ?', 'radiushotel' ),
				'default' => 1
			],

			'radiushotel_blog_gallery_dots' => [
				'type'  => 'switch',
				'label' => __( 'Thumbnail Gallery Dots ?', 'radiushotel' ),
			],

			'radiushotel_blog_gallery_fade' => [
				'type'  => 'switch',
				'label' => __( 'Thumbnail Gallery Fade ?', 'radiushotel' ),
			],

			'radiushotel_blog_gallery_autoplay' => [
				'type'    => 'switch',
				'label'   => __( 'Thumbnail Gallery Autoplay ?', 'radiushotel' ),
				'default' => 1
			],

			'radiushotel_blog_gallery_infinite' => [
				'type'    => 'switch',
				'label'   => __( 'Thumbnail Gallery Infinite ?', 'radiushotel' ),
				'default' => 1
			],
		] );

		if ( ! is_raw_addons() ) {
			unset( $blog_settings['radiushotel_blog_above_meta_visibility'] );
		}

		return $blog_settings;
	}


}
