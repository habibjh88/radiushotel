<?php

namespace RadiusHotel\Custom;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Helpers\Fns;
use RadiusHotel\Options\Opt;
use RadiusHotel\Traits\SingletonTraits;

/**
 * DynamicStyles Class
 */
class DynamicStyles {

	use SingletonTraits;

	protected $meta_data;

	/**
	 * Class Construct
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ], 999 );
	}

	/**
	 * Enqueue Scripts
	 *
	 * @return void
	 */
	public function enqueue_scripts() {
		$this->meta_data = get_post_meta( get_the_ID(), 'radiushotel_layout_meta_data', true );
		$dynamic_css     = $this->inline_style();
		wp_register_style( 'radiushotel-dynamic', false, 'radiushotel-main' );
		wp_enqueue_style( 'radiushotel-dynamic' );
		wp_add_inline_style( 'radiushotel-dynamic', $this->minify_css( $dynamic_css ) );
	}

	/**
	 * Minify CSS
	 *
	 * @param $css
	 *
	 * @return array|string|string[]|null
	 */
	function minify_css( $css ) {
		$css = preg_replace( '/\/\*[^*]*\*+([^\/][^*]*\*+)*\//', '', $css ); // Remove comments
		$css = preg_replace( '/\s+/', ' ', $css ); // Remove multiple spaces
		$css = preg_replace( '/\s*([\{\};])\s*/', '$1', $css ); // Remove spaces around { } ; : ,

		return $css;
	}

	/**
	 * Make Inline CSS
	 *
	 * @return false|string
	 */
	private function inline_style() {
		ob_start();
		$this->root_css();
		?>

        body {
        color: var(--radiushotel-body-color);
        }

		<?php
		$this->dark_css();
		$this->site_fonts();
		$this->topbar_css();
		$this->header_css();
		$this->banner_css();
		$this->content_padding_css();
		$this->footer_css();
		$this->site_background();

		return ob_get_clean();
	}

	/**
	 * Print the :root CSS variables built from the customizer colors and sizes.
	 * Shared by the front-end and the block editor.
	 *
	 * @return void
	 */
	protected function root_css() {
		$primary_color     = radiushotel_option( 'radiushotel_primary_color', '#FF1212' );
		$primary_soft      = radiushotel_option( 'radiushotel_primary_soft', '#FFEEEA' );
		$primary_dark      = radiushotel_option( 'radiushotel_primary_dark', '#da0c0c' );
		$primary_light     = radiushotel_option( 'radiushotel_primary_light', '#ff3838' );
		$secondary_color   = radiushotel_option( 'radiushotel_secondary_color', '#111111' );
		$body_bg_color     = radiushotel_option( 'radiushotel_body_bg_color', '#FFFFFF' );
		$body_color        = radiushotel_option( 'radiushotel_body_color', '#343C4D' );
		$border_color      = radiushotel_option( 'radiushotel_border_color', '#e7e7e7' );
		$title_color       = radiushotel_option( 'radiushotel_title_color', '#111111' );
		$menu_color        = radiushotel_option( 'radiushotel_menu_color', '#111111' );
		$rating_color      = radiushotel_option( 'radiushotel_rating_color', '#F9BA19' );
		$button_color      = radiushotel_option( 'radiushotel_button_color', '#ffffff' );
		$button_text_color = radiushotel_option( 'radiushotel_button_text_color', '#00030C' );
		$meta_color        = radiushotel_option( 'radiushotel_meta_color', '#47494c' );
		$meta_light        = radiushotel_option( 'radiushotel_meta_light', '#d3d9e1' );
		$gray_color        = radiushotel_option( 'radiushotel_gray', '#d0d2d5' );
		$gray_light        = radiushotel_option( 'radiushotel_gray_light', '#f8f8f8' );
		$gray_dark         = radiushotel_option( 'radiushotel_gray_dark', '#7a7d81' );
		$mouse_border      = radiushotel_option( 'radiushotel_mouse_border_color', '#4b4e5d' );
		$mouse_hovered     = radiushotel_option( 'radiushotel_mouse_hovered_color', '#4b4e5d' );
		$gradient_color    = radiushotel_option( 'radiushotel_gradient_color', 'linear-gradient(117deg, #ff11d1 0%, #2758ff 50%, #08f7af 100%) )' );

		// Transparent Menu
		$tr_menu_color  = radiushotel_option( 'radiushotel_tr_menu_color', '#FFFFFF' );
		$tr_menu_active = radiushotel_option( 'radiushotel_tr_menu_active_color', $primary_light );

		$container_width = radiushotel_option( 'container_width', '1280' );

		$radiushotel_radius     = radiushotel_option( 'radiushotel_radius' );
		$radiushotel_btn_radius = radiushotel_option( 'radiushotel_btn_radius' );
		//phpcs:disable
		?>

        :root {
        --radiushotel-primary-color: <?php echo esc_html( $primary_color ); ?>;
        --radiushotel-primary-soft: <?php echo esc_html( $primary_soft ); ?>;
        --radiushotel-primary-dark: <?php echo esc_html( $primary_dark ); ?>;
        --radiushotel-primary-light: <?php echo esc_html( $primary_light ); ?>;
        --radiushotel-secondary-color: <?php echo esc_html( $secondary_color ); ?>;
        --radiushotel-body-bg-color: <?php echo esc_html( $body_bg_color ); ?>;
        --radiushotel-body-color: <?php echo esc_html( $body_color ); ?>;
        --radiushotel-border-color: <?php echo esc_html( $border_color ); ?>;
        --radiushotel-title-color: <?php echo esc_html( $title_color ); ?>;
        --radiushotel-menu-color: <?php echo esc_html( $menu_color ); ?>;
        --radiushotel-rating-color: <?php echo esc_html( $rating_color ); ?>;
        --radiushotel-button-color: <?php echo esc_html( $button_color ); ?>;
        --radiushotel-button-text-color: <?php echo esc_html( $button_text_color ); ?>;
        --radiushotel-meta-color: <?php echo esc_html( $meta_color ); ?>;
        --radiushotel-meta-light: <?php echo esc_html( $meta_light ); ?>;
        --radiushotel-gray: <?php echo esc_html( $gray_color ); ?>;
        --radiushotel-gray-light: <?php echo esc_html( $gray_light ); ?>;
        --radiushotel-gray-dark: <?php echo esc_html( $gray_dark ); ?>;
        --radiushotel-tr-1: <?php echo esc_html( "rgba(0, 0, 0, 0.1)" ); ?>;
        --radiushotel-tr-2: <?php echo esc_html( "rgba(0, 0, 0, 0.2)" ); ?>;
        --radiushotel-tr-3: <?php echo esc_html( "rgba(0, 0, 0, 0.3)" ); ?>;
        --radiushotel-body-rgb: <?php echo esc_html( Fns::hex2rgb( $body_color ) ); ?>;
        --radiushotel-title-rgb: <?php echo esc_html( Fns::hex2rgb( $title_color ) ); ?>;
        --radiushotel-primary-rgb: <?php echo esc_html( Fns::hex2rgb( $primary_color ) ); ?>;
        --radiushotel-secondary-rgb: <?php echo esc_html( Fns::hex2rgb( $secondary_color ) ); ?>;
        --radiushotel-container-width: <?php echo( $container_width < 992 ? 992 : $container_width ); ?>px;
        --radiushotel-tr-menu: <?php echo esc_html( $tr_menu_color ); ?>;
        --radiushotel-tr-menu-hover: <?php echo esc_html( $tr_menu_active ); ?>;
        --radiushotel-gradient-color: <?php echo esc_html( $gradient_color ); ?>;
        --radiushotel-radius: <?php echo esc_html( $radiushotel_radius ); ?>;
        --radiushotel-btn-radius:<?php echo esc_html( $radiushotel_btn_radius ); ?>;
        --mouse-border-color: <?php echo esc_html( $mouse_border ); ?>;
        --mouse-hovered-color: <?php echo esc_html( $mouse_hovered ); ?>;
        }
		<?php
		//phpcs:enable
	}

	/**
	 * Dark palette: html[data-theme="dark"] (set by ColorScheme's head script)
	 * overrides the theme's colour variables, and the ones Raw Addons and
	 * RadiusHotel Core read, so every part of the page follows without its own rules.
	 *
	 * @return void
	 */
	protected function dark_css() {
		if ( ! class_exists( '\\RadiusHotel\\Custom\\ColorScheme' ) || ! ColorScheme::enabled() ) {
			return;
		}
		$c = [
			'bg'      => radiushotel_option( 'radiushotel_dark_bg', '#0F1115' ),
			'surface' => radiushotel_option( 'radiushotel_dark_surface', '#171A20' ),
			'alt'     => radiushotel_option( 'radiushotel_dark_surface_alt', '#1F232A' ),
			'title'   => radiushotel_option( 'radiushotel_dark_title', '#F3F4F6' ),
			'text'    => radiushotel_option( 'radiushotel_dark_text', '#C4C8CF' ),
			'meta'    => radiushotel_option( 'radiushotel_dark_meta', '#8D939D' ),
			'border'  => radiushotel_option( 'radiushotel_dark_border', '#2B3038' ),
		];
		$c = array_map( 'esc_html', $c );
		//phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		?>
        html[data-theme="dark"] {
        color-scheme: dark;
        --radiushotel-body-bg-color: <?php echo $c['bg']; ?>;
        --radiushotel-surface: <?php echo $c['surface']; ?>;
        --radiushotel-body-color: <?php echo $c['text']; ?>;
        --radiushotel-title-color: <?php echo $c['title']; ?>;
        --radiushotel-menu-color: <?php echo $c['title']; ?>;
        --radiushotel-border-color: <?php echo $c['border']; ?>;
        --radiushotel-meta-color: <?php echo $c['meta']; ?>;
        --radiushotel-meta-light: <?php echo $c['border']; ?>;
        --radiushotel-gray: <?php echo $c['border']; ?>;
        --radiushotel-gray-light: <?php echo $c['alt']; ?>;
        --radiushotel-gray-dark: <?php echo $c['meta']; ?>;
        --radiushotel-button-color: <?php echo $c['surface']; ?>;
        --radiushotel-button-text-color: <?php echo $c['title']; ?>;
        --radiushotel-body-rgb: <?php echo esc_html( Fns::hex2rgb( $c['text'] ) ); ?>;
        --radiushotel-title-rgb: <?php echo esc_html( Fns::hex2rgb( $c['title'] ) ); ?>;
        --radiushotel-tr-1: rgba(255, 255, 255, 0.08);
        --radiushotel-tr-2: rgba(255, 255, 255, 0.14);
        --radiushotel-tr-3: rgba(255, 255, 255, 0.2);
        /* Raw Addons widgets */
        --raw-addons-title-color: <?php echo $c['title']; ?>;
        --raw-addons-border-color: <?php echo $c['border']; ?>;
        --raw-addons-meta-color: <?php echo $c['meta']; ?>;
        --raw-addons-meta-light: <?php echo $c['border']; ?>;
        --raw-addons-gray10: <?php echo $c['alt']; ?>;
        --raw-addons-surface: <?php echo $c['surface']; ?>;
        --raw-addons-text-color: <?php echo $c['text']; ?>;
        }
        html[data-theme="dark"] body {
        background-color: var(--radiushotel-body-bg-color);
        }
        /* Switch every colour at once: some elements carry long (or delayed) transitions. */
        html.ns-switching, html.ns-switching *, html.ns-switching *::before, html.ns-switching *::after {
        transition: none !important;
        }
        /* Elementor Site Settings: only the global Text colour is body text by definition;
           Primary/Secondary/Accent are brand colours and stay. */
        html[data-theme="dark"] [class*="elementor-kit-"] {
        --e-global-color-text: <?php echo $c['text']; ?>;
        color: var(--radiushotel-body-color);
        background-color: var(--radiushotel-body-bg-color);
        }
		<?php
		//phpcs:enable
	}

	/**
	 * Topbar Style
	 *
	 * @return void
	 */
	protected function topbar_css() {
		$_topbar_active_color = radiushotel_option( 'radiushotel_topbar_active_color' );
		echo self::css( 'body .site-header .radiushotel-topbar .topbar-container *:not(.dropdown-menu *)', 'color', 'radiushotel_topbar_color' );
		echo self::css( 'body .site-header .radiushotel-topbar .topbar-container svg:not(.dropdown-menu svg)', 'fill', 'radiushotel_topbar_color' );

		if ( ! empty( $_topbar_active_color ) ) :
			?>
            body .site-header .radiushotel-topbar .topbar-container a:hover:not(.dropdown-menu a:hover),
            body .radiushotel-topbar #topbar-menu ul ul li.current_page_item > a,
            body .radiushotel-topbar #topbar-menu ul ul li.current-menu-ancestor > a,
            body .radiushotel-topbar #topbar-menu ul.radiushotel-topbar-menu > li.current-menu-item > a,
            body .radiushotel-topbar #topbar-menu ul.radiushotel-topbar-menu > li.current-menu-ancestor > a {
            color: <?php echo esc_attr( $_topbar_active_color ); ?>;
            }

            body .site-header .radiushotel-topbar .topbar-container a:hover:not(.dropdown-menu a:hover svg) svg,
            body .radiushotel-topbar #topbar-menu ul ul li.current-menu-ancestor > a svg,
            body .radiushotel-topbar #topbar-menu ul.radiushotel-topbar-menu > li.current-menu-item > a svg,
            body .radiushotel-topbar #topbar-menu ul.radiushotel-topbar-menu > li.current-menu-ancestor > a svg {
            fill: <?php echo esc_attr( $_topbar_active_color ); ?>;
            }
		<?php endif; ?>

		<?php
		echo self::css( 'body .radiushotel-topbar', 'background-color', 'radiushotel_topbar_bg_color' );
	}

	/**
	 * Menu Color Style
	 *
	 * @return void
	 */
	protected function header_css() {
		// Logo CSS
		$logo_width        = '';
		$logo_mobile_width = '';

		$logo_dimension        = radiushotel_option( 'radiushotel_logo_width_height' );
		$logo_mobile_dimension = radiushotel_option( 'radiushotel_mobile_logo_width_height' );
		$menu_border_bottom    = radiushotel_option( 'radiushotel_menu_border_color' );

		if ( strpos( $logo_dimension, ',' ) ) {
			$logo_width = explode( ',', $logo_dimension );
		}
		if ( strpos( $logo_mobile_dimension, ',' ) ) {
			$logo_mobile_width = explode( ',', $logo_mobile_dimension );
		}

		// Default Menu
		$_menu_color        = radiushotel_option( 'radiushotel_menu_color' );
		$_menu_active_color = radiushotel_option( 'radiushotel_menu_active_color' );
		$_menu_bg_color     = radiushotel_option( 'radiushotel_menu_bg_color' );
		$_sub_menu_bg_color = radiushotel_option( 'radiushotel_sub_menu_bg_color' );

		$_header_border      = radiushotel_option( 'radiushotel_header_border' );
		$_breadcrumb_border  = radiushotel_option( 'radiushotel_breadcrumb_border' );
		$_preloader_bg_color = radiushotel_option( 'preloader_bg_color' );
		?>

		<?php // Header Logo CSS ?>
		<?php
		if ( Opt::$header_width == 'full' ) :
			$h_width = '100%';
			if ( ( $header_width = radiushotel_option( 'radiushotel_header_max_width' ) ) > 768 ) {
				$h_width = $header_width . 'px';
			}
			?>
            .header-container,
            .topbar-container {
            width: <?php echo esc_attr( $h_width ); ?>;
            max-width: 100%;
            }
		<?php endif; ?>

		<?php if ( ! empty( $logo_width ) ) : ?>
            .site-branding .site-logo {
            max-width: <?php echo esc_attr( $logo_width[0] ?? '100%' ); ?>;
            max-height: <?php echo esc_attr( $logo_width[1] ?? 'auto' ); ?>;
            object-fit: contain;
            }
		<?php endif; ?>

		<?php
		if ( ! empty( $logo_mobile_width ) ) :
			?>
            .site-branding .site-mobile-logo {
            max-width: <?php echo esc_attr( $logo_mobile_width[0] ?? '100%' ); ?>;
            max-height: <?php echo esc_attr( $logo_mobile_width[1] ?? 'auto' ); ?>;
            object-fit: contain;
            }
		<?php endif; ?>

		<?php // Default Header ?>
		<?php if ( ! empty( $_menu_color ) ) : ?>
            body .main-header-section .radiushotel-navigation ul li a,
            body .radiushotel-offcanvas-drawer ul.menu li a {
            color: <?php echo esc_attr( $_menu_color ); ?>;
            }
            body .main-header-section svg {
            fill: <?php echo esc_attr( $_menu_color ); ?>;
            }
            body .ham-burger .btn-hamburger span,
            body .menu-icon-wrapper .has-separator li:not(:last-child):after {
            background-color: <?php echo esc_attr( $_menu_color ); ?>;
            }
		<?php endif; ?>

		<?php if ( ! empty( $_menu_active_color ) ) : ?>
            body .main-header-section .radiushotel-navigation ul li a:hover,
            body .main-header-section .radiushotel-navigation ul li.current-menu-item > a,
            body .main-header-section .radiushotel-navigation ul li.current-menu-ancestor > a,
            body .radiushotel-offcanvas-drawer ul li.current-menu-ancestor > a,
            body .radiushotel-offcanvas-drawer ul.menu li a:hover {
            color: <?php echo esc_attr( $_menu_active_color ); ?>;
            }
            body .main-header-section .radiushotel-navigation ul li.current-menu-item > a svg,
            body .main-header-section .radiushotel-navigation ul li.current-menu-ancestor > a svg {
            fill: <?php echo esc_attr( $_menu_active_color ); ?>;
            }
            body .menu-icon-wrapper .menu-bar:hover .btn-hamburger span {
            background-color: <?php echo esc_attr( $_menu_active_color ); ?>;
            }
            body .main-header-section a:hover [class*=radiushotel-icon] svg {
            fill: <?php echo esc_attr( $_menu_active_color ); ?>;
            }
		<?php endif; ?>

		<?php if ( ! empty( $_menu_bg_color ) ) : ?>
            body .main-header-section {
            background-color: <?php echo esc_attr( $_menu_bg_color ); ?>;
            }
		<?php endif; ?>

		<?php if ( ! empty( $_sub_menu_bg_color ) ) : ?>
            body .radiushotel-navigation ul > li > ul,
            body .radiushotel-navigation ul li.mega-menu > ul.dropdown-menu{
            background-color: <?php echo esc_attr( $_sub_menu_bg_color ); ?>;
            }
		<?php endif; ?>

		<?php if ( ! empty( $_tr_menu_active_color ) ) : ?>
            body.has-trheader .site-header .radiushotel-navigation ul li a:hover,
            body.has-trheader .site-header .radiushotel-navigation ul li.current-menu-item > a,
            body.has-trheader .site-header .radiushotel-navigation ul li.current-menu-ancestor > a {
            color: <?php echo esc_attr( $_tr_menu_active_color ); ?>
            }
            body.has-trheader .menu-icon-wrapper .menu-bar:hover .btn-hamburger span {
            background-color: <?php echo esc_attr( $_tr_menu_active_color ); ?> !important;
            }
            body.has-trheader .main-header-section a:hover [class*=radiushotel-icon] svg,
            body.has-trheader .site-header .radiushotel-navigation ul li.current-menu-ancestor > a svg,
            body.has-trheader .site-header .radiushotel-navigation ul li.current-menu-item > a svg {
            fill: <?php echo esc_attr( $_tr_menu_active_color ); ?>
            }
		<?php endif; ?>
		<?php if ( ! empty( $menu_border_bottom ) ) : ?>
            body .radiushotel-topbar,
            body .main-header-section,
            body .radiushotel-breadcrumb-wrapper {
            border-bottom-color: <?php echo esc_attr( $menu_border_bottom ); ?>;
            }
		<?php endif; ?>

		<?php if ( ! $_header_border ) : ?>
            body .main-header-section {border-bottom: none;}
		<?php endif; ?>
		<?php if ( ! $_breadcrumb_border ) : ?>
            body .radiushotel-breadcrumb-wrapper {border-bottom: none;}
		<?php endif; ?>

		<?php if ( ! empty( $_preloader_bg_color ) ) : ?>
            #preloader {
            background-color: <?php echo esc_attr( $_preloader_bg_color ); ?>;
            }
		<?php endif; ?>

		<?php
	}

	/**
	 * Breadcrumb CSS
	 *
	 * @return void
	 */
	protected function banner_css() {
		$breadcrumb_color              = radiushotel_option( 'radiushotel_breadcrumb_color' );
		$radiushotel_breadcrumb_hover       = radiushotel_option( 'radiushotel_breadcrumb_hover' );
		$breadcrumb_active             = radiushotel_option( 'radiushotel_breadcrumb_active' );
		$radiushotel_breadcrumb_title_color = radiushotel_option( 'radiushotel_breadcrumb_title_color' );
		$radiushotel_banner_overlay         = radiushotel_option( 'radiushotel_banner_overlay' );

		$radiushotel_banner_height         = radiushotel_option( 'radiushotel_banner_height' );
		$radiushotel_banner_padding_top    = radiushotel_option( 'radiushotel_banner_padding_top' );
		$radiushotel_banner_padding_bottom = radiushotel_option( 'radiushotel_banner_padding_bottom' );

		if ( ! empty( $radiushotel_banner_height ) ) {
			?>
            .radiushotel-breadcrumb-wrapper {
            height: <?php echo esc_attr( $radiushotel_banner_height ); ?>px;
            }
			<?php
		}

		if ( ! empty( $radiushotel_breadcrumb_title_color ) ) {
			?>
            .radiushotel-breadcrumb-wrapper .entry-title {
            color: <?php echo esc_attr( $radiushotel_breadcrumb_title_color ); ?> !important;
            }
			<?php
		}

		if ( ! empty( $radiushotel_banner_overlay ) ) {
			?>
            .radiushotel-breadcrumb-wrapper.has-bg::before {
            background-color: <?php echo esc_attr( $radiushotel_banner_overlay ); ?>;
            }
			<?php
		}

		if ( ! empty( $breadcrumb_color ) ) {
			?>
            .radiushotel-breadcrumb-wrapper .breadcrumb a,
            .radiushotel-breadcrumb-wrapper .entry-breadcrumb span a,
            .radiushotel-breadcrumb-wrapper .entry-breadcrumb .dvdr {
            color: <?php echo esc_attr( $breadcrumb_color ); ?>;
            }
			<?php
		}

		if ( ! empty( $radiushotel_breadcrumb_hover ) ) {
			?>
            .radiushotel-breadcrumb-wrapper .breadcrumb a:hover,
            .radiushotel-breadcrumb-wrapper .entry-breadcrumb span a:hover {
            color: <?php echo esc_attr( $radiushotel_breadcrumb_hover ); ?>;
            }
			<?php
		}

		if ( ! empty( $breadcrumb_active ) ) {
			?>
            .radiushotel-breadcrumb-wrapper .breadcrumb li.active .title,
            .radiushotel-breadcrumb-wrapper .breadcrumb a:hover,
            .radiushotel-breadcrumb-wrapper .entry-breadcrumb span a:hover,
            .radiushotel-breadcrumb-wrapper .entry-breadcrumb .current-item,
            .has-trheader .radiushotel-breadcrumb-wrapper .breadcrumb li.active .title,
            .has-trheader .radiushotel-breadcrumb-wrapper .breadcrumb a:hover {
            color: <?php echo esc_attr( $breadcrumb_active ); ?>;
            }
			<?php
		}

		if ( ! empty( Opt::$banner_color ) ) {
			?>
            .radiushotel-breadcrumb-wrapper,
            .radiushotel-banner-2 .radiushotel-breadcrumb-wrapper {
            background-color: <?php echo esc_attr( Opt::$banner_color ); ?>;
            }
			<?php
		}

		if ( ! empty( $radiushotel_banner_padding_top ) ) {
			?>
            .radiushotel-breadcrumb-wrapper {
            padding-top: <?php echo esc_attr( $radiushotel_banner_padding_top ); ?>px !important;
            }
			<?php
		}

		if ( ! empty( $radiushotel_banner_padding_bottom ) ) {
			?>
            .radiushotel-breadcrumb-wrapper {
            padding-bottom: <?php echo esc_attr( $radiushotel_banner_padding_bottom ); ?>px !important;
            }
			<?php
		}
	}

	/**
	 * Content CSS
	 *
	 * @return void
	 */
	protected function content_padding_css() {
		// #primary: the page's own spacing (Page Layout box) wins over the theme's banner / no-banner defaults.
		if ( ! empty( Opt::$padding_top ) && 'default' !== Opt::$padding_top ) {
			?>
            #primary.content-area {padding-top: <?php echo esc_attr( Opt::$padding_top ); ?>px;}
			<?php
		}

		if ( ! empty( Opt::$padding_bottom ) && 'default' !== Opt::$padding_bottom ) {
			?>
            #primary.content-area {padding-bottom: <?php echo esc_attr( Opt::$padding_bottom ); ?>px;}
			<?php
		}
	}

	/**
	 * Footer CSS
	 *
	 * @return void
	 */
	protected function footer_css() {
		if ( radiushotel_option( 'radiushotel_footer_width' ) && radiushotel_option( 'radiushotel_footer_max_width' ) > 1400 ) {
			echo self::css( '.site-footer .footer-container', 'width', 'radiushotel_footer_max_width', 'px;max-width: 100%' );
		}
		echo self::css( 'body .site-footer *:not(a), body .site-footer .widget', 'color', 'radiushotel_footer_text_color' );
		echo self::css( 'body .site-footer .footer-sidebar a, body .site-footer .footer-sidebar .widget a, body .site-footer .footer-sidebar .phone-no a', 'color', 'radiushotel_footer_link_color' );
		echo self::css( 'body .site-footer a:hover, body .site-footer .footer-sidebar a:hover', 'color', 'radiushotel_footer_link_hover_color' );
		echo self::css( 'body .site-footer .footer-widgets-wrapper', 'background-color', 'radiushotel_footer_bg' );
		echo self::css( 'body .site-footer .widget :is(td, th, select, .search-box)', 'border-color', 'radiushotel_footer_input_border_color' );
		echo self::css( 'body .site-footer .widget-title', 'color', 'radiushotel_footer_widget_title_color' );
		echo self::css( 'body .site-footer .footer-copyright-wrapper, body .site-footer label, body .footer-copyright-wrapper .copyright-text', 'color', 'radiushotel_copyright_text_color' );
		echo self::css( 'body .site-footer .footer-copyright-wrapper a', 'color', 'radiushotel_copyright_link_color' );
		echo self::css( 'body .site-footer .footer-copyright-wrapper a:hover', 'color', 'radiushotel_copyright_link_hover_color' );
		echo self::css( 'body .site-footer .footer-copyright-wrapper', 'background-color', 'radiushotel_copyright_bg' );
	}

	/**
	 * Load site fonts
	 *
	 * @return void
	 */
	protected function site_fonts() {
		$typo_body           = json_decode( radiushotel_option( 'radiushotel_body_typo' ), true );
		$typo_menu           = json_decode( radiushotel_option( 'radiushotel_menu_typo' ), true );
		$typo_heading        = json_decode( radiushotel_option( 'radiushotel_all_heading_typo' ), true );
		$body_font_family    = $typo_body['font'] ?? 'Urbanist';
		$heading_font_family = $typo_heading['font'] ?? $body_font_family;
		?>
        :root{
        --radiushotel-body-font: '<?php echo esc_html( $typo_body['font'] ); ?>', sans-serif;
        --radiushotel-body-fs: <?php echo esc_html( $typo_body['size'] ); ?>px;
        --radiushotel-heading-font: '<?php echo esc_html( $heading_font_family ); ?>', sans-serif;
		<?php if ( ! empty( $typo_heading['regularweight'] ) ) : ?>
        --radiushotel-heading-fw: <?php echo esc_html( $typo_heading['regularweight'] ); ?>;
		<?php endif; ?>
        --radiushotel-menu-font: '<?php echo esc_html( $typo_body['font'] ); ?>', sans-serif;
        }

		<?php
		echo self::font_css( 'body', $typo_body );
		echo self::font_css( '.site-header', [ 'font' => $typo_menu['font'] ] );
		echo self::font_css(
			'.radiushotel-navigation ul li a',
			[
				'size'          => $typo_menu['size'],
				'regularweight' => $typo_menu['regularweight'],
				'lineheight'    => $typo_menu['lineheight'],
			]
		);
		echo self::font_css(
			'.h1,.h2,.h3,.h4,.h5,.h6,h1,h2,h3,h4,h5,h6',
			[
				'font'          => $typo_heading['font'],
				'regularweight' => $typo_heading['regularweight'],
			]
		);

		$heading_fonts = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ];
		foreach ( $heading_fonts as $heading ) {
			$font = json_decode( radiushotel_option( "radiushotel_heading_{$heading}_typo" ), true );
			if ( ! empty( $font['font'] ) ) {
				$selector = "$heading, .$heading";
				echo self::font_css( $selector, $font );
			}
		}
	}

	/**
	 * CSS variables for the block editor.
	 * style-editor.css reads these, so the editor follows the same customizer colors and typography as the front-end.
	 *
	 * @param string $content_width Content column width in px.
	 *
	 * @return string
	 */
	public function editor_css( $content_width ) {
		$typo_body    = json_decode( radiushotel_option( 'radiushotel_body_typo' ), true ) ?: [];
		$typo_heading = json_decode( radiushotel_option( 'radiushotel_all_heading_typo' ), true ) ?: [];

		$vars = [
			'--radiushotel-content-width' => absint( $content_width ) . 'px',
			'--radiushotel-body-font'     => ! empty( $typo_body['font'] ) ? "'{$typo_body['font']}', sans-serif" : '',
			'--radiushotel-body-fs'       => ! empty( $typo_body['size'] ) ? $typo_body['size'] . 'px' : '',
			'--radiushotel-body-lh'       => ! empty( $typo_body['lineheight'] ) ? $typo_body['lineheight'] . 'px' : '',
			'--radiushotel-body-fw'       => $typo_body['regularweight'] ?? '',
			'--radiushotel-heading-font'  => ! empty( $typo_heading['font'] ) ? "'{$typo_heading['font']}', sans-serif" : '',
			'--radiushotel-heading-fw'    => $typo_heading['regularweight'] ?? '',
		];

		// Same rule as site_fonts(): a single heading's typography applies only when its font is set.
		foreach ( [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ] as $heading ) {
			$font = json_decode( radiushotel_option( "radiushotel_heading_{$heading}_typo" ), true );
			if ( empty( $font['font'] ) ) {
				continue;
			}
			$vars["--radiushotel-{$heading}-font"] = 'Inherit' !== $font['font'] ? "'{$font['font']}', sans-serif" : '';
			$vars["--radiushotel-{$heading}-fw"]   = $font['regularweight'] ?? '';
			$vars["--radiushotel-{$heading}-fs"]   = ! empty( $font['size'] ) ? $font['size'] . 'px' : '';
			$vars["--radiushotel-{$heading}-lh"]   = ! empty( $font['lineheight'] ) ? $font['lineheight'] . 'px' : '';
		}

		ob_start();
		$this->root_css();
		echo ':root{';
		foreach ( array_filter( $vars ) as $name => $value ) {
			echo esc_html( $name ) . ':' . preg_replace( '/[;{}<>\\\\]/', '', wp_strip_all_tags( $value ) ) . ';'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '}';

		return $this->minify_css( ob_get_clean() );
	}

	/**
	 * Generate CSS
	 *
	 * @param $selector
	 * @param $property
	 * @param $theme_mod
	 *
	 * @return string|void
	 */
	public static function css( $selector, $property, $theme_mod, $after_css = '' ) {
		$theme_mod = self::css_value( radiushotel_option( $theme_mod ) );

		if ( '' !== $theme_mod ) {
			return sprintf( '%s { %s:%s%s; }', $selector, $property, $theme_mod, $after_css );
		}
	}

	/**
	 * Clean a setting before it goes into a CSS declaration:
	 * drop characters that could end the declaration or rule and add CSS of their own.
	 *
	 * @param mixed $value
	 *
	 * @return string
	 */
	public static function css_value( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}

		return trim( preg_replace( '/[{};<>\\\\]/', '', wp_strip_all_tags( (string) $value ) ) );
	}

	/**
	 * Font CSS
	 *
	 * @param $selector
	 * @param $property
	 * @param $theme_mod
	 * @param $after_css
	 *
	 * @return string
	 */
	public static function font_css( $selector, $font ) {
		$css = '';
		$css .= $selector . '{'; // Start CSS
		$css .= ! empty( $font['font'] ) ? 'font-family: ' . self::css_value( $font['font'] ) . ', sans-serif;' : '';
		$css .= ! empty( $font['size'] ) ? 'font-size: ' . (float) $font['size'] . 'px;' : '';
		$css .= ! empty( $font['lineheight'] ) ? 'line-height: ' . (float) $font['lineheight'] . 'px;' : '';
		$css .= ! empty( $font['regularweight'] ) ? 'font-weight: ' . self::css_value( $font['regularweight'] ) . ';' : '';
		$css .= '}'; // End CSS

		return $css;
	}

	/**
	 * Site background
	 *
	 * @return string
	 */
	function site_background() {
		if ( ! empty( Opt::$pagebgimg ) ) {
			$bg = wp_get_attachment_image_src( Opt::$pagebgimg, 'full' );
			if ( ! empty( $bg[0] ) ) {
				?>
                body {
                background-image: url(<?php echo esc_url( $bg[0] ); ?>);
                background-repeat: repeat;
                background-position: top center;
                background-size: 100%;
                }
				<?php
			}
		}
		if ( ! empty( Opt::$pagebgcolor ) && 'default' !== Opt::$pagebgcolor ) {
			?>
            body {
            background-color: <?php echo esc_attr( Opt::$pagebgcolor ); ?>;
            }
			<?php
		}
	}

}
