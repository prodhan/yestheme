<?php
/**
 * Contact Form 7 integration.
 *
 * The callback form renders inside the sitewide modal (and on the contact
 * page), so CF7 assets are needed on every page; we keep them but make the
 * scripts deferred so they stay off the critical path. CF7 6.x runs without
 * jQuery, which stays deregistered for visitors (see cleanup.php).
 *
 * Override the form with: add_filter( 'yestheme/callback_form_id', fn() => '<hash-or-id>' );
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the callback CF7 form, if CF7 is active.
 *
 * @return string Form HTML, or empty string when unavailable.
 */
function yestheme_callback_form() {
	if ( ! function_exists( 'wpcf7_contact_form' ) ) {
		return '';
	}
	// Editable in Customizer → YES Theme Settings → Business Info;
	// the filter remains available for code-level overrides.
	$form_id = apply_filters( 'yestheme/callback_form_id', yestheme_info( 'callback_form_id' ) );
	if ( ! $form_id ) {
		return '';
	}
	return do_shortcode( '[contact-form-7 id="' . esc_attr( $form_id ) . '" title="Callback Form"]' );
}

/**
 * Defer CF7 front-end scripts (no inline dependencies require execution order
 * relative to the document).
 */
function yestheme_defer_cf7_scripts() {
	foreach ( array( 'contact-form-7', 'swv' ) as $handle ) {
		if ( wp_script_is( $handle, 'registered' ) ) {
			wp_script_add_data( $handle, 'strategy', 'defer' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'yestheme_defer_cf7_scripts', 20 );
