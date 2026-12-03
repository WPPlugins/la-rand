<?php
/**
 * Renders the booking button and the inline form. Used by the shortcode, the block and the Elementor widget.
 *
 * @package La_Rand
 */

defined( 'ABSPATH' ) || exit;

/**
 * Markup for the widget forms.
 */
final class La_Rand_Renderer {

	/**
	 * Default attributes.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'type'       => 'button',
			'text'       => '',
			'salon'      => '',
			'network'    => '',
			'service'    => '',
			'specialist' => '',
			'class'      => '',
			'style'      => 'button',
		);
	}

	/**
	 * [larand] shortcode.
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts = shortcode_atts( self::defaults(), (array) $atts, 'larand' );
		return self::render( $atts );
	}

	/**
	 * Render a button or an inline form.
	 *
	 * @param array $atts Attributes (see defaults()).
	 * @return string HTML, already escaped.
	 */
	public static function render( array $atts ) {
		$atts   = array_merge( self::defaults(), $atts );
		$target = self::target( $atts );

		if ( null === $target ) {
			if ( current_user_can( 'manage_options' ) ) {
				$url = admin_url( 'options-general.php?page=la-rand' );
				return '<p class="la-rand-notice"><a href="' . esc_url( $url ) . '">' . esc_html__( 'La Rând: add your salon address in Settings, La Rând.', 'la-rand' ) . '</a></p>';
			}
			return '';
		}

		$lang = La_Rand::lang();
		La_Rand::request_script( $target );

		$extra = '';
		if ( preg_match( '/^\d{1,12}$/', (string) $atts['service'] ) ) {
			$extra .= ' data-service="' . esc_attr( $atts['service'] ) . '"';
		}
		if ( preg_match( '/^\d{1,12}$/', (string) $atts['specialist'] ) ) {
			$extra .= ' data-specialist="' . esc_attr( $atts['specialist'] ) . '"';
		}
		$common = ' data-via="wordpress" data-lang="' . esc_attr( $lang ) . '"' . $extra;
		$href   = La_Rand::booking_url( $target, $lang );

		$classes = self::classes( (string) $atts['class'] );

		if ( 'inline' === $atts['type'] ) {
			$attr  = 'network' === $target['kind'] ? 'data-network' : 'data-salon';
			$class = trim( 'la-rand-inline ' . $classes );
			return '<div class="' . esc_attr( $class ) . '" data-larand-inline ' . $attr . '="' . esc_attr( $target['slug'] ) . '"' . $common . '>'
				. '<noscript><a href="' . esc_url( $href ) . '">' . esc_html( self::label( '' ) ) . '</a></noscript></div>';
		}

		$class = $classes;
		if ( 'plain' !== $atts['style'] ) {
			$class = trim( 'la-rand-button ' . $classes );
			La_Rand::enqueue_style();
		}
		$class_attr = '' !== $class ? ' class="' . esc_attr( $class ) . '"' : '';

		return '<a href="' . esc_url( $href ) . '"' . $class_attr . ' data-larand' . $common . '>' . esc_html( self::label( (string) $atts['text'] ) ) . '</a>';
	}

	/**
	 * Allowed HTML for echoing the result (Elementor).
	 *
	 * @return array
	 */
	public static function allowed_html() {
		$data = array(
			'class'              => true,
			'href'               => true,
			'data-larand'        => array( 'valueless' => 'y' ),
			'data-larand-inline' => array( 'valueless' => 'y' ),
			'data-salon'         => true,
			'data-network'       => true,
			'data-service'       => true,
			'data-specialist'    => true,
			'data-via'           => true,
			'data-lang'          => true,
		);
		return array(
			'a'        => $data,
			'div'      => $data,
			'p'        => array( 'class' => true ),
			'noscript' => array(),
		);
	}

	/**
	 * Salon or network for these attributes, else the global one.
	 *
	 * @param array $atts Attributes.
	 * @return array|null
	 */
	private static function target( array $atts ) {
		$network = La_Rand::clean_slug( $atts['network'] );
		if ( '' !== $network ) {
			return array(
				'kind' => 'network',
				'slug' => $network,
			);
		}
		$salon = La_Rand::clean_slug( $atts['salon'] );
		if ( '' !== $salon ) {
			return array(
				'kind' => 'salon',
				'slug' => $salon,
			);
		}
		return La_Rand::global_target();
	}

	/**
	 * Button text.
	 *
	 * @param string $text Text from the attributes.
	 * @return string
	 */
	private static function label( $text ) {
		$text = trim( wp_strip_all_tags( $text ) );
		return '' !== $text ? $text : __( 'Book an appointment', 'la-rand' );
	}

	/**
	 * Sanitized class list.
	 *
	 * @param string $class_list Space separated classes.
	 * @return string
	 */
	private static function classes( $class_list ) {
		$parts = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( $class_list ) ) ) );
		return implode( ' ', $parts );
	}
}
