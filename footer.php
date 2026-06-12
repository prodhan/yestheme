<?php
/**
 * Site footer: deep-teal anchor section with contact info, services, hours.
 * Everything is editable in Customizer → YES Theme Settings.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

$yestheme_copyright = yestheme_info( 'footer_copyright' );
if ( $yestheme_copyright ) {
	$yestheme_copyright = str_replace( '{year}', gmdate( 'Y' ), $yestheme_copyright );
} else {
	$yestheme_copyright = '© ' . gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' );
}
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<h2 class="footer-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
				<p><?php echo esc_html( yestheme_info( 'tagline' ) ); ?></p>
				<?php if ( yestheme_setting( 'footer_show_regulated' ) ) : ?>
					<p><?php echo esc_html( yestheme_info( 'regulated' ) ); ?>.</p>
				<?php endif; ?>
			</div>
			<div>
				<h2 class="footer-title"><?php echo esc_html( yestheme_info( 'footer_heading_contact' ) ); ?></h2>
				<ul>
					<li><?php yestheme_icon( 'map-pin', '', 16 ); ?> <?php echo esc_html( yestheme_info( 'address' ) ); ?></li>
					<li><?php yestheme_icon( 'phone', '', 16 ); ?> <a href="tel:<?php echo esc_attr( yestheme_info( 'phone_tel' ) ); ?>"><?php echo esc_html( yestheme_info( 'phone_display' ) ); ?></a></li>
					<li><?php yestheme_icon( 'mail', '', 16 ); ?> <a href="mailto:<?php echo esc_attr( yestheme_info( 'email' ) ); ?>"><?php echo esc_html( yestheme_info( 'email' ) ); ?></a></li>
				</ul>
			</div>
			<div>
				<h2 class="footer-title"><?php echo esc_html( yestheme_info( 'footer_heading_services' ) ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'yestheme_footer_menu_fallback',
					)
				);
				?>
			</div>
			<div>
				<h2 class="footer-title"><?php echo esc_html( yestheme_info( 'footer_heading_hours' ) ); ?></h2>
				<p><?php echo esc_html( yestheme_info( 'hours' ) ); ?></p>
				<?php if ( yestheme_setting( 'footer_show_socials' ) ) : ?>
					<ul class="social-list">
						<?php
						$yestheme_socials = array(
							'facebook'  => __( 'Facebook', 'yestheme' ),
							'twitter'   => __( 'X (Twitter)', 'yestheme' ),
							'linkedin'  => __( 'LinkedIn', 'yestheme' ),
							'instagram' => __( 'Instagram', 'yestheme' ),
							'tiktok'    => __( 'TikTok', 'yestheme' ),
						);
						foreach ( $yestheme_socials as $yestheme_key => $yestheme_label ) :
							$yestheme_url = yestheme_info( $yestheme_key );
							if ( ! $yestheme_url ) {
								continue;
							}
							?>
							<li>
								<a href="<?php echo esc_url( $yestheme_url ); ?>" rel="noopener noreferrer">
									<span class="screen-reader-text"><?php echo esc_html( $yestheme_label ); ?></span>
									<?php yestheme_icon( $yestheme_key, '', 18 ); ?>
								</a>
							</li>
						<?php endforeach; ?>
						<li>
							<a href="mailto:<?php echo esc_attr( yestheme_info( 'email' ) ); ?>">
								<span class="screen-reader-text"><?php esc_html_e( 'Email', 'yestheme' ); ?></span>
								<?php yestheme_icon( 'mail', '', 18 ); ?>
							</a>
						</li>
					</ul>
				<?php endif; ?>
			</div>
		</div>
		<div class="footer-bottom">
			<p><?php echo esc_html( $yestheme_copyright ); ?></p>
			<?php if ( yestheme_setting( 'footer_show_regulated' ) ) : ?>
				<p><?php echo esc_html( yestheme_info( 'regulated' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php
get_template_part( 'template-parts/modal-callback' );
wp_footer();
?>
</body>
</html>
