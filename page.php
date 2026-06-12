<?php
/**
 * Page template.
 *
 * Pages are composed from full-width section patterns that carry their own
 * H1 (hero) and inner .container, so the content is rendered unwrapped and
 * no page title is printed. Plain blocks outside a .section are constrained
 * by the .page-content CSS rule instead.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;

get_footer();
