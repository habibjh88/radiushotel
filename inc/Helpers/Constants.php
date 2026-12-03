<?php

namespace RadiusHotel\Helpers;

defined( 'ABSPATH' ) || exit;

class Constants {

	const RADIUSHOTEL_VERSION = '1.0.0';

	public static function get_version() {
		return WP_DEBUG ? time() : self::RADIUSHOTEL_VERSION;
	}
}

