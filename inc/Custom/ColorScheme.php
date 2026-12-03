<?php
/**
 * Light / dark colour scheme.
 *
 * - A tiny inline script in <head> sets html[data-theme] before the page paints,
 *   from the reader's saved choice, else the Customizer default (light, dark or
 *   the device setting). No flash of the wrong scheme.
 * - The same script handles every [data-radiushotel-scheme-toggle] click, so the
 *   theme header switch and the Elementor "Dark Mode Switch" widget need no
 *   script of their own.
 * - The dark palette (DynamicStyles::dark_css()) only overrides CSS variables.
 *
 * @package radiushotel
 */

namespace RadiusHotel\Custom;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Traits\SingletonTraits;

class ColorScheme {
	use SingletonTraits;

	const STORAGE_KEY = 'radiushotel-scheme';

	public function __construct() {
		add_action( 'wp_head', [ __CLASS__, 'head_script' ], 0 );
	}

	/** light|dark|auto */
	public static function default_scheme() {
		$scheme = radiushotel_option( 'radiushotel_color_scheme' );
		return in_array( $scheme, [ 'light', 'dark', 'auto' ], true ) ? $scheme : 'light';
	}

	public static function has_switch() {
		return (bool) radiushotel_option( 'radiushotel_scheme_switch' );
	}

	/** Dark mode is in play when it can be the default or readers can pick it. */
	public static function enabled() {
		return 'light' !== self::default_scheme() || self::has_switch();
	}

	public static function head_script() {
		if ( ! self::enabled() ) {
			return;
		}
		$labels = [
			'toDark'  => __( 'Switch to dark mode', 'radiushotel' ),
			'toLight' => __( 'Switch to light mode', 'radiushotel' ),
		];
		// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode output.
		?>
<script id="radiushotel-color-scheme">
(function(d,w){var k=<?php echo wp_json_encode( self::STORAGE_KEY ); ?>,def=<?php echo wp_json_encode( self::default_scheme() ); ?>,L=<?php echo wp_json_encode( $labels ); ?>,s=null,mq=w.matchMedia?w.matchMedia('(prefers-color-scheme: dark)'):null;
try{s=w.localStorage.getItem(k);}catch(e){}
if(s!=='light'&&s!=='dark'){s=null;}
function pick(){var v=s||def;return v==='auto'?(mq&&mq.matches?'dark':'light'):v;}
function sync(t){d.querySelectorAll('[data-radiushotel-scheme-toggle]').forEach(function(b){b.setAttribute('aria-pressed',t==='dark'?'true':'false');b.setAttribute('aria-label',t==='dark'?L.toLight:L.toDark);b.setAttribute('title',t==='dark'?L.toLight:L.toDark);});}
function apply(t){var h=d.documentElement;h.setAttribute('data-theme',t);h.style.colorScheme=t;sync(t);}
apply(pick());
w.radiushotelScheme={get:function(){return d.documentElement.getAttribute('data-theme');},set:function(t){s=t;try{w.localStorage.setItem(k,t);}catch(e){}var h=d.documentElement;h.classList.add('ns-switching');apply(t);void h.offsetWidth;w.requestAnimationFrame(function(){w.requestAnimationFrame(function(){h.classList.remove('ns-switching');});});d.dispatchEvent(new CustomEvent('radiushotel:scheme',{detail:t}));}};
if(mq&&mq.addEventListener){mq.addEventListener('change',function(){if(!s){apply(pick());}});}
d.addEventListener('DOMContentLoaded',function(){sync(pick());});
d.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('[data-radiushotel-scheme-toggle]');if(!b){return;}e.preventDefault();w.radiushotelScheme.set(w.radiushotelScheme.get()==='dark'?'light':'dark');});
})(document,window);
</script>
		<?php
		// phpcs:enable
	}

	/**
	 * The switch button. Icons swap with html[data-theme]; the head script keeps
	 * aria-pressed and the label in sync.
	 *
	 * @param string $class Extra classes.
	 */
	public static function switch_html( $class = '' ) {
		return '<button type="button" class="radiushotel-scheme-toggle ' . esc_attr( $class ) . '" data-radiushotel-scheme-toggle aria-pressed="false" aria-label="' . esc_attr__( 'Switch to dark mode', 'radiushotel' ) . '">'
			. '<svg class="ns-icon ns-moon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20.4 14.6A8.5 8.5 0 0 1 9.4 3.6a.6.6 0 0 0-.8-.7A9.5 9.5 0 1 0 21.1 15.4a.6.6 0 0 0-.7-.8Z"/></svg>'
			. '<svg class="ns-icon ns-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="currentColor"/><path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6"/></svg>'
			. '</button>';
	}
}
