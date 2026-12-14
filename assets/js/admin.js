/**
 * Opens and closes the (i) explanations on the settings page.
 */
( function () {
	var buttons = document.querySelectorAll( '.tmufs-help-button' );

	function toggle( button, open ) {
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		document.getElementById( button.getAttribute( 'aria-controls' ) ).hidden = ! open;
	}

	Array.prototype.forEach.call( buttons, function ( button ) {
		button.addEventListener( 'click', function () {
			toggle( button, 'true' !== button.getAttribute( 'aria-expanded' ) );
		} );

		button.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				toggle( button, false );
			}
		} );
	} );

	var message = document.getElementById( 'tmufs-host-message' );
	if ( message ) {
		message.value = message.value.trim();
		message.addEventListener( 'focus', function () {
			message.select();
		} );
	}
}() );
