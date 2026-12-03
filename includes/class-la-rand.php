<?php
/**
 * Core: settings access, language detection, loading widget.js.
 *
 * @package La_Rand
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plugin core.
 */
final class La_Rand {

	/**
	 * Script handle of the La Rând widget loader.
	 *
	 * @var string
	 */
	const HANDLE = 'la-rand-widget';

	/**
	 * Target (salon or network) used by the script tag when the global one is empty.
	 *
	 * @var array|null
	 */
	private static $fallback_target = null;

	/**
	 * Whether the floating button is on for the current page.
	 *
	 * @var bool
	 */
	private static $floating = false;

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue_floating' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'script_tag' ), 10, 2 );
		add_shortcode( 'larand', array( 'La_Rand_Renderer', 'shortcode' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( LA_RAND_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Register the button style and, when the post content has the shortcode or the block, enqueue it early.
	 */
	public static function register_style() {
		if ( ! wp_style_is( 'la-rand', 'registered' ) ) {
			wp_register_style( 'la-rand', LA_RAND_URL . 'assets/la-rand.css', array(), LA_RAND_VERSION );
		}
	}

	/**
	 * Enqueue the button style (also called at render time, for Elementor and widgets).
	 */
	public static function enqueue_style() {
		self::register_style();
		wp_enqueue_style( 'la-rand' );
	}

	/**
	 * Origin of La Rând, without a trailing slash. For local or staging tests, define LA_RAND_ORIGIN in
	 * wp-config.php or use the la_rand_origin filter.
	 *
	 * @return string
	 */
	public static function origin() {
		$default = defined( 'LA_RAND_ORIGIN' ) && is_string( LA_RAND_ORIGIN ) && '' !== LA_RAND_ORIGIN ? LA_RAND_ORIGIN : 'https://larand.md';

		/**
		 * Filters the La Rând origin (scheme and host) used for widget.js and every booking link.
		 *
		 * @param string $origin Origin, default https://larand.md.
		 */
		$origin = apply_filters( 'la_rand_origin', $default );
		$origin = is_string( $origin ) ? esc_url_raw( rtrim( trim( $origin ), '/' ) ) : '';
		return '' !== $origin ? rtrim( $origin, '/' ) : 'https://larand.md';
	}

	/**
	 * Default settings.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'type'     => 'salon',
			'slug'     => '',
			'floating' => 'all',
			'pages'    => array(),
			'ids'      => '',
			'text'     => '',
			'position' => '',
		);
	}

	/**
	 * Saved settings merged over the defaults.
	 *
	 * @return array
	 */
	public static function settings() {
		$saved = get_option( LA_RAND_OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return array_merge( self::defaults(), $saved );
	}

	/**
	 * Valid slug or empty string.
	 *
	 * @param mixed $slug Raw slug.
	 * @return string
	 */
	public static function clean_slug( $slug ) {
		$slug = strtolower( trim( (string) $slug ) );
		return preg_match( '/^[a-z0-9-]{1,80}$/', $slug ) ? $slug : '';
	}

	/**
	 * The salon or network the plugin points to by default.
	 *
	 * @return array|null array( 'kind' => 'salon|network', 'slug' => string ).
	 */
	public static function global_target() {
		$settings = self::settings();
		$slug     = self::clean_slug( $settings['slug'] );
		if ( '' === $slug ) {
			return null;
		}
		return array(
			'kind' => 'network' === $settings['type'] ? 'network' : 'salon',
			'slug' => $slug,
		);
	}

	/**
	 * Booking page address on larand.md for a target.
	 *
	 * @param array  $target Target from global_target().
	 * @param string $lang   ro|ru.
	 * @return string
	 */
	public static function booking_url( array $target, $lang ) {
		$base = self::origin() . ( 'ru' === $lang ? '/ru' : '' );
		$path = 'network' === $target['kind'] ? '/w/r/' : '/w/';
		return $base . $path . $target['slug'];
	}

	/**
	 * Language for the widget: ru when the current language is Russian, else ro.
	 *
	 * @return string
	 */
	public static function lang() {
		$code = null;

		// WPML.
		$wpml = apply_filters( 'wpml_current_language', null ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML public API.
		if ( is_string( $wpml ) && '' !== $wpml ) {
			$code = $wpml;
		}

		// Polylang.
		if ( null === $code && function_exists( 'pll_current_language' ) ) {
			$pll = pll_current_language();
			if ( is_string( $pll ) && '' !== $pll ) {
				$code = $pll;
			}
		}

		// TranslatePress.
		if ( null === $code && ! empty( $GLOBALS['TRP_LANGUAGE'] ) && is_string( $GLOBALS['TRP_LANGUAGE'] ) ) {
			$code = $GLOBALS['TRP_LANGUAGE'];
		}

		if ( null === $code ) {
			$code = determine_locale();
		}

		$lang = 0 === strpos( strtolower( (string) $code ), 'ru' ) ? 'ru' : 'ro';

		/**
		 * Filters the widget language.
		 *
		 * @param string $lang ro or ru.
		 */
		$filtered = apply_filters( 'la_rand_lang', $lang );
		return 'ru' === $filtered ? 'ru' : 'ro';
	}

	/**
	 * Whether the floating button shows on the current request.
	 *
	 * @return bool
	 */
	public static function floating_active() {
		if ( is_admin() || null === self::global_target() ) {
			return false;
		}
		$settings = self::settings();
		if ( 'all' === $settings['floating'] ) {
			return true;
		}
		if ( 'selected' !== $settings['floating'] || ! is_singular() ) {
			return false;
		}
		$ids = array_map( 'absint', (array) $settings['pages'] );
		if ( '' !== $settings['ids'] ) {
			$ids = array_merge( $ids, array_map( 'absint', explode( ',', $settings['ids'] ) ) );
		}
		return in_array( (int) get_queried_object_id(), $ids, true );
	}

	/**
	 * Load the script on pages that show the floating button.
	 */
	public static function maybe_enqueue_floating() {
		self::register_style();
		if ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post && ( has_shortcode( $post->post_content, 'larand' ) || has_block( 'la-rand/booking', $post ) ) ) {
				wp_enqueue_style( 'la-rand' );
			}
		}
		if ( self::floating_active() ) {
			self::$floating = true;
			self::request_script();
		}
	}

	/**
	 * Ask for widget.js in the footer, once.
	 *
	 * @param array|null $target Target found by a shortcode, block or Elementor widget.
	 */
	public static function request_script( $target = null ) {
		if ( null === self::$fallback_target && is_array( $target ) ) {
			self::$fallback_target = $target;
		}
		// External file on purpose: the booking widget is served by larand.md (see readme, External services).
		// No version: larand.md sets the cache headers and ships fixes to every site at once.
		wp_enqueue_script(
			self::HANDLE,
			self::origin() . '/widget.js',
			array(),
			null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
			array(
				'strategy'  => 'async',
				'in_footer' => true,
			)
		);
	}

	/**
	 * Add the data attributes and async to the widget.js tag.
	 *
	 * @param string $tag    Script tag.
	 * @param string $handle Script handle.
	 * @return string
	 */
	public static function script_tag( $tag, $handle ) {
		if ( self::HANDLE !== $handle ) {
			return $tag;
		}
		$attrs  = array();
		$target = self::global_target();
		if ( null === $target ) {
			$target = self::$fallback_target;
		}
		if ( $target ) {
			$attrs[ 'network' === $target['kind'] ? 'data-network' : 'data-salon' ] = $target['slug'];
		}
		$attrs['data-via']  = 'wordpress';
		$attrs['data-lang'] = self::lang();
		if ( self::$floating ) {
			$settings = self::settings();
			if ( '' !== $settings['text'] ) {
				$attrs['data-text'] = $settings['text'];
			}
			if ( in_array( $settings['position'], array( 'left', 'right' ), true ) ) {
				$attrs['data-position'] = $settings['position'];
			}
		} else {
			$attrs['data-button'] = 'none';
		}
		$html = '';
		foreach ( $attrs as $name => $value ) {
			$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}
		if ( false === strpos( $tag, ' async' ) ) {
			$html .= ' async';
		}
		$tagged = preg_replace( '/^<script\b/', '<script' . $html, $tag, 1 );
		return is_string( $tagged ) ? $tagged : $tag;
	}

	/**
	 * "Settings" link on the plugins screen.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=la-rand' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'la-rand' ) . '</a>' );
		return $links;
	}
}
