( function () {
	'use strict';

	var origin = ( window.laRandAdmin && window.laRandAdmin.origin ) || 'https://larand.md';
	var slug = document.getElementById( 'la_rand_slug' );
	var verify = document.getElementById( 'la_rand_verify' );
	var selected = document.getElementById( 'la_rand_selected' );
	var radios = document.querySelectorAll( 'input[name="la_rand_settings[floating]"]' );
	var types = document.querySelectorAll( 'input[name="la_rand_settings[type]"]' );

	function updateVerify() {
		if ( ! slug || ! verify ) {
			return;
		}
		var value = slug.value.trim().toLowerCase();
		var network = false;
		for ( var i = 0; i < types.length; i++ ) {
			if ( types[ i ].checked && 'network' === types[ i ].value ) {
				network = true;
			}
		}
		if ( /^[a-z0-9-]+$/.test( value ) ) {
			verify.href = origin + ( network ? '/w/r/' : '/w/' ) + value;
			verify.hidden = false;
		} else {
			verify.hidden = true;
		}
	}

	function updateWhere() {
		if ( ! selected ) {
			return;
		}
		var show = false;
		for ( var i = 0; i < radios.length; i++ ) {
			if ( radios[ i ].checked && 'selected' === radios[ i ].value ) {
				show = true;
			}
		}
		selected.hidden = ! show;
	}

	if ( slug ) {
		slug.addEventListener( 'input', updateVerify );
	}
	for ( var t = 0; t < types.length; t++ ) {
		types[ t ].addEventListener( 'change', updateVerify );
	}
	for ( var r = 0; r < radios.length; r++ ) {
		radios[ r ].addEventListener( 'change', updateWhere );
	}
	updateVerify();
	updateWhere();
}() );
