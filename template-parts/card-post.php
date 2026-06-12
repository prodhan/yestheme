<?php
/**
 * Post card used in blog/archive/search/related grids.
 *
 * The media area has a fixed aspect ratio (CSS) so cards never shift layout,
 * with or without a featured image.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

$yestheme_cat = get_the_category();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card-post' ); ?>>
	<a class="card-post-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'yestheme-card',
				array(
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
		} else {
			?>
			<span class="card-post-placeholder"><?php yestheme_icon( 'trending-up', '', 36 ); ?></span>
			<?php
		}
		?>
	</a>
	<div class="card-post-body">
		<?php if ( $yestheme_cat && yestheme_setting( 'blog_show_category_chip' ) ) : ?>
			<a class="chip chip-sm" href="<?php echo esc_url( get_category_link( $yestheme_cat[0] ) ); ?>"><?php echo esc_html( $yestheme_cat[0]->name ); ?></a>
		<?php endif; ?>
		<h2 class="card-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="card-post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), max( 5, (int) yestheme_setting( 'blog_excerpt_words' ) ) ) ); ?></p>
		<?php yestheme_post_meta(); ?>
	</div>
</article>
