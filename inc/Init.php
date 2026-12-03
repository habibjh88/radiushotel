<?php
/**
 *
 * This theme uses PSR-4 and OOP logic instead of procedural coding
 * Every function, hook and action is properly divided and organized inside related folders and files
 * Use the file `config/custom/custom.php` to write your custom functions
 *
 * @package radiushotel
 */

namespace RadiusHotel;

defined( 'ABSPATH' ) || exit;

use RadiusHotel\Traits\SingletonTraits;

/**
 * Theme Init Class
 */
final class Init {

	use SingletonTraits;

	/**
	 * Class constructor
	 */
	public function __construct() {
		$this->register();
	}

	/**
	 * Instantiate all class
	 * @return void
	 */
	public function register() {
		Framework\Customize\Customize::instance();
		Framework\Customize\FieldManager::instance();
		Core\Sidebar::instance();
		Options\Opt::instance();
		Options\Layouts::instance();
		Setup\Setup::instance();
		Setup\Menus::instance();
		Setup\Enqueue::instance();
		Custom\Hooks::instance();
		Custom\Extras::instance();
		Custom\DynamicStyles::instance();
		Custom\ColorScheme::instance();
		Custom\MenuMeta::instance();
		Custom\PostAttribute::instance();
//		Custom\AjaxHooks::instance(); //Move to the plugin
		Api\Customizer::instance();
		Api\Gutenberg::instance();
		Plugins\ThemeJetpack::instance();
		Modules\TgmConfig::instance();
	}

}
