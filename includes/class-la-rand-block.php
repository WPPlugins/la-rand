<?php
/**
 * Gutenberg block la-rand/booking (dynamic, no build step).
 *
 * @package La_Rand
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block registration.
 */
final class La_Rand_Block {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Register the editor script and the block.
	 */
	public static function register() {
		wp_register_script(
			'la-rand-booking-editor',
			LA_RAND_URL . 'blocks/booking/editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
			LA_RAND_VERSION,
			true
		);
		wp_set_script_translations( 'la-rand-booking-editor', 'la-rand' );

		register_block_type(
			LA_RAND_DIR . 'blocks/booking',
			array( 'render_callback' => array( __CLASS__, 'render' ) )
		);
	}

	/**
	 * Front end output, same renderer as the shortcode.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function render( $attributes ) {
		$atts = array();
		foreach ( array( 'type', 'text', 'style', 'salon', 'network', 'service', 'specialist' ) as $key ) {
			if ( isset( $attributes[ $key ] ) && is_string( $attributes[ $key ] ) ) {
				$atts[ $key ] = $attributes[ $key ];
			}
		}
		if ( isset( $attributes['className'] ) && is_string( $attributes['className'] ) ) {
			$atts['class'] = $attributes['className'];
		}
		return La_Rand_Renderer::render( $atts );
	}
}
