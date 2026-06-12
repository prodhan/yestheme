<?php
/**
 * Title: Testimonials (Google Reviews)
 * Slug: yestheme/testimonials
 * Categories: yestheme
 * Description: Server-rendered, cached Google reviews via the [yes_reviews] shortcode.
 * Viewport Width: 1400
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","className":"section section-surface reviews-section"} -->
<section class="wp-block-group section section-surface reviews-section"><!-- wp:group {"className":"container"} -->
<div class="wp-block-group container"><!-- wp:group {"className":"section-head"} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Client Stories</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Real People. Real Results.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Here's what our clients say about working with YES Financial Services.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:shortcode -->
[yes_reviews]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
