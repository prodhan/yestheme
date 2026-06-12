<?php
/**
 * 404 template.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section section-hero">
	<div class="container hero-inner">
		<p class="eyebrow">404</p>
		<h1><?php esc_html_e( "We Can't Find That Page", 'yestheme' ); ?></h1>
		<p class="hero-sub"><?php esc_html_e( 'The page may have moved or no longer exists. Try a search, or head back to one of our services.', 'yestheme' ); ?></p>
		<form role="search" method="get" class="blog-search blog-search-centered" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="s-404"><?php esc_html_e( 'Search', 'yestheme' ); ?></label>
			<input type="search" id="s-404" name="s" placeholder="<?php esc_attr_e( 'Search the site', 'yestheme' ); ?>">
			<button type="submit" class="btn"><?php esc_html_e( 'Search', 'yestheme' ); ?></button>
		</form>
		<div class="wp-block-buttons hero-actions">
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'yestheme' ); ?></a></div>
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Read the Blog', 'yestheme' ); ?></a></div>
		</div>
	</div>
</section>

<?php
get_footer();
