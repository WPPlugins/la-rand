<?php
/**
 * Elementor integration, loaded only when Elementor is active.
 *
 * @package La_Rand
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the Elementor widget.
 */
final class La_Rand_Elementor {

	/**
	 * Hooks. Nothing runs unless Elementor fires its own hook.
	 */
	public static function init() {
		add_action( 'elementor/widgets/register', array( __CLASS__, 'register' ) );
		// The editor preview renders widgets over AJAX, so the button style must be in the preview frame up front.
		add_action( 'elementor/preview/enqueue_styles', array( 'La_Rand', 'enqueue_style' ) );
	}

	/**
	 * Register the widget.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public static function register( $widgets_manager ) {
		if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
			return;
		}
		require_once LA_RAND_DIR . 'includes/class-la-rand-elementor-widget.php';
		$widgets_manager->register( new La_Rand_Elementor_Widget() );
	}
}
