<?php
/**
 * Plugin Name:       La Rând: Online Booking for Salons
 * Plugin URI:        https://larand.md/pro
 * Description:       Adds online booking from La Rând (larand.md) to your salon website: a floating button, a booking button or link, or a booking form inside a page.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            La Rând
 * Author URI:        https://larand.md
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       la-rand
 * Domain Path:       /languages
 *
 * @package La_Rand
 */

defined( 'ABSPATH' ) || exit;

define( 'LA_RAND_VERSION', '1.0.0' );
define( 'LA_RAND_FILE', __FILE__ );
define( 'LA_RAND_DIR', plugin_dir_path( __FILE__ ) );
define( 'LA_RAND_URL', plugin_dir_url( __FILE__ ) );
define( 'LA_RAND_OPTION', 'la_rand_settings' );

require_once LA_RAND_DIR . 'includes/class-la-rand.php';
require_once LA_RAND_DIR . 'includes/class-la-rand-renderer.php';
require_once LA_RAND_DIR . 'includes/class-la-rand-settings.php';
require_once LA_RAND_DIR . 'includes/class-la-rand-block.php';
require_once LA_RAND_DIR . 'includes/class-la-rand-elementor.php';

La_Rand::init();
La_Rand_Settings::init();
La_Rand_Block::init();
La_Rand_Elementor::init();
