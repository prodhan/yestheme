<?php
/**
 * JSON-LD structured data, de-duplicated against Rank Math.
 *
 * Division of labour:
 * - Theme always emits: FinancialService (front page) and FAQPage (parsed
 *   from the <details>/<summary> markup contract used by the FAQ pattern —
 *   the single source of truth, see CLAUDE.md section 4.5).
 * - Rank Math (when active) owns: WebSite/WebPage, Article, BreadcrumbList,
 *   meta titles/descriptions, OG/Twitter, sitemaps.
 * - When Rank Math is NOT active the theme fills in Article/BlogPosting and
 *   BreadcrumbList itself, and adds noindex to search results.
 * - Rank Math's own Organization node is removed on the front page via its
 *   json_ld filter so the richer FinancialService node is the only org entity.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is Rank Math active?
 *
 * @return bool
 */
function yestheme_rank_math_active() {
	return class_exists( 'RankMath' );
}

/**
 * Site logo URL for schema (custom logo, falling back to site icon).
 *
 * @return string
 */
function yestheme_schema_logo() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$src = wp_get_attachment_image_url( $logo_id, 'full' );
		if ( $src ) {
			return $src;
		}
	}
	return get_site_icon_url( 512 ) ?: '';
}

/**
 * FinancialService / LocalBusiness node (front page).
 *
 * @return array
 */
function yestheme_schema_financial_service() {
	$same_as = array_values(
		array_filter(
			array(
				yestheme_info( 'facebook' ),
				yestheme_info( 'twitter' ),
				yestheme_info( 'linkedin' ),
				yestheme_info( 'instagram' ),
				yestheme_info( 'tiktok' ),
			)
		)
	);

	$node = array(
		'@type'       => 'FinancialService',
		'@id'         => home_url( '/#organization' ),
		'name'        => 'YES Financial Services',
		'url'         => home_url( '/' ),
		'description' => yestheme_info( 'tagline' ) . ' ' . yestheme_info( 'regulated' ) . '.',
		'telephone'   => '+' . preg_replace( '/\D/', '', yestheme_info( 'phone_tel' ) ),
		'email'       => yestheme_info( 'email' ),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '12 Brunswick Place',
			'addressLocality' => 'Dublin 2',
			'postalCode'      => 'D02 PA09',
			'addressCountry'  => 'IE',
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ),
				'opens'     => '09:00',
				'closes'    => '17:30',
			),
		),
		'areaServed'  => 'IE',
		'sameAs'      => $same_as,
	);

	$logo = yestheme_schema_logo();
	if ( $logo ) {
		$node['logo']  = $logo;
		$node['image'] = $logo;
	}
	return $node;
}

/**
 * Parse FAQ items from the <details>/<summary> markup contract in content.
 *
 * @param string $content Raw post content (block markup).
 * @return array[] [ [ 'q' => ..., 'a' => ... ], ... ]
 */
function yestheme_parse_faqs( $content ) {
	if ( false === strpos( $content, '<details' ) ) {
		return array();
	}
	// Strip block delimiter comments before matching.
	$content = preg_replace( '/<!--\s*\/?wp:[^>]*-->/', '', $content );

	$faqs = array();
	if ( preg_match_all( '#<details[^>]*>\s*<summary>(.*?)</summary>(.*?)</details>#s', $content, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $match ) {
			$q = trim( wp_strip_all_tags( $match[1] ) );
			$a = trim( wp_kses( $match[2], array(
				'p'      => array(),
				'a'      => array( 'href' => true ),
				'ul'     => array(),
				'ol'     => array(),
				'li'     => array(),
				'strong' => array(),
				'em'     => array(),
				'br'     => array(),
			) ) );
			if ( $q && $a ) {
				$faqs[] = array(
					'q' => $q,
					'a' => $a,
				);
			}
		}
	}
	return $faqs;
}

/**
 * FAQPage node for the current singular content, when it contains FAQs.
 *
 * @return array|null
 */
function yestheme_schema_faqpage() {
	if ( ! is_singular() ) {
		return null;
	}
	$faqs = yestheme_parse_faqs( (string) get_post_field( 'post_content', get_queried_object_id() ) );
	if ( ! $faqs ) {
		return null;
	}
	$entities = array();
	foreach ( $faqs as $faq ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $faq['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['a'],
			),
		);
	}
	return array(
		'@type'      => 'FAQPage',
		'@id'        => get_permalink( get_queried_object_id() ) . '#faq',
		'mainEntity' => $entities,
	);
}

/**
 * BlogPosting node for single posts (only when Rank Math is inactive).
 *
 * @return array|null
 */
function yestheme_schema_article() {
	if ( ! is_singular( 'post' ) ) {
		return null;
	}
	$post = get_queried_object();
	$node = array(
		'@type'            => 'BlogPosting',
		'@id'              => get_permalink( $post ) . '#article',
		'headline'         => get_the_title( $post ),
		'url'              => get_permalink( $post ),
		'datePublished'    => get_the_date( 'c', $post ),
		'dateModified'     => get_the_modified_date( 'c', $post ),
		'author'           => array(
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', (int) $post->post_author ),
		),
		'publisher'        => array( '@id' => home_url( '/#organization' ) ),
		'mainEntityOfPage' => get_permalink( $post ),
	);
	if ( has_post_thumbnail( $post ) ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'yestheme-wide' );
		if ( $img ) {
			$node['image'] = array(
				'@type'  => 'ImageObject',
				'url'    => $img[0],
				'width'  => $img[1],
				'height' => $img[2],
			);
		}
	}
	return $node;
}

/**
 * BreadcrumbList node (only when Rank Math is inactive).
 *
 * @return array|null
 */
function yestheme_schema_breadcrumbs() {
	if ( is_front_page() ) {
		return null;
	}
	$crumbs   = array();
	$crumbs[] = array( __( 'Home', 'yestheme' ), home_url( '/' ) );

	$blog_id = (int) get_option( 'page_for_posts' );
	if ( ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) && $blog_id ) {
		$crumbs[] = array( get_the_title( $blog_id ), get_permalink( $blog_id ) );
	}

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( $cats ) {
			$crumbs[] = array( $cats[0]->name, get_category_link( $cats[0] ) );
		}
		$crumbs[] = array( get_the_title(), get_permalink() );
	} elseif ( is_page() && ! is_home() ) {
		$ancestors = array_reverse( get_post_ancestors( get_queried_object_id() ) );
		foreach ( $ancestors as $ancestor ) {
			$crumbs[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$crumbs[] = array( get_the_title(), get_permalink() );
	} elseif ( is_category() || is_tag() ) {
		$crumbs[] = array( single_term_title( '', false ), '' );
	} elseif ( is_search() ) {
		$crumbs[] = array( __( 'Search results', 'yestheme' ), '' );
	}

	if ( count( $crumbs ) < 2 ) {
		return null;
	}

	$items = array();
	foreach ( $crumbs as $i => $crumb ) {
		$item = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $crumb[0],
		);
		if ( $crumb[1] ) {
			$item['item'] = $crumb[1];
		}
		$items[] = $item;
	}
	return array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);
}

/**
 * Print the theme's JSON-LD graph.
 */
function yestheme_schema_output() {
	$graph = array();

	if ( is_front_page() ) {
		$graph[] = yestheme_schema_financial_service();
	}

	$faq = yestheme_schema_faqpage();
	if ( $faq ) {
		$graph[] = $faq;
	}

	if ( ! yestheme_rank_math_active() ) {
		$article = yestheme_schema_article();
		if ( $article ) {
			$graph[] = $article;
		}
	}

	// Breadcrumb schema: Rank Math only emits BreadcrumbList when its
	// breadcrumbs feature is enabled — fill the gap otherwise.
	$rm_breadcrumbs = yestheme_rank_math_active()
		&& is_callable( array( 'RankMath\\Helper', 'is_breadcrumbs_enabled' ) )
		&& RankMath\Helper::is_breadcrumbs_enabled();
	if ( ! $rm_breadcrumbs ) {
		$breadcrumbs = yestheme_schema_breadcrumbs();
		if ( $breadcrumbs ) {
			$graph[] = $breadcrumbs;
		}
	}

	if ( ! $graph ) {
		return;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON built from escaped/sanitised values.
}
add_action( 'wp_head', 'yestheme_schema_output', 90 );

/**
 * Rank Math de-duplication: on the front page, drop Rank Math's publisher
 * (Organization) node. The theme's FinancialService node uses the same
 * `#organization` @id, so Rank Math's WebSite/WebPage publisher references
 * resolve to the richer theme node instead of duplicating the entity.
 *
 * @param array $data Rank Math JSON-LD data (keyed: publisher, WebSite, ...).
 * @return array
 */
function yestheme_rank_math_dedupe( $data ) {
	if ( is_front_page() && isset( $data['publisher'] ) ) {
		unset( $data['publisher'] );
	}
	return $data;
}
add_filter( 'rank_math/json_ld', 'yestheme_rank_math_dedupe', 99 );

/**
 * Noindex search results when Rank Math is not handling robots.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function yestheme_robots( $robots ) {
	if ( ! yestheme_rank_math_active() && is_search() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'yestheme_robots' );
