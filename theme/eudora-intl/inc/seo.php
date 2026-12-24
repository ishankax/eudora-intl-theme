<?php
/**
 * Basic SEO and social meta: description, Open Graph, Twitter card.
 * Skipped when a dedicated SEO plugin is active, so tags are never duplicated.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a known SEO plugin already prints these tags.
 *
 * @return bool
 */
function eudora_intl_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) || defined( 'EUDORA_CORE_VER' );
}

/**
 * Meta description for the current view.
 *
 * @return string
 */
function eudora_intl_meta_description() {
	$text = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post ) {
			$text = has_excerpt( $post ) ? get_the_excerpt( $post ) : $post->post_content;
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$text = term_description();
	} elseif ( is_author() ) {
		$text = get_the_author_meta( 'description', get_queried_object_id() );
	}
	$text = wp_strip_all_tags( strip_shortcodes( (string) $text ) );
	$text = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) );
	if ( '' === $text ) {
		$text = get_bloginfo( 'description' );
	}
	return wp_html_excerpt( $text, 155, '…' );
}

/**
 * Print description, Open Graph and Twitter tags.
 */
function eudora_intl_seo_head() {
	if ( eudora_intl_seo_plugin_active() || is_404() || is_search() ) {
		return;
	}
	$desc  = eudora_intl_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
	$type  = is_singular( 'post' ) ? 'article' : 'website';
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'large' );
	}
	if ( ! $image && has_custom_logo() ) {
		$image = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
	}
	if ( '' !== $desc ) {
		printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $desc ) );
	}
	printf( "<meta property=\"og:locale\" content=\"%s\">\n", esc_attr( get_locale() ) );
	printf( "<meta property=\"og:type\" content=\"%s\">\n", esc_attr( $type ) );
	printf( "<meta property=\"og:site_name\" content=\"%s\">\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( "<meta property=\"og:title\" content=\"%s\">\n", esc_attr( $title ) );
	if ( '' !== $desc ) {
		printf( "<meta property=\"og:description\" content=\"%s\">\n", esc_attr( $desc ) );
	}
	if ( $url ) {
		printf( "<meta property=\"og:url\" content=\"%s\">\n", esc_url( $url ) );
	}
	if ( $image ) {
		printf( "<meta property=\"og:image\" content=\"%s\">\n", esc_url( $image ) );
	}
	if ( 'article' === $type ) {
		printf( "<meta property=\"article:published_time\" content=\"%s\">\n", esc_attr( get_the_date( 'c' ) ) );
		printf( "<meta property=\"article:modified_time\" content=\"%s\">\n", esc_attr( get_the_modified_date( 'c' ) ) );
	}
	printf( "<meta name=\"twitter:card\" content=\"%s\">\n", $image ? 'summary_large_image' : 'summary' );
}
add_action( 'wp_head', 'eudora_intl_seo_head', 5 );
