<?php
/**
 * Site header: sticky slim bar with nav and callback CTA.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();

// Inline the SVG sprite once so <use> references resolve with zero requests.
$yestheme_sprite = YESTHEME_DIR . '/assets/icons/sprite.svg';
if ( is_readable( $yestheme_sprite ) ) {
	echo file_get_contents( $yestheme_sprite ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static theme-bundled file.
}
?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'yestheme' ); ?></a>

<header class="site-header<?php echo yestheme_setting( 'header_sticky' ) ? '' : ' header-static'; ?>">
	<div class="container">
		<?php if ( has_custom_logo() ) : ?>
			<div class="brand"><?php the_custom_logo(); // Outputs its own home link. ?></div>
		<?php else : ?>
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
			</a>
		<?php endif; ?>

		<nav id="site-nav" class="nav-primary" aria-label="<?php esc_attr_e( 'Primary', 'yestheme' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'nav-list',
					'container'      => false,
					'fallback_cb'    => 'yestheme_primary_menu_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>

		<button class="nav-toggle" aria-expanded="false" aria-controls="site-nav">
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'yestheme' ); ?></span>
			<?php yestheme_icon( 'menu' ); ?>
		</button>

		<?php if ( yestheme_setting( 'header_cta_show' ) ) : ?>
			<a class="btn btn-ghost header-cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" data-modal-open="callback">
				<?php echo esc_html( yestheme_info( 'cta_label' ) ); ?>
			</a>
		<?php endif; ?>
	</div>
</header>

<main id="main">
