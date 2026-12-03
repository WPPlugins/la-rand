<?php
/**
 * Elementor widget "La Rând booking".
 *
 * @package La_Rand
 */

defined( 'ABSPATH' ) || exit;

/**
 * The widget, rendered by the same code as the shortcode.
 */
class La_Rand_Elementor_Widget extends \Elementor\Widget_Base {

	/**
	 * Widget name.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'la-rand-booking';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'La Rând booking', 'la-rand' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-calendar';
	}

	/**
	 * Widget categories.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'general' );
	}

	/**
	 * Widget search keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'booking', 'appointment', 'salon', 'larand', 'la rand' );
	}

	/**
	 * Controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_booking',
			array( 'label' => esc_html__( 'Booking', 'la-rand' ) )
		);

		$this->add_control(
			'type',
			array(
				'label'   => esc_html__( 'Form', 'la-rand' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'button',
				'options' => array(
					'button' => esc_html__( 'Booking button', 'la-rand' ),
					'inline' => esc_html__( 'Booking form inside the page', 'la-rand' ),
				),
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Button text', 'la-rand' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Book an appointment', 'la-rand' ),
				'condition'   => array( 'type' => 'button' ),
			)
		);

		$this->add_control(
			'style',
			array(
				'label'     => esc_html__( 'Look', 'la-rand' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'button',
				'options'   => array(
					'button' => esc_html__( 'Button', 'la-rand' ),
					'plain'  => esc_html__( 'Plain link', 'la-rand' ),
				),
				'condition' => array( 'type' => 'button' ),
			)
		);

		$this->add_control(
			'salon',
			array(
				'label'       => esc_html__( 'Salon address (optional)', 'la-rand' ),
				'description' => esc_html__( 'Leave empty to use the salon from Settings, La Rând.', 'la-rand' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'service',
			array(
				'label' => esc_html__( 'Service number (optional)', 'la-rand' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'specialist',
			array(
				'label' => esc_html__( 'Specialist number (optional)', 'la-rand' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Front end output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$atts     = array();
		foreach ( array( 'type', 'text', 'style', 'salon', 'service', 'specialist' ) as $key ) {
			if ( isset( $settings[ $key ] ) && is_string( $settings[ $key ] ) ) {
				$atts[ $key ] = $settings[ $key ];
			}
		}
		echo wp_kses( La_Rand_Renderer::render( $atts ), La_Rand_Renderer::allowed_html() );
	}
}
