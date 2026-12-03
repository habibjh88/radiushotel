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
 * Customizer GoogleFontsControls Controls
 */
class GoogleFontsControls extends WP_Customize_Control {

	/**
	 * The type of control being rendered
	 */
	public $type = 'google_fonts';
	/**
	 * The list of Google Fonts
	 */
	private $fontList = false;
	/**
	 * The saved font values decoded from json
	 */
	private $fontValues = [];
	/**
	 * The index of the saved font within the list of Google fonts
	 */
	private $fontListIndex = 0;
	/**
	 * The number of fonts to display from the json file. Either positive integer or 'all'. Default = 'all'
	 */
	private $fontCount = 'all';

	/**
	 * Get our list of fonts from the json file
	 */
	public function __construct( $manager, $id, $args = [], $options = [] ) {
		parent::__construct( $manager, $id, $args );
		// Get the font sort order
		// Get the list of Google fonts
		if ( isset( $this->input_attrs['font_count'] ) ) {
			if ( 'all' != strtolower( $this->input_attrs['font_count'] ) ) {
				$this->fontCount = ( abs( (int) $this->input_attrs['font_count'] ) > 0 ? abs( (int) $this->input_attrs['font_count'] ) : 'all' );
			}
		}
		$this->fontList = $this->radiushotel_getGoogleFonts();
		// Decode the default json font value
		$this->fontValues = json_decode( $this->value() );
		// Find the index of our default font within our list of Google fonts
		if ( ! empty( $this->fontList ) ) {
			$this->fontListIndex = $this->radiushotel_getFontIndex( $this->fontList, $this->fontValues->font );
		}
	}

	/**
	 * Enqueue our scripts and styles
	 */
	public function enqueue() {
		wp_enqueue_script( 'radiushotel-select2-js', radiushotel_get_assets( 'customize/js/select2.min.js' ), [ 'jquery' ], '4.0.6', true );
		wp_enqueue_script( 'radiushotel-typography-controls-js', radiushotel_get_assets( 'customize/js/typography.js' ), [ 'radiushotel-select2-js' ], '2.1', true );
		wp_enqueue_style( 'radiushotel-select2-css', radiushotel_get_assets( 'customize/css/select2.min.css' ), [], '4.0.6', 'all' );
	}

	/**
	 * Export our List of Google Fonts to JavaScript
	 */
	public function to_json() {
		parent::to_json();
		$this->json['radiushotelfontslist'] = $this->fontList;
	}

	/**
	 * Render the control in the customizer
	 */
	public function render_content() {
		$fontCounter  = 0;
		$isFontInList = false;
		$fontListStr  = '';

		if ( ! empty( $this->fontList ) ) {
			?>
            <div class="google_fonts_select_control">
				<?php if ( ! empty( $this->label ) ) { ?>
                    <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php } ?>
				<?php if ( ! empty( $this->description ) ) { ?>
                    <span class="customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php } ?>
                <input type="hidden" id="<?php echo esc_attr( $this->id ); ?>"
                       name="<?php echo esc_attr( $this->id ); ?>" value="<?php echo esc_attr( $this->value() ); ?>"
                       class="customize-control-google-font-selection" <?php $this->link(); ?> />
                <div class="google-fonts">
                    <select class="google-fonts-list" control-name="<?php echo esc_attr( $this->id ); ?>">
						<?php
						foreach ( $this->fontList as $key => $value ) {
							$fontCounter ++;
							$fontListStr .= '<option value="' . esc_attr( $value->family ) . '" ' . selected( $this->fontValues->font, $value->family, false ) . '>' . esc_html( $value->family ) . '</option>';
							if ( $this->fontValues->font === $value->family ) {
								$isFontInList = true;
							}
							if ( is_int( $this->fontCount ) && $fontCounter === $this->fontCount ) {
								break;
							}
						}
						if ( ! $isFontInList && $this->fontListIndex ) {
							// If the default or saved font value isn't in the list of displayed fonts, add it to the top of the list as the default font
							$fontListStr = '<option value="' . esc_attr( $this->fontList[ $this->fontListIndex ]->family ) . '" ' . selected( $this->fontValues->font, $this->fontList[ $this->fontListIndex ]->family, false ) . '>' . esc_html( $this->fontList[ $this->fontListIndex ]->family ) . ' (default)</option>' . $fontListStr;
						}
						// Display our list of font options
						echo $fontListStr; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts above.
						?>
                    </select>
                </div>

                <div class="weight-style">
                    <div class="google-font-style-wrap">
                        <div class="customize-control-description"><?php echo esc_html__( 'Font weight', 'radiushotel' ); ?></div>
                        <select class="google-fonts-regularweight-style">
							<?php
							foreach ( $this->fontList[ $this->fontListIndex ]->variants as $key => $value ) {
								if ( $value == 'regular' ) {
									$value = 'normal';
								}
								echo '<option value="' . esc_attr( $value ) . '" ' . selected( $this->fontValues->regularweight, $value, false ) . '>' . esc_html( $value ) . '</option>';
							}
							?>
                        </select>
                    </div>

                    <div class="google-font-style-wrap">
                        <div class="customize-control-description"><?php echo esc_html__( 'Font Size', 'radiushotel' ); ?></div>
                        <input type="number" class="google-font-size google-font-style" value="<?php echo esc_attr( $this->fontValues->size ); ?>">
                        <span><?php echo esc_html__( 'px', 'radiushotel' ); ?></span>
                    </div>

                    <div class="google-font-style-wrap">
                        <div class="customize-control-description"><?php echo esc_html__( 'Line Height', 'radiushotel' ); ?></div>
                        <input type="number" class="google-font-line-height google-font-style" value="<?php echo esc_attr( $this->fontValues->lineheight ); ?>">
                        <span><?php echo esc_html__( 'px', 'radiushotel' ); ?></span>
                    </div>
                </div>
            </div>
			<?php
		}
	}

	/**
	 * Find the index of the saved font in our multidimensional array of Google Fonts
	 */
	public function radiushotel_getFontIndex( $haystack, $needle ) {
		foreach ( $haystack as $key => $value ) {
			if ( $value->family == $needle ) {
				return $key;
			}
		}

		return false;
	}

	/**
	 * Return the list of Google Fonts from our json file. Unless otherwise specfied, list will be limited to 30 fonts.
	 */

	public function radiushotel_getGoogleFonts() {
		// Google Fonts json generated from https://www.googleapis.com/webfonts/v1/webfonts?sort=popularity&key=YOUR-API-KEY.

		$_font_file = get_option( 'radiushotel_gfonts_option', 'no' );

		$file_name = $_font_file == 'yes' ? 'google-fonts-popularity.json' : 'google-fonts-all.json';
		// The list ships with the theme: read it from disk instead of requesting our own URL over HTTP.
		$fontPath     = radiushotel_get_assets( "customize/google-fonts/$file_name", true );
		$content_json = is_readable( $fontPath ) ? file_get_contents( $fontPath ) : ''; //phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$content      = json_decode( apply_filters( 'rt_framework_customizer_fonts_change', $content_json ) );

		if ( ! isset( $content->items ) ) {
			return [];
		}

		return $content->items;
	}

}

