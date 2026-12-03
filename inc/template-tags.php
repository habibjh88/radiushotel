<?php
/**
 * Helpers methods
 * List all your static functions you wish to use globally on your theme
 *
 * @package radiushotel
 */

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Modules\Breadcrumb;
use RadiusHotel\Modules\PostMeta;
use RadiusHotel\Modules\Svg;
use RadiusHotel\Modules\Thumbnail;
use RadiusHotel\Options\Opt;
use RadiusHotel\Helpers\Fns;
use RadiusHotel\Modules\PostShare;

/*Allow HTML for the kses post*/
function radiushotel_html( $html, $context = '', $echo = true ) {
	// Define reusable tag configurations
	$base_tags = [
		'a'      => [
			'href'   => [],
			'class'  => [],
			'rel'    => [],
			'title'  => [],
			'target' => [],
		],
		'b'      => [],
		'img'    => [
			'src'    => [],
			'alt'    => [],
			'class'  => [],
			'width'  => [],
			'height' => [],
			'srcset' => [],
		],
		'p'      => [ 'class' => [] ],
		'span'   => [
			'class' => [],
			'style' => [],
			'title' => [],
		],
		'strong' => [],
		'br'     => [],
	];

	// Context-specific tag adjustments
	$tags_by_context = [
		'plain'       => [
			'a'    => [ 'href' => [] ],
			'b'    => [],
			'span' => [ 'class' => [] ],
			'p'    => [ 'class' => [] ],
		],
		'social'      => [
			'a' => [ 'href' => [] ],
			'b' => [],
		],
		'allow_link'  => array_merge( $base_tags, [ 'img' => $base_tags['img'] ] ),
		'allow_title' => array_merge(
			$base_tags,
			[
				'strong' => [],
				'br'     => [],
			]
		),
		'default'     => array_merge(
			$base_tags,
			[
				'abbr'       => [ 'title' => [] ],
				'blockquote' => [ 'cite' => [] ],
				'code'       => [],
				'del'        => [
					'datetime' => [],
					'title'    => [],
				],
				'div'        => [
					'class' => [],
					'style' => [],
					'title' => [],
					'id'    => [],
				],
				'h1'         => [
					'class' => [],
					'style' => [],
					'title' => [],
					'id'    => [],
				],
				'h2'         => [
					'class' => [],
					'style' => [],
					'title' => [],
					'id'    => [],
				],
				'h3'         => [
					'class' => [],
					'style' => [],
					'title' => [],
					'id'    => [],
				],
				'h4'         => [
					'class' => [],
					'style' => [],
					'title' => [],
					'id'    => [],
				],
				'h5'         => [
					'class' => [],
					'style' => [],
					'title' => [],
					'id'    => [],
				],
				'h6'         => [
					'class' => [],
					'style' => [],
					'title' => [],
					'id'    => [],
				],
				'i'          => [ 'class' => [] ],
				'li'         => [ 'class' => [] ],
				'ol'         => [ 'class' => [] ],
				'ul'         => [ 'class' => [] ],
				'iframe'     => [
					'class'                 => [],
					'id'                    => [],
					'name'                  => [],
					'src'                   => [],
					'title'                 => [],
					'frameBorder'           => [],
					'width'                 => [],
					'height'                => [],
					'scrolling'             => [],
					'allow'                 => [],
					'allowvr'               => [],
					'allowFullScreen'       => [],
					'webkitallowfullscreen' => [],
					'mozallowfullscreen'    => [],
					'loading'               => [],
				],
			]
		),
	];

	// Determine tags for the given context
	$tags = $tags_by_context[ $context ] ?? $tags_by_context['default'];

	// If echo is false, return the sanitized HTML
	if ( ! $echo ) {
		return wp_kses( $html, $tags );
	}

	// Echo the sanitized HTML
	echo wp_kses( $html, $tags );
}

if ( ! function_exists( 'radiushotel_html_all' ) ) {
	/**
	 * Prints HTMl.
	 *
	 * @param $html
	 * @param $allHtml
	 * @param $echo
	 *
	 * @return mixed|string|void
	 */
	function radiushotel_html_all( $html, $all_html = false, $echo = true ) {
		if ( ! $html ) {
			return;
		}

		$html   = stripslashes_deep( $html );
		$output = $all_html ? $html : wp_kses_post( $html );

		if ( $echo ) {
			echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} else {
			return $output;
		}
	}
}

if ( ! function_exists( 'radiushotel_custom_menu_cb' ) ) {
	/**
	 * Callback function for the main menu
	 *
	 * @param $args
	 *
	 * @return string|void
	 */
	function radiushotel_custom_menu_cb( $args ) {
		$args = wp_parse_args( (array) $args, [
			'theme_location'  => '',
			'menu_id'         => '',
			'menu_class'      => '',
			'container'       => '',
			'container_class' => '',
			'container_id'    => '',
			'before'          => '',
			'after'           => '',
			'link_before'     => '',
			'link_after'      => '',
			'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
			'echo'            => true,
		] );

		$add_menu_link = admin_url( 'nav-menus.php' );
		/* translators: %s: menu location name */
		$menu_text = sprintf( __( 'Add %s Menu', 'radiushotel' ), $args['theme_location'] );
		if ( ! current_user_can( 'manage_options' ) ) {
			$add_menu_link = home_url();
			$menu_text     = __( 'Home', 'radiushotel' );
		}

		// see wp-includes/nav-menu-template.php for available arguments
		$link = $args['link_before'] . '<a href="' . esc_url( $add_menu_link ) . '">' . $args['before'] . esc_html( $menu_text ) . $args['after'] . '</a>' . $args['link_after'];

		// We have a list
		$items_wrap = $args['items_wrap'];
		if ( false !== stripos( $items_wrap, '<ul' ) || false !== stripos( $items_wrap, '<ol' ) ) {
			$link = "<li>$link</li>";
		}

		$output    = sprintf( $items_wrap, esc_attr( $args['menu_id'] ), esc_attr( $args['menu_class'] ), $link );
		$container = $args['container'] ? tag_escape( $args['container'] ) : '';
		if ( $container ) {
			$output = '<' . $container . ' class="' . esc_attr( $args['container_class'] ) . '" id="' . esc_attr( $args['container_id'] ) . '">' . $output . '</' . $container . '>';
		}
		$echo = $args['echo'];

		if ( $echo ) {
			echo wp_kses_post( $output );
		}

		return $output;
	}
}

if ( ! function_exists( 'radiushotel_hamburger' ) ) {
	/**
	 * Hamburger menu
	 *
	 * @param $style
	 *
	 * @return string
	 */
	function radiushotel_hamburger() {
		$style = radiushotel_option( 'radiushotel_hamburger_style', '3' );
		switch ( $style ) {
			case '1':
				$icon = '<div class="radiushotel-hamburger style1"><span></span><span></span><span></span></div>';
				break;
			case '2':
				$icon = '<div class="radiushotel-hamburger style2"><span></span><span></span><span></span><span></span><span></span><span></span></div>';
				break;
			case '3':
				$icon = '<div class="radiushotel-hamburger style3"><span></span><span></span><span></span><span></span></div>';
				break;
			case '4':
				$icon = '<div class="radiushotel-hamburger style4"><span></span><span></span><span></span></div>';
				break;
		}

		return $icon;
	}
}

if ( ! function_exists( 'radiushotel_menu_icons_group' ) ) {
	/**
	 * Get menu icon group
	 *
	 * @return void
	 */
	function radiushotel_menu_icons_group( $args = [] ) {
		$default_args = [
			'hamburg'       => radiushotel_option( 'radiushotel_header_bar' ),
			'search'        => radiushotel_option( 'radiushotel_header_search' ),
			'login'         => radiushotel_option( 'radiushotel_header_login_link' ),
			'button'        => radiushotel_option( 'radiushotel_header_button_button' ),
			'button_label'  => radiushotel_option( 'radiushotel_header_button_label' ),
			'button_link'   => radiushotel_option( 'radiushotel_header_button_button_url' ),
			'has_separator' => radiushotel_option( 'radiushotel_header_separator' ),
			'scheme'        => class_exists( '\\RadiusHotel\\Custom\\ColorScheme' ) && \RadiusHotel\Custom\ColorScheme::has_switch(),
		];
		$args         = wp_parse_args( $args, $default_args );
		$has_button   = $args['button'] && $args['button_label'];
		$menu_classes = '';

		if ( $args['has_separator'] ) {
			$menu_classes .= 'has-separator ';
		}

		if ( $has_button ) {
			$menu_classes .= 'has-button ';
		}

		$has_hamburg = $args['hamburg'] ? 'has-hamburger' : 'no-hamburger';
		?>
		<div class="menu-icon-wrapper d-flex ml-auto align-items-center gap-15">
			<ul class="d-flex gap-20 align-items-center <?php echo esc_attr( $menu_classes ); ?>">
				<?php
				$icon_items = [];

				// No need the condition. Because it should show in the mobile by-default
				// $icon_items['hamburg'] = '<li class="' . $has_hamburg . '"><a class="menu-bar trigger-off-canvas" href="#"><svg class="ham_burger" viewBox="0 0 100 100" width="180"><path class="line top" d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20"/><path class="line middle" d="m 30,50 h 40"/><path class="line bottom" d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20"/></svg></a></li>';
				$icon_items['hamburg'] = '<li class="hamburger-icon ' . $has_hamburg . '"><a class="menu-bar trigger-off-canvas" href="#">' . radiushotel_hamburger() . '</a></li>';
				if ( $args['search'] ) {
					$icon_items['search'] = '<li class="radiushotel-search-popup"><a class="menu-search-bar radiushotel-search-trigger" href="#header-search" aria-label="search popup"><i class="raw-icon-search"></i></a></li>';
				}
				if ( $args['login'] ) {
					$login_icon          = radiushotel_option( 'radiushotel_get_login_label' ) ? "<i class='raw-icon-user'></i>" : radiushotel_option( 'radiushotel_get_login_label' );
					$login_url           = radiushotel_option( 'radiushotel_get_login_url' ) ? radiushotel_option( 'radiushotel_get_login_url' ) : wp_login_url();
					$icon_items['login'] = '<li class="radiushotel-user-login"><a href="' . esc_url( $login_url ) . '" aria-label="user login">' . $login_icon . '</a></li>';
				}
				if ( $args['scheme'] ) {
					$icon_items['scheme'] = '<li class="radiushotel-scheme-item">' . \RadiusHotel\Custom\ColorScheme::switch_html() . '</li>';
				}
				if ( $has_button ) {
					$icon_items['button'] = '<li class="radiushotel-button"><a class="btn" href="' . $args['button_link'] . '">' . $args['button_label'] . '</a></li>';
				}
				$icon_order = explode( ',', radiushotel_option( 'radiushotel_menu_icon_order' ) );
				$icon_order = array_map( 'trim', $icon_order );
				// An order saved before the switcher existed: put it before search (or the button).
				if ( isset( $icon_items['scheme'] ) && ! in_array( 'scheme', $icon_order, true ) ) {
					$at = array_search( 'search', $icon_order, true );
					$at = false === $at ? array_search( 'button', $icon_order, true ) : $at;
					array_splice( $icon_order, false === $at ? count( $icon_order ) : $at, 0, 'scheme' );
				}
				$button_pos = array_search( 'button', $icon_order );

				foreach ( $icon_order as $index => $icon ) {
					if ( ! isset( $icon_items[ $icon ] ) ) {
						continue;
					}
					$icon = $icon_items[ $icon ];
					if ( ( $button_pos - 1 ) == $index ) {
						$icon = str_replace( 'class="', 'class="button-prev ', $icon );
					}
					radiushotel_html_all( $icon );
				}
				?>
			</ul>
		</div>
		<?php
	}
}

if ( ! function_exists( 'radiushotel_require' ) ) {
	/**
	 * Require any file. If the file will available in the child theme, the file will load from the child theme
	 *
	 * @param $filename
	 * @param string $dir
	 *
	 * @return false|void
	 */
	function radiushotel_require( $filename, string $dir = 'inc' ) {
		$dir        = trailingslashit( $dir );
		$child_file = get_stylesheet_directory() . DIRECTORY_SEPARATOR . $dir . $filename;

		if ( file_exists( $child_file ) ) {
			$file = $child_file;
		} else {
			$file = get_template_directory() . DIRECTORY_SEPARATOR . $dir . $filename;
		}

		if ( file_exists( $file ) ) {
			require_once $file;
		} else {
			return false;
		}
	}
}

if ( ! function_exists( 'radiushotel_readmore_text' ) ) {
	/**
	 * Creates continue reading text.
	 *
	 * @return string
	 */
	function radiushotel_readmore_text() {
		$read_more_label = radiushotel_option( 'radiushotel_blog_read_more', 'Read More' );

		return sprintf(
			'%s <span class="screen-reader-text">%s</span>',
			esc_html( $read_more_label ),
			get_the_title()
		);
	}
}

if ( ! function_exists( 'radiushotel_get_file' ) ) {
	/**
	 * Get File Path
	 *
	 * @param $path
	 *
	 * @return string
	 */
	function radiushotel_get_file( $path, $return_path = false ): string {
		// A copy in the child theme wins. Check the file on disk, then return its path or URL.
		if ( get_stylesheet_directory() !== get_template_directory() && file_exists( get_stylesheet_directory() . $path ) ) {
			return ( $return_path ? get_stylesheet_directory() : get_stylesheet_directory_uri() ) . $path;
		}

		return ( $return_path ? get_template_directory() : get_template_directory_uri() ) . $path;
	}
}

if ( ! function_exists( 'radiushotel_get_img' ) ) {
	/**
	 * Get Image Path
	 *
	 * @param $filename
	 * @param $echo
	 * @param $image_meta
	 *
	 * @return string|void
	 */
	function radiushotel_get_img( $filename, $echo = false, $image_meta = '' ) {
		$path      = '/assets/images/' . $filename;
		$image_url = radiushotel_get_file( $path );

		if ( $echo ) {
			if ( ! strpos( $filename, '.svg' ) ) {
				$getimagesize = wp_getimagesize( radiushotel_get_file( $path, true ) );
				$image_meta   = $getimagesize[3] ?? $image_meta;
			}
			echo '<img ' . $image_meta . ' src="' . esc_url( $image_url ) . '"/>';
		} else {
			return $image_url;
		}
	}
}

if ( ! function_exists( 'radiushotel_get_css' ) ) {
	/**
	 * Get CSS Path
	 *
	 * @param $filename
	 * @param bool $check_rtl
	 *
	 * @return string
	 */
	function radiushotel_get_css( $filename, $check_rtl = false ) {
		$min    = WP_DEBUG ? '.css' : '.min.css';
		$is_rtl = $check_rtl && is_rtl() ? 'css-rtl' : 'css';
		$path   = "/assets/$is_rtl/" . $filename . $min;

		return radiushotel_get_file( $path );
	}
}

if ( ! function_exists( 'radiushotel_get_js' ) ) {
	/**
	 * Get JS Path
	 *
	 * @param $filename
	 *
	 * @return string
	 */
	function radiushotel_get_js( $filename ) {
		$path = '/assets/js/' . $filename . '.js';

		return radiushotel_get_file( $path );
	}
}

if ( ! function_exists( 'radiushotel_get_assets' ) ) {
	/**
	 * Get JS Path
	 *
	 * @param $filename
	 *
	 * @return string
	 */
	function radiushotel_get_assets( $filename, $return_path = false ) {
		$path = '/assets/' . $filename;

		return radiushotel_get_file( $path, $return_path );
	}
}

if ( ! function_exists( 'radiushotel_option' ) ) {
	/**
	 * Get Customize Options value by key
	 *
	 * @param $key
	 * @param $default
	 * @param $return_array //make an array explode by ',' comma
	 *
	 * @return false|mixed|string|string[]
	 */
	function radiushotel_option( $key, $default = '', $return_array = false ) {
		if ( ! empty( Opt::$options[ $key ] ) ) {
			$opt_val = Opt::$options[ $key ];
			if ( $return_array && $opt_val ) {
				$opt_val = explode( ',', trim( $opt_val, ', ' ) );
			}

			return $opt_val;
		}

		if ( $default ) {
			return $default;
		}

		return false;
	}
}

if ( ! function_exists( 'radiushotel_get_social_html' ) ) {
	/**
	 * Get Social markup
	 *
	 * @return void
	 */
	function radiushotel_get_social_html( $brand_color_or_bg = '' ) {
		ob_start();
		$icon_style = radiushotel_option( 'radiushotel_social_icon_style' );
		foreach ( Fns::get_socials() as $id => $item ) {
			if ( empty( $item['url'] ) ) {
				continue;
			}

			$icon_class = '';
			if ( 'color' === $brand_color_or_bg ) {
				$icon_class = $id . '-color';
			} elseif ( 'bg' == $brand_color_or_bg ) {
				$icon_class = $id . '-bg';
			}
			$icon = $id === 'twitter' ? 'twitter-x' : $id;
			?>
			<a class="social-link <?php echo esc_attr( $icon_class ); ?>" target="_blank" href="<?php echo esc_url( $item['url'] ); ?>"
			   aria-label="social link">
				<i class="raw-icon-<?php echo esc_attr( $icon ); ?>"></i>
			</a>
			<?php
		}

		echo ob_get_clean();
	}
}

if ( ! function_exists( 'radiushotel_site_logo' ) ) {
	/**
	 * Newfit Site Logo
	 */
	function radiushotel_site_logo( $logo_type = '', $custom_title = '' ) {
		$gradient_logo = radiushotel_option( 'radiushotel_gradient_logo' );
		$main_logo     = radiushotel_option( 'radiushotel_logo' );
		$logo_light    = radiushotel_option( 'radiushotel_logo_light' );
		$logo_light    = $logo_light ?: $main_logo;
		$logo_mobile   = radiushotel_option( 'radiushotel_logo_mobile' );
		$site_logo     = Opt::$has_tr_header ? $logo_light : $main_logo;

		$mobile_logo = $logo_mobile ?? $site_logo;
		$logo_class  = 'main-logo';
		$logo_class .= ! empty( $logo_mobile ) ? ' has-mobile-logo' : ' no-mobile-logo';
		$logo_class .= $gradient_logo ? ' radiushotel-gradient-text' : '';
		$site_title  = $custom_title ?: get_bloginfo( 'name', 'display' );

		if ( ! $site_logo && $mobile_logo ) {
			$site_logo = $mobile_logo;
		}
		if ( $logo_type ) {
			if ( $logo_type == 'mobile' ) {
				$site_logo  = $mobile_logo;
				$logo_light = $main_logo = null;
			} elseif ( $logo_type == 'light' ) {
				$site_logo   = $logo_light;
				$mobile_logo = $main_logo = null;
			} else {
				$site_logo   = $main_logo;
				$mobile_logo = $logo_light = null;
			}
		}

		?>

		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"
		   class="<?php echo esc_attr( $logo_class ); ?>">
			<?php
			if ( ! empty( $site_logo ) ) {
				echo wp_get_attachment_image( $site_logo, 'full', null, [ 'class' => 'site-logo site-main-logo' ] );
				if ( ! empty( $mobile_logo ) ) {
					echo wp_get_attachment_image( $mobile_logo, 'full', null, [ 'class' => 'site-mobile-logo site-main-logo' ] );
				}
			} else {
				echo esc_html( $site_title );
			}
			?>
		</a>

		<?php
	}
}

if ( ! function_exists( 'radiushotel_scroll_top' ) ) {
	/**
	 * Back-to-top button
	 *
	 * @return void
	 */
	function radiushotel_scroll_top() {
		if ( radiushotel_option( 'radiushotel_back_to_top' ) ) {
			?>
			<a href="#" class="scrollToTop"><i class="raw-icon-angle-small-up"></i></a>
			<?php
		}
	}
}

if ( ! function_exists( 'radiushotel_entry_footer' ) ) {
	/**
	 * RadiusHotel Entry Footer
	 *
	 * @return void
	 */
	function radiushotel_entry_footer( $label = '', $icon = 'raw-icon-arrow-right' ) {
		if ( empty( $label ) ) {
			$label = radiushotel_readmore_text();
		}
		?>
		<footer class="entry-footer radiushotel-button">
			<a class="btn post-read-more"
			   href="<?php echo esc_url( get_permalink() ); ?>">
				<?php radiushotel_html( $label, 'plain' ); ?>
				<i class="<?php echo esc_attr( $icon ); ?>"></i>
			</a>
		</footer>
		<?php
	}
}
if ( ! function_exists( 'radiushotel_single_entry_footer' ) ) {
	/**
	 * RadiusHotel Single Entry Footer
	 *
	 * @return void
	 */
	function radiushotel_single_entry_footer() {
		if ( ( has_tag() && radiushotel_option( 'radiushotel_single_tag_visibility' ) ) || radiushotel_option( 'radiushotel_single_share_visibility' ) ) {
			?>
			<footer class="entry-footer d-flex align-items-start justify-content-between">
				<?php
				$tags = PostMeta::posted_in( 'post_tag' );
				if ( radiushotel_option( 'radiushotel_single_tag_visibility' ) && $tags ) {
					?>
					<div class="post-tags">
						<?php
						if ( radiushotel_option( 'radiushotel_tags_label' ) ) {
							printf( "<span class='post-footer-label'>%s</span>", esc_html( radiushotel_option( 'radiushotel_tags_label' ) ) );
						}
						?>

						<div class="post-footer-meta">
							<?php Fns::print_html_all( $tags ); ?>
						</div>
					</div>
					<?php
				}
				if ( radiushotel_option( 'radiushotel_single_share_visibility' ) ) {
					?>
					<div class="post-share">
						<?php
						if ( radiushotel_option( 'radiushotel_social' ) ) {
							printf( "<span class='post-footer-label'>%s</span>", esc_html( radiushotel_option( 'radiushotel_social' ) ) );
						}
						?>
						<?php radiushotel_post_share(); ?>
					</div>
				<?php } ?>
			</footer>
			<?php
		}
	}
}

if ( ! function_exists( 'radiushotel_author_info' ) ) {
	/**
	 * RadiusHotel Entry Profile
	 *
	 * @return void
	 */
	function radiushotel_author_info() {
		if ( ! radiushotel_option( 'radiushotel_single_profile_visibility' ) ) {
			return;
		}
		// The post's author (or the author whose archive this is), not the signed-in visitor.
		$author = is_author() ? get_queried_object_id() : (int) get_post_field( 'post_author', get_the_ID() );
		if ( ! $author ) {
			return;
		}
		// First non-empty user meta value: Raw Addons' profile fields, then the theme's own.
		$meta = function ( $keys ) use ( $author ) {
			foreach ( (array) $keys as $key ) {
				$value = trim( (string) get_user_meta( $author, $key, true ) );
				if ( '' !== $value ) {
					return $value;
				}
			}
			return '';
		};
		$author_description = $meta( 'description' );
		$author_designation = $meta( [ 'raw_addons_designation', 'radiushotel_designation' ] );
		$author_fb          = $meta( [ 'raw_addons_facebook', 'radiushotel_facebook' ] );
		$author_tw          = $meta( [ 'raw_addons_twitter', 'radiushotel_twitter' ] );
		$author_lk          = $meta( [ 'raw_addons_linkedin', 'radiushotel_linkedin' ] );
		$author_vim         = $meta( [ 'raw_addons_vimeo', 'radiushotel_vimeo' ] );
		$author_you         = $meta( [ 'raw_addons_youtube', 'radiushotel_youtube' ] );
		$author_ins         = $meta( [ 'raw_addons_instagram', 'radiushotel_instagram' ] );
		$author_pin         = $meta( [ 'raw_addons_pinterest', 'radiushotel_pinterest' ] );
		$author_wht         = $meta( [ 'raw_addons_whatsapp', 'radiushotel_whatsapp' ] );
		?>

		<div class="author-info-wrapper">
			<div class="author-image">
				<?php echo get_avatar( $author, 150 ); ?>
			</div>
			<div class="author-description">
				<h3 class="author-name"><a href="<?php echo esc_url( get_author_posts_url( $author ) ); ?>" rel="author"><?php echo esc_html( get_the_author_meta( 'display_name', $author ) ); ?></a></h3>
				<div class="profile-info">
					<?php if ( ! empty( $author_designation ) ) : ?>
						<span class="profile-designation">
						<?php echo esc_html( $author_designation ); ?>
				</span>
					<?php endif; ?>
				</div>

				<?php if ( $author_description ) : ?>
					<div class="author-bio"><?php echo esc_html( $author_description ); ?></div>
				<?php endif; ?>

				<ul class="author-socials">
					<?php if ( ! empty( $author_fb ) ) : ?>
						<li><a href="<?php echo esc_url( $author_fb ); ?>"><i class="raw-icon-facebook"></i></a></li>
					<?php endif; ?>

					<?php if ( ! empty( $author_tw ) ) : ?>
						<li><a href="<?php echo esc_url( $author_tw ); ?>"><i class="raw-icon-twitter-x"></i></a></li>
					<?php endif; ?>

					<?php if ( ! empty( $author_lk ) ) : ?>
						<li><a href="<?php echo esc_url( $author_lk ); ?>"><i class="raw-icon-linkedin"></i></a></li>
					<?php endif; ?>

					<?php if ( ! empty( $author_vim ) ) : ?>
						<li><a href="<?php echo esc_url( $author_vim ); ?>"><i class="raw-icon-vimeo"></i></a></li>
					<?php endif; ?>

					<?php if ( ! empty( $author_you ) ) : ?>
						<li><a href="<?php echo esc_url( $author_you ); ?>"><i class="raw-icon-youtube"></i></a></li>
					<?php endif; ?>

					<?php if ( ! empty( $author_ins ) ) : ?>
						<li><a href="<?php echo esc_url( $author_ins ); ?>"><i class="raw-icon-instagram"></i></a></li>
					<?php endif; ?>

					<?php if ( ! empty( $author_pin ) ) : ?>
						<li><a href="<?php echo esc_url( $author_pin ); ?>"><i class="raw-icon-pinterest"></i></a></li>
					<?php endif; ?>

					<?php if ( ! empty( $author_wht ) ) : ?>
						<li><a href="<?php echo esc_url( $author_wht ); ?>"><i class="raw-icon-whatsapp"></i></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<?php
	}
}

if ( ! function_exists( 'radiushotel_entry_content' ) ) {
	/**
	 * Entry Content
	 *
	 * @return void
	 */
	function radiushotel_entry_content( $limit = '' ) {
		$length = $limit ?: radiushotel_option( 'radiushotel_excerpt_limit' );
		echo wp_trim_words( get_the_excerpt(), $length );
	}
}

function radiushotel_separate_meta( $post_type = 'post', $includes = [ 'category' ] ) {
	?>
	<div class="separate-meta">
		<?php
		PostMeta::get_meta(
			$post_type,
			[
				'with_list' => false,
				'with_icon' => false,
				'include'   => $includes,
			]
		);
		?>
	</div>
	<?php
}

if ( ! function_exists( 'radiushotel_sidebar' ) ) {
	/**
	 * Get Sidebar conditionally
	 *
	 * @param $sidebar_id
	 *
	 * @return false|void
	 */
	function radiushotel_sidebar( $sidebar_id ) {
		$sidebar_from_layout = Opt::$sidebar;

		if ( 'default' !== $sidebar_from_layout && is_active_sidebar( $sidebar_from_layout ) ) {
			$sidebar_id = $sidebar_from_layout;
		}
		if ( ! is_active_sidebar( $sidebar_id ) ) {
			return false;
		}

		if ( Opt::$layout == 'full-width' ) {
			return false;
		}

		$sidebar_cols = Fns::sidebar_columns();
		?>
		<aside id="sidebar" class="radiushotel-widget-area sidebar-sticky <?php echo esc_attr( $sidebar_cols ); ?>"
			   role="complementary">
			<div class="sidebar-inner-wrapper">
				<?php dynamic_sidebar( $sidebar_id ); ?>
			</div>
		</aside><!-- #sidebar -->
		<?php
	}
}

if ( ! function_exists( 'radiushotel_post_class' ) ) {
	/**
	 * Get dynamic article classes
	 *
	 * @return string
	 */
	function radiushotel_post_class( $classes = '', $is_single = false, $check_blog_cols = true ) {
		$blog_style                   = radiushotel_option( 'radiushotel_blog_style' );
		$blog_column                  = radiushotel_option( 'radiushotel_blog_column' );
		$blog_above_meta_visibility   = radiushotel_option( 'radiushotel_blog_above_meta_visibility' );
		$blog_meta_style              = radiushotel_option( 'radiushotel_blog_meta_style' );
		$blog_masonry                 = radiushotel_option( 'radiushotel_blog_masonry', false );
		$single_above_meta_visibility = radiushotel_option( 'radiushotel_single_above_meta_visibility' );
		$single_meta_style            = radiushotel_option( 'radiushotel_single_meta_style' );
		$different_cat_color          = radiushotel_option( 'radiushotel_different_category_color' );
		$cat_class                    = $different_cat_color ? 'cat-different-color' : '';
		$common_class                 = 'radiushotel-post-card ' . $cat_class;

		$blog_style      = Fns::request_param( 'style', 'slug', $blog_style );
		$is_grid_or_list = strpos( $blog_style, 'list' ) !== false ? 'blog-list' : 'blog-grid';

		// Set default column
		if ( 'default' === $blog_column ) {
			$is_fullwidth = 'col-12' === Fns::content_columns(); // check is the layout full width
			if ( 'blog-list' == $is_grid_or_list ) {
				$blog_column = 'col-12';
			} else {
				$blog_column = $is_fullwidth ? 'col-md-4' : 'col-md-6';
			}
		}

		if ( $is_single ) {
			$blog_style    = 's-blog-' . $blog_style;
			$common_class .= $single_above_meta_visibility ? ' is-above-meta' : ' no-above-meta';
			$meta_style    = $single_meta_style;
			$post_classes  = Fns::class_list( [ 'clearfix single-article-content', $common_class, $meta_style, $blog_style ] );
		} else {
			$common_class .= $blog_above_meta_visibility ? ' is-above-meta' : ' no-above-meta';
			$meta_style    = $blog_meta_style;
			// Grid / List styles get a radiushotel- prefix: Raw Addons uses the same
			// blog-grid-2, blog-list etc. names for its own Post Grid layouts.
			$blog_style    = 'default' === $blog_style ? 'blog-default' : 'radiushotel-blog-' . $blog_style;
			$masonry       = $blog_masonry ? 'masonry-item' : '';
			$column_class  = $check_blog_cols ? Fns::archive_column( $blog_column, $blog_style ) : '';

			// First sticky post on the first page spans the full row when enabled.
			global $wp_query;
			$sticky_full = $check_blog_cols && radiushotel_option( 'radiushotel_blog_sticky_full' ) && is_sticky() && ! is_paged()
				&& isset( $wp_query->current_post ) && 0 === $wp_query->current_post;
			if ( $sticky_full ) {
				$column_class = 'col-12 sticky-full';
			} elseif ( $check_blog_cols && 'blog-list' === $is_grid_or_list ) {
				$column_class = 'col-12'; // List styles show one post per row.
			}

			$post_classes  = Fns::class_list(
				[
					$common_class,
					$meta_style,
					$blog_style,
					'blog-list' === $is_grid_or_list ? 'radiushotel-blog-list' : 'blog-grid',
					$masonry,
					$column_class,
				]
			);
		}

		if ( $classes ) {
			$post_classes .= ' ' . $classes;
		}

		return $post_classes;
	}
}

if ( ! function_exists( 'radiushotel_cpt_class' ) ) {
	/**
	 * Get dynamic article classes
	 *
	 * @return string
	 */
	function radiushotel_cpt_class( $opt_prefix, $is_single = false, $check_blog_cols = true ) {
		$blog_style                 = radiushotel_option( "radiushotel_{$opt_prefix}_style" );
		$blog_column                = radiushotel_option( "radiushotel_{$opt_prefix}_column" );
		$blog_above_meta_visibility = radiushotel_option( "radiushotel_{$opt_prefix}_above_meta_visibility" );
		$blog_meta_style            = radiushotel_option( "radiushotel_{$opt_prefix}_meta_style" );
		$blog_masonry               = radiushotel_option( "radiushotel_{$opt_prefix}_masonry" );

		$common_class = "radiushotel-post-card radiushotel-{$opt_prefix}-item";
		$blog_style   = Fns::request_param( 'style', 'slug', $blog_style );

		if ( $is_single ) {
			$blog_style   = 's-blog-' . $blog_style;
			$post_classes = Fns::class_list( [ 'single-article-content', $common_class, $blog_style ] );
		} else {
			$common_class .= $blog_above_meta_visibility ? 'is-above-meta' : 'no-above-meta';
			$meta_style    = $blog_meta_style;
			$blog_style    = 'blog-' . $blog_style;
			$masonry       = $blog_masonry ? 'masonry-item' : '';
			$post_classes  = Fns::class_list(
				[
					$common_class,
					$meta_style,
					$blog_style,
					$masonry,
					$check_blog_cols ? Fns::archive_column( $blog_column, $blog_style ) : '',
				]
			);
		}

		return $post_classes;
	}
}

if ( ! function_exists( 'radiushotel_separate_meta' ) ) {
	/**
	 * Get above title meta
	 *
	 * @return string
	 */
	function separate_meta( $post_type = 'post', $includes = [ 'category' ] ) {
		?>
		<div class="separate-meta">
			<?php
			PostMeta::get_meta(
				$post_type,
				[
					'with_list' => false,
					'with_icon' => false,
					'include'   => $includes,
				]
			);
			?>
		</div>
		<?php
	}
}

if ( ! function_exists( 'radiushotel_single_separate_meta' ) ) {
	/**
	 * Get above title meta
	 *
	 * @return string
	 */
	function radiushotel_single_separate_meta( $post_type = 'post', $includes = [ 'category' ] ) {
		?>
		<div class="separate-meta">
		<?php
		PostMeta::get_meta(
			$post_type,
			[
				'with_list' => false,
				'with_icon' => false,
				'include'   => $includes,
			]
		);
		?>
		</div>
		<?php
	}
}

if ( ! function_exists( 'radiushotel_single_entry_header' ) ) {
	/**
	 * Get above title meta
	 *
	 * @return string
	 */
	function radiushotel_single_entry_header() {
		?>
		<header class="entry-header">
			<?php
			if ( radiushotel_option( 'radiushotel_single_above_meta_visibility' ) ) {
				radiushotel_single_separate_meta();
			}

			the_title( '<h1 class="entry-title default-max-width">', '</h1>' );

			if ( ! empty( Fns::single_meta_lists() ) && radiushotel_option( 'radiushotel_single_meta_visibility' ) ) {
				PostMeta::get_meta(
					'post',
					[
						'include' => Fns::single_meta_lists(),
					]
				);
			}
			?>
		</header>
		<?php
	}
}

if ( ! function_exists( 'radiushotel_get_avatar_url' ) ) :
	function radiushotel_get_avatar_url( $get_avatar ) {
		preg_match( "/src='(.*?)'/i", $get_avatar, $matches );

		return $matches[1];
	}
endif;


function radiushotel_comments_cbf( $comment, $args, $depth ) {
	// Get correct tag used for the comments
	if ( 'div' === $args['style'] ) {
		$tag       = 'div ';
		$add_below = 'comment';
	} else {
		$tag       = 'li ';
		$add_below = 'div-comment';
	}
	?>

	<<?php echo esc_attr( $tag ); ?><?php comment_class( empty( $args['has_children'] ) ? '' : 'parent' ); ?> id="comment-<?php comment_ID(); ?>">

	<?php
	// Switch between different comment types
	switch ( $comment->comment_type ) :
		case 'pingback':
		case 'trackback':
			?>
			<div class="pingback-entry"><span
					class="pingback-heading"><?php esc_html_e( 'Pingback:', 'radiushotel' ); ?></span> <?php comment_author_link(); ?>
			</div>
			<?php
			break;
		default:
			if ( 'div' != $args['style'] ) {
				?>
				<div id="div-comment-<?php comment_ID(); ?>" class="comment-body">
			<?php } ?>
			<div class="comment-author">
				<div class="vcard">
					<?php
					// Display avatar unless size is set to 0
					if ( $args['avatar_size'] != 0 ) {
						$avatar_size = ! empty( $args['avatar_size'] ) ? $args['avatar_size'] : 70; // set default avatar size
						echo get_avatar( $comment, $avatar_size );
					}
					?>
				</div>
				<div class="author-info">
					<?php
					// Display author name
					printf( '<cite class="fn">%s</cite>', get_comment_author_link() ); // get_comment_author_link() is escaped by core.
					?>

					<div class="comment-meta commentmetadata">
						<a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
						<?php
							/* translators: 1: date, 2: time */
							printf(
								esc_html__( '%1$s at %2$s', 'radiushotel' ),
								esc_html( get_comment_date() ),
								esc_html( get_comment_time() )
							);
						?>
						</a>
						<?php
						edit_comment_link( __( 'Edit', 'radiushotel' ), '  ', '' );
						?>
					</div><!-- .comment-meta -->
					<div class="comment-details">

						<div class="comment-text"><?php comment_text(); ?></div><!-- .comment-text -->
						<?php
						// Display comment moderation text
						if ( $comment->comment_approved == '0' ) {
							?>
							<em class="comment-awaiting-moderation"><?php _e( 'Your comment is awaiting moderation.', 'radiushotel' ); ?></em>
							<br/>
							<?php
						}
						?>

						<?php
						$icon = "<i class='raw-icon-reply'></i>";
						// Display comment reply link
						comment_reply_link(
							array_merge(
								$args,
								[
									'add_below'  => $add_below,
									'depth'      => $depth,
									'max_depth'  => $args['max_depth'],
									'reply_text' => $icon . __( 'Reply', 'radiushotel' ),
								]
							)
						);
						?>

					</div><!-- .comment-details -->
				</div>

			</div><!-- .comment-author -->

			<?php
			if ( 'div' != $args['style'] ) {
				?>
				</div>
				<?php
			}
			// IMPORTANT: Note that we do NOT close the opening tag, WordPress does this for us
			break;
	endswitch; // End comment_type check.
}

if ( ! function_exists( 'radiushotel_post_share' ) ) {
	/**
	 * Post Share
	 *
	 * @return void
	 */
	function radiushotel_post_share() {
		$url       = urlencode( get_permalink() );
		$title     = urlencode( get_the_title() );
		$meta_list = explode( ',', radiushotel_option( 'radiushotel_post_share' ) );
		// Your $defaults array
		$defaults       = [
			'facebook'  => [
				'url'  => "http://www.facebook.com/sharer.php?u=$url",
				'icon' => 'facebook',
			],
			'twitter'   => [
				'url'  => "https://twitter.com/intent/tweet?source=$url&text=$title:$url",
				'icon' => 'twitter',
			],
			'linkedin'  => [
				'url'  => "http://www.linkedin.com/shareArticle?mini=true&url=$url&title=$title",
				'icon' => 'linkedin',
			],
			'pinterest' => [
				'url'  => "http://pinterest.com/pin/create/button/?url=$url&description=$title",
				'icon' => 'pinterest',
			],
			'whatsapp'  => [
				'url'  => 'https://api.whatsapp.com/send?text=' . $title . ' – ' . $url,
				'icon' => 'whatsapp',
			],
			'youtube'   => [
				'url'  => "https://www.youtube.com?text='. $title .'&amp;url='. $url",
				'icon' => 'youtube',
			],
		];
		$category_index = array_intersect_key( $defaults, array_flip( $meta_list ) );
		$sharers        = apply_filters( 'radiushotel_social_sharing_icons', $category_index );
		?>

		<ul class="social-share-list">
			<?php foreach ( $sharers as $key => $sharer ) : ?>
				<li class="social-<?php echo esc_attr( $key ); ?>">
					<a href="<?php echo esc_url( $sharer['url'] ); ?>" target="_blank">
						<i class="raw-icon-<?php echo esc_attr( $sharer['icon'] ); ?>"></i>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}

if ( ! function_exists( 'is_raw_addons' ) ) {
	/**
	 * Check Raw Addons plugin
	 *
	 * @return bool
	 */
	function is_raw_addons() {
		return function_exists( 'rawAddons' );
	}
}

if ( ! function_exists( 'is_raw_addons_pro' ) ) {
	/**
	 * Check Raw Addons plugin
	 *
	 * @return bool
	 */
	function is_raw_addons_pro() {
		return function_exists( 'rawAddonsPro' );
	}
}

if ( ! function_exists( 'radiushotel_get_popular_taxonomy' ) ) {
	function radiushotel_get_popular_taxonomy( $taxonomy = 'category', $number = 10 ) {
		$popular_terms = get_terms(
			[
				'taxonomy'   => $taxonomy,
				'orderby'    => 'count',
				'order'      => 'DESC',
				'hide_empty' => true,
				'number'     => $number,
			]
		);

		if ( ! is_wp_error( $popular_terms ) && ! empty( $popular_terms ) ) {
			foreach ( $popular_terms as $term ) {
				printf(
					'<li><a href="%s">%s (%d)</a></li>',
					esc_url( get_term_link( $term ) ),
					esc_html( $term->name ),
					absint( $term->count )
				);
			}
		}
	}
}

if ( ! function_exists( 'radiushotel_contact_info' ) ) {
	/**
	 * Get Contact Info from Customize
	 *
	 * @param $address
	 * @param $phone
	 * @param $email
	 *
	 * @return void
	 */
	function radiushotel_contact_info( $context = '' ) {
		$has_aboutus = $has_address = $has_phone = $has_email = true;

		if ( 'topbar' == $context ) {
			$has_aboutus = false;
			$has_address = radiushotel_option( 'radiushotel_topbar_address' );
			$has_phone   = radiushotel_option( 'radiushotel_topbar_phone' );
			$has_email   = radiushotel_option( 'radiushotel_topbar_email' );
		} elseif ( 'offcanvas' == $context ) {
			$has_aboutus = radiushotel_option( 'radiushotel_offcavas_about_us' );
			$has_phone   = radiushotel_option( 'radiushotel_offcavas_phone' );
			$has_email   = radiushotel_option( 'radiushotel_offcavas_email' );
			$has_address = radiushotel_option( 'radiushotel_offcavas_address' );
		}

		$aboutus = radiushotel_option( 'radiushotel_about_us' );
		$address = radiushotel_option( 'radiushotel_contact_address' );
		$phone   = radiushotel_option( 'radiushotel_phone' );
		$email   = radiushotel_option( 'radiushotel_email' );

		if ( $has_aboutus && $aboutus ) {
			echo "<div class='about-us'>";
			radiushotel_html( $aboutus );
			echo '</div>';
		}

		if ( $has_address && $address ) {
			?>
			<div class="address">
				<i class="raw-icon-marker"></i>
				<span><?php radiushotel_html( $address ); ?></span>
			</div>
			<?php
		}

		if ( $has_phone && $phone ) {
			?>
			<div class="phone">
				<i class="raw-icon-phone-flip"></i>
				<a href="tel:<?php echo esc_attr( $phone ); ?>">
					<?php echo esc_html( $phone ); ?>
				</a>
			</div>
			<?php
		}

		if ( $has_email && $email ) {
			?>
			<div class="email">
				<i class="raw-icon-envelope"></i>
				<a href="mailto:<?php echo esc_attr( $email ); ?>">
					<?php echo esc_html( $email ); ?>
				</a>
			</div>
			<?php
		}
	}
}

if ( ! function_exists( 'radiushotel_render_builder' ) ) {
	/**
	 * Print the Raw Addons header / footer template that matches this page, if any.
	 * Needs Raw Addons 4.1.1.1+; without it the theme keeps its own header / footer.
	 *
	 * @param string $type header|footer.
	 *
	 * @return bool True when a template was printed.
	 */
	function radiushotel_render_builder( $type ) {
		if ( ! class_exists( '\\RawAddons\\Builder\\Builder' ) || ! method_exists( '\\RawAddons\\Builder\\Builder', 'render' ) ) {
			return false;
		}

		return (bool) \RawAddons\Builder\Builder::render( $type );
	}
}

