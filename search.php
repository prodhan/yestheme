<?php
/**
 * Search results.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section section-hero blog-hero">
	<div class="container hero-inner">
		<p class="eyebrow"><?php esc_html_e( 'Search', 'yestheme' ); ?></p>
		<h1>
		<?php
		/* translators: %s: search query. */
		printf( esc_html__( 'Results for "%s"', 'yestheme' ), esc_html( get_search_query() ) );
		?>
		</h1>
	</div>
</section>

<div class="container section blog-archive">
	<?php yestheme_blog_filter_bar(); ?>

	<?php if ( have_posts() ) : ?>
		<div class="grid grid-3 post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card-post' );
			endwhile;
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 2,
				'prev_text' => __( 'Previous', 'yestheme' ),
				'next_text' => __( 'Next', 'yestheme' ),
			)
		);
		?>
	<?php else : ?>
		<p>
		<?php
		esc_html_e( 'Nothing matched your search. Try different keywords, or browse the categories above.', 'yestheme' );
		?>
		</p>
	<?php endif; ?>
</div>

<?php
get_footer();
