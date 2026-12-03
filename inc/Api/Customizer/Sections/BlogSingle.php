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
 * BlogSingle class
 */
class BlogSingle extends Customizer {
	protected $section_blog_single = 'radiushotel_blog_single_section';

	/**
	 * Register controls
	 * @return void
	 */
	public function register() {
		Customize::add_section( [
			'id'          => $this->section_blog_single,
			'title'       => __( 'Blog Single', 'radiushotel' ),
			'description' => __( 'Blog Single Section', 'radiushotel' ),
			'priority'    => 26
		] );

		Customize::add_controls( $this->section_blog_single, $this->get_controls() );
	}

	/**
	 * Get controls
	 * @return array
	 */
	public function get_controls() {
		return apply_filters( 'radiushotel_single_controls', [


			'radiushotel_single_meta' => [
				'type'        => 'select2',
				'label'       => __( 'Choose Single Meta', 'radiushotel' ),
				'description' => __( 'You can sort meta by drag and drop', 'radiushotel' ),
				'placeholder' => __( 'Choose Meta', 'radiushotel' ),
				'multiselect' => true,
				'default'     => 'author,date,category,comment',
				'choices'     => Fns::blog_meta_list(),
			],

			'radiushotel_single_meta_style' => [
				'type'    => 'select',
				'label'   => __( 'Meta Style', 'radiushotel' ),
				'default' => 'meta-style-default',
				'choices' => Fns::meta_style()
			],

			'radiushotel_post_banner_single_title' => [
				'type'    => 'text',
				'label'   => __( 'Single Banner Title', 'radiushotel' ),
				'default' => __( 'Post Details', 'radiushotel' ),
			],

			'radiushotel_single_visibility_heading' => [
				'type'  => 'heading',
				'label' => __( 'Visibility Section', 'radiushotel' ),
			],

			'radiushotel_single_meta_visibility' => [
				'type'    => 'switch',
				'label'   => __( 'Meta Visibility', 'radiushotel' ),
				'default' => 1
			],

			'radiushotel_single_above_meta_visibility' => [
				'type'  => 'switch',
				'label' => __( 'Above Meta Visibility', 'radiushotel' ),
			],
			'radiushotel_single_tag_visibility'        => [
				'type'  => 'switch',
				'label' => __( 'Tag Visibility', 'radiushotel' ),
			],
			'radiushotel_single_share_visibility'      => [
				'type'  => 'switch',
				'label' => __( 'Share Visibility', 'radiushotel' ),
			],
			'radiushotel_single_profile_visibility'    => [
				'type'        => 'switch',
				'label'       => __( 'Author Profile Visibility', 'radiushotel' ),
				'description' => __( 'The author box under each post, with the author\'s photo, bio and social links.', 'radiushotel' ),
				'default'     => 1,
			],
			'radiushotel_single_caption_visibility'    => [
				'type'  => 'switch',
				'label' => __( 'Caption Visibility', 'radiushotel' ),
			],
			'radiushotel_single_navigation_visibility' => [
				'type'  => 'switch',
				'label' => __( 'Navigation Visibility', 'radiushotel' ),
			],
			'radiushotel_post_share'                   => [
				'type'        => 'select2',
				'label'       => __( 'Choose Share Media', 'radiushotel' ),
				'description' => __( 'You can sort meta by drag and drop', 'radiushotel' ),
				'placeholder' => __( 'Choose Media', 'radiushotel' ),
				'multiselect' => true,
				'default'     => 'facebook,twitter,linkedin',
				'choices'     => Fns::post_share_list(),
				'condition'   => [ 'radiushotel_single_share_visibility' ]
			],

			'radiushotel_post_single_related_heading' => [
				'type'  => 'heading',
				'label' => __( 'Post Single Related Option', 'radiushotel' ),
			],

			'radiushotel_post_related' => [
				'type'    => 'switch',
				'label'   => __( 'Related Visibility', 'radiushotel' ),
				'default' => 0
			],

			'radiushotel_post_related_title' => [
				'type'      => 'text',
				'label'     => __( 'Post Related Title', 'radiushotel' ),
				'default'   => __( 'Related Post', 'radiushotel' ),
				'condition' => [ 'radiushotel_post_related' ]
			],

			'radiushotel_post_related_limit' => [
				'type'      => 'number',
				'label'     => __( 'Related Item Limit', 'radiushotel' ),
				'default'   => 3,
				'condition' => [ 'radiushotel_post_related' ]
			],

			'radiushotel_post_related_query' => [
				'type'        => 'select',
				'label'       => __( 'Query Type', 'radiushotel' ),
				'description' => __( 'Post Query Type', 'radiushotel' ),
				'default'     => 'cat',
				'choices'     => [
					'cat'    => esc_html__( 'Posts in the same Categories', 'radiushotel' ),
					'tag'    => esc_html__( 'Posts in the same Tags', 'radiushotel' ),
					'author' => esc_html__( 'Posts by the same Author', 'radiushotel' ),
				],
				'condition'   => [ 'radiushotel_post_related' ]
			],

			'radiushotel_post_related_sort' => [
				'type'        => 'select',
				'label'       => __( 'Sort Order', 'radiushotel' ),
				'description' => __( 'Display Post Order', 'radiushotel' ),
				'default'     => 'recent',
				'choices'     => [
					'recent'   => esc_html__( 'Recent Posts', 'radiushotel' ),
					'rand'     => esc_html__( 'Random Posts', 'radiushotel' ),
					'modified' => esc_html__( 'Last Modified Posts', 'radiushotel' ),
					'popular'  => esc_html__( 'Most Commented posts', 'radiushotel' ),
					'views'    => esc_html__( 'Most Viewed posts', 'radiushotel' ),
				],
				'condition'   => [ 'radiushotel_post_related' ]
			],

		] );
	}


}
