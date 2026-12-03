<?php
/**
 * Settings page: Settings, La Rând.
 *
 * @package La_Rand
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings API page.
 */
final class La_Rand_Settings {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	/**
	 * Menu entry.
	 */
	public static function add_page() {
		add_options_page(
			__( 'La Rând', 'la-rand' ),
			__( 'La Rând', 'la-rand' ),
			'manage_options',
			'la-rand',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Option, sections and fields.
	 */
	public static function register() {
		register_setting(
			'la_rand',
			LA_RAND_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => La_Rand::defaults(),
			)
		);

		add_settings_section( 'la_rand_salon', __( 'Your salon', 'la-rand' ), array( __CLASS__, 'section_salon' ), 'la-rand' );
		add_settings_field( 'la_rand_slug', __( 'Address on La Rând', 'la-rand' ), array( __CLASS__, 'field_slug' ), 'la-rand', 'la_rand_salon', array( 'label_for' => 'la_rand_slug' ) );

		add_settings_section( 'la_rand_floating', __( 'Floating button', 'la-rand' ), array( __CLASS__, 'section_floating' ), 'la-rand' );
		add_settings_field( 'la_rand_where', __( 'Show on', 'la-rand' ), array( __CLASS__, 'field_where' ), 'la-rand', 'la_rand_floating' );
		add_settings_field( 'la_rand_text', __( 'Button text', 'la-rand' ), array( __CLASS__, 'field_text' ), 'la-rand', 'la_rand_floating', array( 'label_for' => 'la_rand_text' ) );
		add_settings_field( 'la_rand_position', __( 'Position', 'la-rand' ), array( __CLASS__, 'field_position' ), 'la-rand', 'la_rand_floating', array( 'label_for' => 'la_rand_position' ) );
	}

	/**
	 * Sanitize the whole option.
	 *
	 * @param mixed $input Submitted values.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$old   = La_Rand::settings();
		$input = is_array( $input ) ? $input : array();
		$out   = La_Rand::defaults();

		$out['type'] = isset( $input['type'] ) && 'network' === $input['type'] ? 'network' : 'salon';

		$slug = isset( $input['slug'] ) ? strtolower( trim( sanitize_text_field( (string) $input['slug'] ) ) ) : '';
		if ( '' === $slug || preg_match( '/^[a-z0-9-]{1,80}$/', $slug ) ) {
			$out['slug'] = $slug;
		} else {
			$out['slug'] = La_Rand::clean_slug( $old['slug'] );
			$already = wp_list_filter( get_settings_errors( LA_RAND_OPTION ), array( 'code' => 'la_rand_slug' ) );
			if ( empty( $already ) ) {
				add_settings_error( LA_RAND_OPTION, 'la_rand_slug', __( 'The address can only have lowercase letters, digits and hyphens, for example oxo-barber-studio.', 'la-rand' ) );
			}
		}

		$out['floating'] = isset( $input['floating'] ) && in_array( $input['floating'], array( 'all', 'selected', 'none' ), true ) ? $input['floating'] : 'all';

		$pages = isset( $input['pages'] ) ? array_filter( array_map( 'absint', (array) $input['pages'] ) ) : array();
		$ids   = array();
		if ( isset( $input['ids'] ) ) {
			$ids = array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) $input['ids'] ) ) );
		}
		$out['pages'] = array_values( array_unique( $pages ) );
		$out['ids']   = implode( ',', array_unique( $ids ) );

		$text = isset( $input['text'] ) ? sanitize_text_field( (string) $input['text'] ) : '';
		$text = wp_html_excerpt( $text, 40 );
		$out['text'] = $text;

		$out['position'] = isset( $input['position'] ) && in_array( $input['position'], array( 'left', 'right' ), true ) ? $input['position'] : '';

		return $out;
	}

	/**
	 * Settings page scripts.
	 *
	 * @param string $hook Current admin page.
	 */
	public static function assets( $hook ) {
		if ( 'settings_page_la-rand' !== $hook ) {
			return;
		}
		wp_enqueue_script( 'la-rand-admin', LA_RAND_URL . 'assets/admin.js', array(), LA_RAND_VERSION, true );
		wp_localize_script(
			'la-rand-admin',
			'laRandAdmin',
			array( 'origin' => La_Rand::origin() )
		);
	}

	/**
	 * Page.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'La Rând: online booking', 'la-rand' ); ?></h1>
			<p><?php esc_html_e( 'Let your clients book from your website. The booking itself runs on larand.md, and the plugin only puts it on your pages.', 'la-rand' ); ?></p>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'la_rand' );
				do_settings_sections( 'la-rand' );
				submit_button();
				?>
			</form>
			<hr />
			<h2><?php esc_html_e( 'Put it on a page', 'la-rand' ); ?></h2>
			<p><?php esc_html_e( 'Booking button:', 'la-rand' ); ?> <code>[larand text="<?php echo esc_html( __( 'Book an appointment', 'la-rand' ) ); ?>"]</code></p>
			<p><?php esc_html_e( 'Booking form inside the page:', 'la-rand' ); ?> <code>[larand type="inline"]</code></p>
			<p>
				<?php esc_html_e( 'Options:', 'la-rand' ); ?>
				<code>salon</code>, <code>network</code>, <code>service</code>, <code>specialist</code>, <code>class</code>, <code>style="plain"</code>.
			</p>
			<p><?php esc_html_e( 'In the block editor, add the block "La Rând booking". In Elementor, use the widget "La Rând booking".', 'la-rand' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Section: salon.
	 */
	public static function section_salon() {
		echo '<p>' . esc_html__( 'Enter the address of your salon (or network) on La Rând.', 'la-rand' ) . '</p>';
		echo '<p>' . esc_html__( 'Then, in La Rând, open Panel, "On your website", and turn on "Booking on your website". Until it is on, the button and the form do not show on your site.', 'la-rand' ) . '</p>';
	}

	/**
	 * Section: floating button.
	 */
	public static function section_floating() {
		echo '<p>' . esc_html__( 'A button that stays in the corner of the page and opens the booking. If a page has a booking form inside it, the floating button is not shown there.', 'la-rand' ) . '</p>';
	}

	/**
	 * Field: type and slug.
	 */
	public static function field_slug() {
		$settings = La_Rand::settings();
		$target   = La_Rand::global_target();
		$verify   = $target ? La_Rand::booking_url( $target, 'ro' ) : '';
		?>
		<p>
			<label>
				<input type="radio" name="<?php echo esc_attr( LA_RAND_OPTION ); ?>[type]" value="salon" <?php checked( 'network' !== $settings['type'] ); ?> />
				<?php esc_html_e( 'A salon', 'la-rand' ); ?>
			</label>
			&nbsp;
			<label>
				<input type="radio" name="<?php echo esc_attr( LA_RAND_OPTION ); ?>[type]" value="network" <?php checked( 'network', $settings['type'] ); ?> />
				<?php esc_html_e( 'A network of salons', 'la-rand' ); ?>
			</label>
		</p>
		<p>
			<input type="text" id="la_rand_slug" class="regular-text" name="<?php echo esc_attr( LA_RAND_OPTION ); ?>[slug]" value="<?php echo esc_attr( $settings['slug'] ); ?>" pattern="[a-z0-9\-]+" maxlength="80" placeholder="oxo-barber-studio" autocomplete="off" spellcheck="false" />
			<a id="la_rand_verify" class="button" href="<?php echo esc_url( $verify ); ?>" target="_blank" rel="noopener noreferrer"<?php echo '' === $verify ? ' hidden' : ''; ?>><?php esc_html_e( 'Check', 'la-rand' ); ?></a>
		</p>
		<details>
			<summary><?php esc_html_e( 'Where do I find my address?', 'la-rand' ); ?></summary>
			<p>
				<?php esc_html_e( 'Sign in to La Rând, open Panel, then "On your website" (larand.md/pro/panou/site). The address is in the installation code, after data-salon=. It is also the last part of your salon link, for example larand.md/s/oxo-barber-studio. For a network, it is the last part of larand.md/r/your-network.', 'la-rand' ); ?>
			</p>
		</details>
		<?php
	}

	/**
	 * Field: where the floating button shows.
	 */
	public static function field_where() {
		$settings = La_Rand::settings();
		$name     = LA_RAND_OPTION;
		$pages    = get_pages( array( 'number' => 500 ) );
		$selected = array_map( 'absint', (array) $settings['pages'] );
		$options  = array(
			'all'      => __( 'All pages', 'la-rand' ),
			'selected' => __( 'Only the pages I choose', 'la-rand' ),
			'none'     => __( 'Nowhere (I use the shortcode, block or widget)', 'la-rand' ),
		);
		?>
		<fieldset>
			<?php foreach ( $options as $value => $label ) : ?>
				<p>
					<label>
						<input type="radio" name="<?php echo esc_attr( $name ); ?>[floating]" value="<?php echo esc_attr( $value ); ?>" <?php checked( $value, $settings['floating'] ); ?> />
						<?php echo esc_html( $label ); ?>
					</label>
				</p>
			<?php endforeach; ?>
			<div id="la_rand_selected">
				<p>
					<label for="la_rand_pages"><?php esc_html_e( 'Pages', 'la-rand' ); ?></label><br />
					<select id="la_rand_pages" name="<?php echo esc_attr( $name ); ?>[pages][]" multiple size="8" style="min-width:20em">
						<?php foreach ( $pages as $page ) : ?>
							<option value="<?php echo esc_attr( (string) $page->ID ); ?>" <?php selected( in_array( (int) $page->ID, $selected, true ) ); ?>><?php echo esc_html( get_the_title( $page ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p>
					<label for="la_rand_ids"><?php esc_html_e( 'Other pages or posts, by ID (separated by commas)', 'la-rand' ); ?></label><br />
					<input type="text" id="la_rand_ids" class="regular-text" name="<?php echo esc_attr( $name ); ?>[ids]" value="<?php echo esc_attr( $settings['ids'] ); ?>" placeholder="12, 48" />
				</p>
			</div>
		</fieldset>
		<?php
	}

	/**
	 * Field: text override.
	 */
	public static function field_text() {
		$settings = La_Rand::settings();
		?>
		<input type="text" id="la_rand_text" class="regular-text" maxlength="40" name="<?php echo esc_attr( LA_RAND_OPTION ); ?>[text]" value="<?php echo esc_attr( $settings['text'] ); ?>" />
		<p class="description"><?php esc_html_e( 'Leave empty to use the text from your La Rând account.', 'la-rand' ); ?></p>
		<?php
	}

	/**
	 * Field: position override.
	 */
	public static function field_position() {
		$settings = La_Rand::settings();
		?>
		<select id="la_rand_position" name="<?php echo esc_attr( LA_RAND_OPTION ); ?>[position]">
			<option value="" <?php selected( '', $settings['position'] ); ?>><?php esc_html_e( 'From your La Rând account', 'la-rand' ); ?></option>
			<option value="left" <?php selected( 'left', $settings['position'] ); ?>><?php esc_html_e( 'Left', 'la-rand' ); ?></option>
			<option value="right" <?php selected( 'right', $settings['position'] ); ?>><?php esc_html_e( 'Right', 'la-rand' ); ?></option>
		</select>
		<p class="description"><?php esc_html_e( 'The shape of the button is set in La Rând, under "On your website".', 'la-rand' ); ?></p>
		<?php
	}
}
