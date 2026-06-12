<?php
/**
 * Customizer: all theme settings live in the "YES Theme Settings" panel.
 *
 * Sections: Business Info, Header, Footer, Blog. Every default mirrors the
 * built-in behaviour, so an untouched Customizer changes nothing.
 *
 * @package yestheme
 */

defined( 'ABSPATH' ) || exit;

/**
 * All setting defaults (single source of truth).
 *
 * @return array
 */
function yestheme_setting_defaults() {
	return array(
		// Business info.
		'phone_display'           => '+353 1 679 0990',
		'phone_tel'               => '+35316790990',
		'email'                   => 'info@yes.ie',
		'address'                 => '12 Brunswick Place, Dublin 2, D02 PA09, Ireland',
		'hours'                   => __( 'Monday to Friday, 9:00 to 17:30. Closed on weekends and national holidays.', 'yestheme' ),
		'regulated'               => __( 'Regulated by the Central Bank of Ireland', 'yestheme' ),
		'facebook'                => 'https://www.facebook.com/YESFinancialServices',
		'twitter'                 => 'https://twitter.com/yesdotie',
		'linkedin'                => 'https://www.linkedin.com/company/yes-financial-services',
		'instagram'               => '',
		'tiktok'                  => '',
		'callback_form_id'        => 'b2c8cca',
		// Header.
		'cta_label'               => __( 'Request Call Back', 'yestheme' ),
		'header_cta_show'         => true,
		'header_sticky'           => true,
		// Footer.
		'tagline'                 => __( 'Independent financial advisors in Dublin. Pensions, investments, savings, life insurance and mortgage advice.', 'yestheme' ),
		'footer_copyright'        => '', // Empty = automatic "© year Site Name".
		'footer_heading_contact'  => __( 'Contact Info', 'yestheme' ),
		'footer_heading_services' => __( 'Services', 'yestheme' ),
		'footer_heading_hours'    => __( 'Opening Hours', 'yestheme' ),
		'footer_show_socials'     => true,
		'footer_show_regulated'   => true,
		// Blog.
		'blog_show_date'          => true,
		'blog_show_readtime'      => true,
		'blog_show_updated'       => true,
		'blog_show_author'        => true,
		'blog_show_category_chip' => true,
		'blog_excerpt_words'      => 22,
		'blog_related_count'      => 3,
		'blog_show_progress'      => true,
		'blog_show_toc'           => true,
		'blog_show_cta'           => true,
		'blog_cta_title'          => __( 'Talk to an Advisor, Not a Search Engine', 'yestheme' ),
		'blog_cta_text'           => __( 'Get clear, regulated advice on pensions, savings, insurance and mortgages. Your first consultation is free.', 'yestheme' ),
		'blog_cta_button'         => __( 'Request a Callback', 'yestheme' ),
	);
}

/**
 * Get a theme setting (theme mod with default).
 *
 * @param string $key Key from yestheme_setting_defaults().
 * @return mixed
 */
function yestheme_setting( $key ) {
	$defaults = yestheme_setting_defaults();
	return get_theme_mod( 'yestheme_' . $key, $defaults[ $key ] ?? '' );
}

/**
 * Back-compat string getter used across templates.
 *
 * @param string $key Setting key.
 * @return string
 */
function yestheme_info( $key ) {
	$value = yestheme_setting( $key );
	return is_string( $value ) ? $value : '';
}

/**
 * Checkbox sanitizer.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function yestheme_sanitize_checkbox( $value ) {
	return rest_sanitize_boolean( $value );
}

/**
 * Register panel, sections and settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function yestheme_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'yestheme_panel',
		array(
			'title'    => __( 'YES Theme Settings', 'yestheme' ),
			'priority' => 25,
		)
	);

	$sections = array(
		'yestheme_business' => __( 'Business Info', 'yestheme' ),
		'yestheme_header'   => __( 'Header', 'yestheme' ),
		'yestheme_footer'   => __( 'Footer', 'yestheme' ),
		'yestheme_blog'     => __( 'Blog', 'yestheme' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'yestheme_panel',
			)
		);
	}

	/*
	 * Field map: key => [ label, section, control type, sanitizer ].
	 * Types: text, url, email, checkbox, number, textarea.
	 */
	$fields = array(
		// Business info.
		'phone_display'           => array( __( 'Phone (display)', 'yestheme' ), 'yestheme_business', 'text', 'sanitize_text_field' ),
		'phone_tel'               => array( __( 'Phone (tel: link)', 'yestheme' ), 'yestheme_business', 'text', 'sanitize_text_field' ),
		'email'                   => array( __( 'Email', 'yestheme' ), 'yestheme_business', 'email', 'sanitize_email' ),
		'address'                 => array( __( 'Address', 'yestheme' ), 'yestheme_business', 'text', 'sanitize_text_field' ),
		'hours'                   => array( __( 'Opening hours text', 'yestheme' ), 'yestheme_business', 'text', 'sanitize_text_field' ),
		'regulated'               => array( __( 'Regulatory line', 'yestheme' ), 'yestheme_business', 'text', 'sanitize_text_field' ),
		'facebook'                => array( __( 'Facebook URL', 'yestheme' ), 'yestheme_business', 'url', 'esc_url_raw' ),
		'twitter'                 => array( __( 'X (Twitter) URL', 'yestheme' ), 'yestheme_business', 'url', 'esc_url_raw' ),
		'linkedin'                => array( __( 'LinkedIn URL', 'yestheme' ), 'yestheme_business', 'url', 'esc_url_raw' ),
		'instagram'               => array( __( 'Instagram URL', 'yestheme' ), 'yestheme_business', 'url', 'esc_url_raw' ),
		'tiktok'                  => array( __( 'TikTok URL', 'yestheme' ), 'yestheme_business', 'url', 'esc_url_raw' ),
		'callback_form_id'        => array( __( 'Callback form ID (Contact Form 7 hash or numeric ID)', 'yestheme' ), 'yestheme_business', 'text', 'sanitize_text_field' ),
		// Header.
		'header_cta_show'         => array( __( 'Show callback button', 'yestheme' ), 'yestheme_header', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'cta_label'               => array( __( 'Callback button label', 'yestheme' ), 'yestheme_header', 'text', 'sanitize_text_field' ),
		'header_sticky'           => array( __( 'Sticky header', 'yestheme' ), 'yestheme_header', 'checkbox', 'yestheme_sanitize_checkbox' ),
		// Footer.
		'tagline'                 => array( __( 'Footer tagline', 'yestheme' ), 'yestheme_footer', 'textarea', 'sanitize_text_field' ),
		'footer_copyright'        => array( __( 'Copyright text (empty = automatic, {year} = current year)', 'yestheme' ), 'yestheme_footer', 'text', 'sanitize_text_field' ),
		'footer_heading_contact'  => array( __( 'Contact column heading', 'yestheme' ), 'yestheme_footer', 'text', 'sanitize_text_field' ),
		'footer_heading_services' => array( __( 'Services column heading', 'yestheme' ), 'yestheme_footer', 'text', 'sanitize_text_field' ),
		'footer_heading_hours'    => array( __( 'Hours column heading', 'yestheme' ), 'yestheme_footer', 'text', 'sanitize_text_field' ),
		'footer_show_socials'     => array( __( 'Show social icons', 'yestheme' ), 'yestheme_footer', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'footer_show_regulated'   => array( __( 'Show regulatory line', 'yestheme' ), 'yestheme_footer', 'checkbox', 'yestheme_sanitize_checkbox' ),
		// Blog.
		'blog_show_date'          => array( __( 'Show date', 'yestheme' ), 'yestheme_blog', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'blog_show_readtime'      => array( __( 'Show read time', 'yestheme' ), 'yestheme_blog', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'blog_show_updated'       => array( __( 'Show updated date', 'yestheme' ), 'yestheme_blog', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'blog_show_author'        => array( __( 'Show author byline on posts', 'yestheme' ), 'yestheme_blog', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'blog_show_category_chip' => array( __( 'Show category chip on cards', 'yestheme' ), 'yestheme_blog', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'blog_excerpt_words'      => array( __( 'Excerpt length (words)', 'yestheme' ), 'yestheme_blog', 'number', 'absint' ),
		'blog_related_count'      => array( __( 'Related posts (0 disables)', 'yestheme' ), 'yestheme_blog', 'number', 'absint' ),
		'blog_show_progress'      => array( __( 'Reading progress bar', 'yestheme' ), 'yestheme_blog', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'blog_show_toc'           => array( __( 'Table of contents', 'yestheme' ), 'yestheme_blog', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'blog_show_cta'           => array( __( 'Callback CTA boxes in posts', 'yestheme' ), 'yestheme_blog', 'checkbox', 'yestheme_sanitize_checkbox' ),
		'blog_cta_title'          => array( __( 'CTA box title', 'yestheme' ), 'yestheme_blog', 'text', 'sanitize_text_field' ),
		'blog_cta_text'           => array( __( 'CTA box text', 'yestheme' ), 'yestheme_blog', 'textarea', 'sanitize_text_field' ),
		'blog_cta_button'         => array( __( 'CTA box button label', 'yestheme' ), 'yestheme_blog', 'text', 'sanitize_text_field' ),
	);

	$defaults = yestheme_setting_defaults();
	foreach ( $fields as $key => $field ) {
		$wp_customize->add_setting(
			'yestheme_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field[3],
			)
		);
		$control = array(
			'label'   => $field[0],
			'section' => $field[1],
			'type'    => $field[2],
		);
		if ( 'number' === $field[2] ) {
			$control['input_attrs'] = array(
				'min' => 0,
				'max' => 'blog_excerpt_words' === $key ? 60 : 6,
			);
		}
		$wp_customize->add_control( 'yestheme_' . $key, $control );
	}
}
add_action( 'customize_register', 'yestheme_customize_register' );
