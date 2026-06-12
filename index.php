<?php
/**
 * Fallback template.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="container section">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php if ( ! is_singular() ) : ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				<?php else : ?>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'yestheme' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
