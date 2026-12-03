( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;

	function digits( value ) {
		return String( value ).replace( /[^0-9]/g, '' );
	}

	function slug( value ) {
		return String( value ).toLowerCase().replace( /[^a-z0-9-]/g, '' );
	}

	function Edit( props ) {
		var attributes = props.attributes;
		var set = props.setAttributes;
		var isInline = 'inline' === attributes.type;
		var blockProps = useBlockProps();
		var label = attributes.text || __( 'Book an appointment', 'la-rand' );

		var preview;
		if ( isInline ) {
			preview = el(
				'div',
				{
					style: {
						border: '1px dashed currentColor',
						borderRadius: '8px',
						padding: '32px 16px',
						textAlign: 'center',
					},
				},
				__( 'The La Rând booking form shows here, on the page.', 'la-rand' )
			);
		} else {
			preview = el(
				'span',
				{
					className: 'plain' === attributes.style ? '' : 'la-rand-button',
					style:
						'plain' === attributes.style
							? { textDecoration: 'underline' }
							: {
									display: 'inline-block',
									padding: '0.7em 1.4em',
									border: '2px solid currentColor',
									borderRadius: '6px',
									fontWeight: 600,
							  },
				},
				label
			);
		}

		var controls = [
			el( SelectControl, {
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
				key: 'type',
				label: __( 'Form', 'la-rand' ),
				value: attributes.type,
				options: [
					{ label: __( 'Booking button', 'la-rand' ), value: 'button' },
					{ label: __( 'Booking form inside the page', 'la-rand' ), value: 'inline' },
				],
				onChange: function ( value ) {
					set( { type: value } );
				},
			} ),
		];
		if ( ! isInline ) {
			controls.push(
				el( TextControl, {
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
					key: 'text',
					label: __( 'Button text', 'la-rand' ),
					value: attributes.text,
					placeholder: __( 'Book an appointment', 'la-rand' ),
					onChange: function ( value ) {
						set( { text: value } );
					},
				} ),
				el( SelectControl, {
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
					key: 'style',
					label: __( 'Look', 'la-rand' ),
					value: attributes.style,
					options: [
						{ label: __( 'Button', 'la-rand' ), value: 'button' },
						{ label: __( 'Plain link', 'la-rand' ), value: 'plain' },
					],
					onChange: function ( value ) {
						set( { style: value } );
					},
				} )
			);
		}
		controls.push(
			el( TextControl, {
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
				key: 'salon',
				label: __( 'Salon address (optional)', 'la-rand' ),
				help: __( 'Leave empty to use the salon from Settings, La Rând.', 'la-rand' ),
				value: attributes.salon,
				onChange: function ( value ) {
					set( { salon: slug( value ) } );
				},
			} ),
			el( TextControl, {
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
				key: 'network',
				label: __( 'Network address (optional)', 'la-rand' ),
				value: attributes.network,
				onChange: function ( value ) {
					set( { network: slug( value ) } );
				},
			} ),
			el( TextControl, {
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
				key: 'service',
				label: __( 'Service number (optional)', 'la-rand' ),
				value: attributes.service,
				onChange: function ( value ) {
					set( { service: digits( value ) } );
				},
			} ),
			el( TextControl, {
				__nextHasNoMarginBottom: true,
				__next40pxDefaultSize: true,
				key: 'specialist',
				label: __( 'Specialist number (optional)', 'la-rand' ),
				value: attributes.specialist,
				onChange: function ( value ) {
					set( { specialist: digits( value ) } );
				},
			} )
		);

		return el(
			'div',
			blockProps,
			el(
				InspectorControls,
				null,
				el( PanelBody, { title: __( 'Booking', 'la-rand' ), initialOpen: true }, controls )
			),
			preview
		);
	}

	wp.blocks.registerBlockType( 'la-rand/booking', {
		edit: Edit,
		save: function () {
			return null;
		},
	} );
}( window.wp ) );
