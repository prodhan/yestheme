<?php
/**
 * Front page template.
 *
 * The homepage is a static page composed entirely from the theme's section
 * patterns (hero, services grid, stats, steps, testimonials, FAQ, CTA), so
 * editors can reorder/edit sections in the block editor. Content renders
 * unwrapped: every section carries its own background and .container, and
 * the hero supplies the H1.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;

get_footer();
