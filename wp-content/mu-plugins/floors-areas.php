<?php
/**
 * Plugin Name: Floors Today Areas
 * Description: Service area city pages (/areas/ and /areas/{city}/), their editing fields, the master postal code router
 *              (Areas > Postal Code Router & Settings, REST /wp-json/ft-areas/v1/lookup) and the shared booking and coupon forms.
 * Version: 1.0.0
 * Author: Faris
 *
 * Code lives in mu-plugins/ft-areas/ so theme and plugin updates never touch it.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FT_AREAS_VERSION', '1.2.0');
define('FT_AREAS_DIR', __DIR__ . '/ft-areas');
define('FT_AREAS_URL', content_url('mu-plugins/ft-areas'));
define('FT_AREAS_CPT', 'ft_service_city');
define('FT_AREAS_OPTION', 'ft_areas_settings');

require_once FT_AREAS_DIR . '/includes/default-areas.php';
require_once FT_AREAS_DIR . '/includes/helpers.php';
require_once FT_AREAS_DIR . '/includes/cpt.php';
require_once FT_AREAS_DIR . '/includes/fields.php';
require_once FT_AREAS_DIR . '/includes/hub-page.php';
require_once FT_AREAS_DIR . '/includes/router.php';
require_once FT_AREAS_DIR . '/includes/frontend.php';

if (is_admin()) {
    require_once FT_AREAS_DIR . '/includes/settings.php';
}
