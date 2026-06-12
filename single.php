<?php
/**
 * Single post: semantic article, TOC, E-E-A-T author box, related posts,
 * callback CTAs, plain share links, reading progress bar.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$yestheme_cats     = get_the_category();
	$yestheme_author   = get_the_author();
	$yestheme_bio      = get_the_author_meta( 'description' );
	$yestheme_share_ti = rawurlencode( get_the_title() );
	$yestheme_share_ur = rawurlencode( get_permalink() );
	?>

	<?php if ( yestheme_setting( 'blog_show_progress' ) ) : ?>
		<div class="progress-bar" aria-hidden="true"><span></span></div>
	<?php endif; ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-article' ); ?>>
		<header class="post-header">
			<div class="container container-post">
				<?php if ( $yestheme_cats ) : ?>
					<a class="chip chip-sm" href="<?php echo esc_url( get_category_link( $yestheme_cats[0] ) ); ?>"><?php echo esc_html( $yestheme_cats[0]->name ); ?></a>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<div class="post-byline">
					<?php if ( yestheme_setting( 'blog_show_author' ) ) : ?>
						<span class="author-avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $yestheme_author, 0, 1 ) ); ?></span>
						<span><?php echo esc_html( $yestheme_author ); ?></span>
						<span class="meta-sep">&middot;</span>
					<?php endif; ?>
					<?php yestheme_post_meta(); ?>
				</div>
			</div>
		</header>

		<div class="container container-post post-layout">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="post-hero-image">
					<?php
					the_post_thumbnail(
						'yestheme-wide',
						array(
							'fetchpriority' => 'high',
							'decoding'      => 'async',
						)
					);
					?>
				</figure>
			<?php endif; ?>

			<?php yestheme_post_toc(); ?>

			<div class="post-body">
				<?php the_content(); ?>
			</div>

			<?php echo yestheme_post_cta( 'end' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helper escapes internally. ?>

			<div class="post-share">
				<span><?php esc_html_e( 'Share:', 'yestheme' ); ?></span>
				<a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?text=' . $yestheme_share_ti . '&url=' . $yestheme_share_ur ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'X / Twitter', 'yestheme' ); ?></a>
				<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $yestheme_share_ur ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'Facebook', 'yestheme' ); ?></a>
				<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $yestheme_share_ur ); ?>" rel="noopener noreferrer"><?php esc_html_e( 'LinkedIn', 'yestheme' ); ?></a>
				<a href="<?php echo esc_url( 'mailto:?subject=' . $yestheme_share_ti . '&body=' . $yestheme_share_ur ); ?>"><?php esc_html_e( 'Email', 'yestheme' ); ?></a>
			</div>

			<?php if ( yestheme_setting( 'blog_show_author' ) ) : ?>
			<aside class="author-box">
				<span class="author-avatar author-avatar-lg" aria-hidden="true"><?php echo esc_html( mb_substr( $yestheme_author, 0, 1 ) ); ?></span>
				<div>
					<p class="author-box-name"><?php echo esc_html( $yestheme_author ); ?></p>
					<p class="author-box-bio">
						<?php
						echo $yestheme_bio
							? esc_html( $yestheme_bio )
							: esc_html__( 'Financial advisor at YES Financial Services, regulated by the Central Bank of Ireland. We provide independent advice on pensions, savings, insurance and mortgages.', 'yestheme' );
						?>
					</p>
				</div>
			</aside>
			<?php endif; ?>
		</div>
	</article>

	<?php
	$yestheme_related_count = min( 6, (int) yestheme_setting( 'blog_related_count' ) );
	$yestheme_related       = $yestheme_related_count ? yestheme_related_posts( $yestheme_related_count ) : array();
	if ( $yestheme_related ) :
		?>
		<section class="section section-surface related-section">
			<div class="container">
				<div class="section-head">
					<h2><?php esc_html_e( 'Related Articles', 'yestheme' ); ?></h2>
				</div>
				<div class="grid grid-3 post-grid">
					<?php
					global $post;
					foreach ( $yestheme_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						setup_postdata( $post );
						get_template_part( 'template-parts/card-post' );
					endforeach;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
