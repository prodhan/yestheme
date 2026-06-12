<?php
/**
 * Blog helpers: read time, related posts, inline callback CTA.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Estimated read time in minutes (200 wpm, minimum 1).
 *
 * @param int|WP_Post|null $post Post.
 * @return int
 */
function yestheme_read_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 1;
	}
	$words = str_word_count( wp_strip_all_tags( $post->post_content ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * Post meta line: date, updated date (when meaningfully later), read time.
 * Each part can be toggled in Customizer → YES Theme Settings → Blog.
 *
 * @param int|WP_Post|null $post Post.
 * @return void
 */
function yestheme_post_meta( $post = null ) {
	$post      = get_post( $post );
	$show_date = yestheme_setting( 'blog_show_date' );
	$show_time = yestheme_setting( 'blog_show_readtime' );
	$show_upd  = yestheme_setting( 'blog_show_updated' );
	if ( ! $show_date && ! $show_time ) {
		return;
	}
	?>
	<p class="post-meta">
		<?php if ( $show_date ) : ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( '', $post ) ); ?></time>
			<?php if ( $show_upd && get_the_modified_time( 'U', false, $post ) > get_the_time( 'U', $post ) + DAY_IN_SECONDS ) : ?>
				<span class="meta-sep">&middot;</span>
				<span><?php esc_html_e( 'Updated', 'yestheme' ); ?>
					<time datetime="<?php echo esc_attr( get_the_modified_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_modified_date( '', $post ) ); ?></time>
				</span>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( $show_date && $show_time ) : ?>
			<span class="meta-sep">&middot;</span>
		<?php endif; ?>
		<?php if ( $show_time ) : ?>
			<span>
			<?php
			/* translators: %d: minutes. */
			printf( esc_html__( '%d min read', 'yestheme' ), (int) yestheme_read_time( $post ) );
			?>
			</span>
		<?php endif; ?>
	</p>
	<?php
}

/**
 * Related posts: same first category, newest first, excluding current.
 *
 * @param int $count How many.
 * @return WP_Post[]
 */
function yestheme_related_posts( $count = 3 ) {
	$cats  = wp_get_post_categories( get_the_ID() );
	$args  = array(
		'posts_per_page'         => $count,
		'post__not_in'           => array( get_the_ID() ),
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'ignore_sticky_posts'    => true,
	);
	if ( $cats ) {
		$args['category__in'] = array( (int) $cats[0] );
	}
	$posts = get_posts( $args );
	// Top up with recent posts if the category is thin.
	if ( count( $posts ) < $count ) {
		$exclude = array_merge( array( get_the_ID() ), wp_list_pluck( $posts, 'ID' ) );
		$posts   = array_merge(
			$posts,
			get_posts(
				array(
					'posts_per_page' => $count - count( $posts ),
					'post__not_in'   => $exclude,
					'no_found_rows'  => true,
				)
			)
		);
	}
	return $posts;
}

/**
 * Markup for the callback CTA box used inside/below post content.
 *
 * @param string $context 'inline' or 'end' (class hook only).
 * @return string
 */
function yestheme_post_cta( $context = 'inline' ) {
	if ( ! yestheme_setting( 'blog_show_cta' ) ) {
		return '';
	}
	return '<aside class="post-cta post-cta-' . esc_attr( $context ) . '">'
		. '<h2 class="post-cta-title">' . esc_html( yestheme_info( 'blog_cta_title' ) ) . '</h2>'
		. '<p>' . esc_html( yestheme_info( 'blog_cta_text' ) ) . '</p>'
		. '<a class="btn js-callback" href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html( yestheme_info( 'blog_cta_button' ) ) . '</a>'
		. '</aside>';
}

/**
 * Slug used for in-article heading anchors (shared by ids + TOC links).
 *
 * @param string $text  Heading text.
 * @param int    $index 1-based position.
 * @return string
 */
function yestheme_heading_anchor( $text, $index ) {
	$slug = sanitize_title( wp_strip_all_tags( $text ) );
	return 'section-' . $index . '-' . substr( $slug, 0, 40 );
}

/**
 * The heading tag (h2/h3/h4) that sections this content: the highest level
 * with at least three occurrences. Older imported posts use h3/h4.
 *
 * @param string $content Content HTML.
 * @return string Tag name, or '' when none qualifies.
 */
function yestheme_toc_tag( $content ) {
	foreach ( array( 'h2', 'h3', 'h4' ) as $tag ) {
		if ( preg_match_all( '/<' . $tag . '\b/i', $content, $m ) >= 3 ) {
			return $tag;
		}
	}
	return '';
}

/**
 * Add anchor ids to section headings of single posts (server-side, so the
 * TOC needs no JS and causes no layout shift).
 *
 * @param string $content Post content.
 * @return string
 */
function yestheme_heading_ids( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$tag = yestheme_toc_tag( $content );
	if ( ! $tag ) {
		return $content;
	}
	$index = 0;
	return preg_replace_callback(
		'/<' . $tag . '\b([^>]*)>(.*?)<\/' . $tag . '>/is',
		function ( $m ) use ( $tag, &$index ) {
			$index++;
			if ( false !== stripos( $m[1], 'id=' ) ) {
				return $m[0];
			}
			return '<' . $tag . $m[1] . ' id="' . esc_attr( yestheme_heading_anchor( $m[2], $index ) ) . '">' . $m[2] . '</' . $tag . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'yestheme_heading_ids', 19 );

/**
 * Server-rendered table of contents for the current post (3+ section
 * headings required). Anchors match yestheme_heading_ids().
 *
 * @return void
 */
function yestheme_post_toc() {
	if ( ! yestheme_setting( 'blog_show_toc' ) ) {
		return;
	}
	$content = (string) get_post_field( 'post_content', get_the_ID() );
	$tag     = yestheme_toc_tag( $content );
	if ( ! $tag || ! preg_match_all( '/<' . $tag . '\b[^>]*>(.*?)<\/' . $tag . '>/is', $content, $m ) ) {
		return;
	}
	?>
	<nav class="post-toc" aria-label="<?php esc_attr_e( 'Table of contents', 'yestheme' ); ?>">
		<p class="post-toc-title"><?php esc_html_e( 'In this article', 'yestheme' ); ?></p>
		<ol>
			<?php foreach ( $m[1] as $i => $heading ) : ?>
				<li><a href="#<?php echo esc_attr( yestheme_heading_anchor( $heading, $i + 1 ) ); ?>"><?php echo esc_html( wp_strip_all_tags( $heading ) ); ?></a></li>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php
}

/**
 * Insert an inline callback CTA before the third section heading of long
 * single posts.
 *
 * @param string $content Post content.
 * @return string
 */
function yestheme_inline_cta( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! yestheme_setting( 'blog_show_cta' ) ) {
		return $content;
	}
	// Prefer H2 sections; fall back to H3/H4 for older imported posts.
	foreach ( array( 'h2', 'h3', 'h4' ) as $tag ) {
		if ( preg_match_all( '/<' . $tag . '\b/i', $content, $m, PREG_OFFSET_CAPTURE ) && count( $m[0] ) >= 3 ) {
			$pos = $m[0][2][1];
			return substr( $content, 0, $pos ) . yestheme_post_cta( 'inline' ) . substr( $content, $pos );
		}
	}
	return $content;
}
add_filter( 'the_content', 'yestheme_inline_cta', 20 );

/**
 * Category filter bar + search, shown on blog/archive/search views.
 *
 * @return void
 */
function yestheme_blog_filter_bar() {
	$cats    = get_categories(
		array(
			'orderby' => 'count',
			'order'   => 'DESC',
			'number'  => 8,
		)
	);
	$current = is_category() ? get_queried_object_id() : 0;
	$blog    = get_permalink( get_option( 'page_for_posts' ) );
	?>
	<div class="blog-filter">
		<ul class="cat-chips">
			<li><a class="chip<?php echo $current ? '' : ' is-active'; ?>" href="<?php echo esc_url( $blog ); ?>"><?php esc_html_e( 'All', 'yestheme' ); ?></a></li>
			<?php foreach ( $cats as $cat ) : ?>
				<li>
					<a class="chip<?php echo (int) $cat->term_id === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $cat ) ); ?>">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<form role="search" method="get" class="blog-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="blog-s"><?php esc_html_e( 'Search articles', 'yestheme' ); ?></label>
			<input type="search" id="blog-s" name="s" placeholder="<?php esc_attr_e( 'Search articles', 'yestheme' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<button type="submit" class="btn"><?php esc_html_e( 'Search', 'yestheme' ); ?></button>
		</form>
	</div>
	<?php
}
