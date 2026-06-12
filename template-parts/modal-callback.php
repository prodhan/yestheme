<?php
/**
 * Request-a-Callback modal.
 *
 * Uses the native <dialog> element: showModal() gives us top-layer rendering,
 * focus containment, and Escape-to-close for free (minimal JS).
 * Openers are any element with [data-modal-open="callback"]; without JS those
 * openers fall back to their href (/contact/).
 *
 * The form itself comes from Contact Form 7 (Phase 6) via yestheme_callback_form();
 * until a form is configured the modal shows direct contact links instead.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;
?>
<dialog id="modal-callback" class="modal" aria-labelledby="modal-callback-title">
	<div class="modal-inner">
		<button type="button" class="modal-close" data-modal-close>
			<span class="screen-reader-text"><?php esc_html_e( 'Close', 'yestheme' ); ?></span>
			<?php yestheme_icon( 'close', '', 20 ); ?>
		</button>

		<h2 class="modal-title" id="modal-callback-title"><?php esc_html_e( 'Request a Callback', 'yestheme' ); ?></h2>
		<p class="modal-intro"><?php esc_html_e( "Leave your details and we'll call you at your preferred time.", 'yestheme' ); ?></p>

		<?php
		$yestheme_form = yestheme_callback_form();
		if ( $yestheme_form ) {
			// Consent text is part of the CF7 form template itself.
			echo $yestheme_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CF7 shortcode output, escaped by CF7.
		} else {
			?>
			<ul class="modal-contact-list">
				<li>
					<?php yestheme_icon( 'phone', '', 18 ); ?>
					<a href="tel:<?php echo esc_attr( yestheme_info( 'phone_tel' ) ); ?>">
						<?php
						/* translators: %s: phone number. */
						printf( esc_html__( 'Call us on %s', 'yestheme' ), esc_html( yestheme_info( 'phone_display' ) ) );
						?>
					</a>
				</li>
				<li>
					<?php yestheme_icon( 'mail', '', 18 ); ?>
					<a href="mailto:<?php echo esc_attr( yestheme_info( 'email' ) ); ?>">
						<?php
						/* translators: %s: email address. */
						printf( esc_html__( 'Email %s', 'yestheme' ), esc_html( yestheme_info( 'email' ) ) );
						?>
					</a>
				</li>
				<li>
					<?php yestheme_icon( 'arrow-right', '', 18 ); ?>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Use the contact page', 'yestheme' ); ?></a>
				</li>
			</ul>
			<p class="modal-consent"><?php esc_html_e( 'By requesting a callback you are agreeing to us contacting you on the details provided.', 'yestheme' ); ?></p>
			<?php
		}
		?>
	</div>
</dialog>
