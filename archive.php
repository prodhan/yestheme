<?php
/**
 * Archives (category, tag, author, date).
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section section-hero blog-hero">
	<div class="container hero-inner">
		<p class="eyebrow"><?php esc_html_e( 'Insights', 'yestheme' ); ?></p>
		<h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<p class="hero-sub"><?php echo esc_html( wp_strip_all_tags( get_the_archive_description() ) ); ?></p>
		<?php endif; ?>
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
		<p><?php esc_html_e( 'Nothing found in this archive.', 'yestheme' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
