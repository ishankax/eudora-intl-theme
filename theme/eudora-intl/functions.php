<?php
/**
 * Eudora Intl theme setup.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

define( 'EUDORA_INTL_VERSION', '1.6.0' );

require_once get_template_directory() . '/inc/services.php';
require_once get_template_directory() . '/inc/affiliates.php';
require_once get_template_directory() . '/inc/seo.php';

if ( ! function_exists( 'eudora_intl_setup' ) ) {
	/**
	 * Theme supports, menus, image sizes.
	 */
	function eudora_intl_setup() {
		load_theme_textdomain( 'eudora-intl', get_template_directory() . '/languages' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		) );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );

		register_nav_menus( array(
			'primary' => __( 'Primary Menu', 'eudora-intl' ),
			'footer'  => __( 'Footer Menu', 'eudora-intl' ),
		) );

		add_image_size( 'eudora-card', 720, 405, true );
	}
}
add_action( 'after_setup_theme', 'eudora_intl_setup' );

/**
 * Front-end assets.
 */
function eudora_intl_assets() {
	// Google Fonts: Inter (body) + Sora (display).
	wp_enqueue_style( 'eudora-intl-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'eudora-intl', get_stylesheet_uri(), array(), EUDORA_INTL_VERSION );
	wp_enqueue_script( 'eudora-intl', get_template_directory_uri() . '/assets/theme.js', array(), EUDORA_INTL_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'eudora_intl_assets' );

/**
 * Content width.
 */
function eudora_intl_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'eudora_intl_content_width', 0 );

/**
 * Widget areas (footer).
 */
function eudora_intl_widgets() {
	register_sidebar( array(
		'name'          => __( 'Footer', 'eudora-intl' ),
		'id'            => 'footer-1',
		'before_widget' => '<div class="e-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4>',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'eudora_intl_widgets' );

/**
 * Render the site brand (logo image if set, otherwise a text mark).
 */
function eudora_intl_brand() {
	if ( has_custom_logo() ) {
		$logo_id  = get_theme_mod( 'custom_logo' );
		$logo     = wp_get_attachment_image( $logo_id, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
		printf( '<a class="e-brand" href="%s" rel="home">%s</a>', esc_url( home_url( '/' ) ), $logo ); // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	printf(
		'<a class="e-brand" href="%s" rel="home"><span class="e-brand__text">Eudora<span> Technology</span></span></a>',
		esc_url( home_url( '/' ) )
	);
}

/**
 * A small inline SVG icon set used by the theme (no icon-font dependency).
 *
 * @param string $name Icon key.
 * @return string SVG markup.
 */
function eudora_intl_icon( $name ) {
	$icons = array(
		'cloud'     => '<path d="M17.5 19a4.5 4.5 0 0 0 .5-8.97A6 6 0 0 0 6.3 9.4 4.5 4.5 0 0 0 7 19z"/>',
		'shield'    => '<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z"/><path d="M9.5 12l1.8 1.8L15 9.8"/>',
		'server'    => '<rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/><path d="M7 7.5h.01M7 16.5h.01"/>',
		'code'      => '<path d="M8 8l-4 4 4 4"/><path d="M16 8l4 4-4 4"/><path d="M13 5l-2 14"/>',
		'megaphone' => '<path d="M4 10v4a1 1 0 0 0 1 1h2l4 4V5L7 9H5a1 1 0 0 0-1 1z"/><path d="M15 8a4 4 0 0 1 0 8"/>',
		'cart'      => '<circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/><path d="M3 4h2l2.2 11h9.6L20 7H6"/>',
		'palette'   => '<path d="M12 3a9 9 0 1 0 0 18c1.6 0 2-1 2-2 0-1.5 1-2 2-2h1a3 3 0 0 0 3-3 8 8 0 0 0-8-9z"/><circle cx="7.5" cy="12" r="1"/><circle cx="10" cy="8" r="1"/><circle cx="15" cy="8" r="1"/>',
		'globe'     => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.7 3.8 9S14.5 18.5 12 21c-2.5-2.5-3.8-5.7-3.8-9S9.5 5.5 12 3z"/>',
		'headset'   => '<path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M20 19a4 4 0 0 1-4 3h-2"/>',
		'check'     => '<path d="M5 12l5 5 9-11"/>',
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
	);
	$path = isset( $icons[ $name ] ) ? $icons[ $name ] : '';
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

/**
 * Trim an excerpt to a friendly length.
 */
function eudora_intl_excerpt( $length = 24 ) {
	return wp_trim_words( get_the_excerpt(), $length, '…' );
}

/**
 * Robust post thumbnail for cards: outputs an <img> from the featured image if one is set
 * (checked directly, not only via has_post_thumbnail), otherwise a branded gradient placeholder.
 *
 * @param string $size Image size.
 */
function eudora_intl_card_thumb( $size = 'eudora-card' ) {
	$id  = get_post_thumbnail_id();
	$url = $id ? wp_get_attachment_image_url( $id, $size ) : '';
	if ( ! $url && $id ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
	}
	if ( $url ) {
		printf(
			'<img src="%s" alt="%s" loading="lazy" width="720" height="405" />',
			esc_url( $url ),
			esc_attr( get_the_title() )
		);
		return;
	}
	// Branded fallback so a card is never empty.
	echo '<span class="e-post__ph" aria-hidden="true"></span>';
}
add_filter( 'excerpt_more', function () { return '…'; } );

/**
 * Anchor id for a heading. Mirrors richblocks.anchor_id() in the Python tooling and
 * the slugify() helper in assets/theme.js, so a table of contents built by any of the
 * three always points at the same id.
 *
 * @param string $text Heading text (HTML is stripped).
 * @return string Anchor id, or '' when the text has no usable characters.
 */
function eudora_intl_anchor_id( $text ) {
	$slug = html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' );
	$slug = strtolower( $slug );
	$slug = preg_replace( '/[^a-z0-9]+/', '-', $slug );
	$slug = trim( (string) $slug, '-' );
	if ( '' === $slug ) {
		return '';
	}
	return substr( 's-' . $slug, 0, 70 );
}

/**
 * Add stable ids to H2/H3 headings in post content so table-of-contents links and
 * deep links work without JavaScript. Headings that already carry an id are left alone.
 *
 * @param string $content Post content.
 * @return string
 */
function eudora_intl_heading_ids( $content ) {
	if ( ! is_singular() || ! is_main_query() || ! in_the_loop() ) {
		return $content;
	}
	$seen = array();
	return preg_replace_callback(
		'#<h([23])((?![^>]*\sid=)[^>]*)>(.*?)</h\1>#is',
		function ( $m ) use ( &$seen ) {
			$id = eudora_intl_anchor_id( $m[3] );
			if ( '' === $id ) {
				return $m[0];
			}
			if ( isset( $seen[ $id ] ) ) {
				$seen[ $id ]++;
				$id .= '-' . $seen[ $id ];
			} else {
				$seen[ $id ] = 1;
			}
			return '<h' . $m[1] . ' id="' . esc_attr( $id ) . '"' . $m[2] . '>' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);
}
add_filter( 'the_content', 'eudora_intl_heading_ids', 12 );

/**
 * Fallback primary menu when none is assigned: link to key pages.
 */
function eudora_intl_default_menu() {
	$items = array(
		home_url( '/' )                  => __( 'Home', 'eudora-intl' ),
		home_url( '/about-us/' )         => __( 'About', 'eudora-intl' ),
		home_url( '/digital-marketing/' ) => __( 'Services', 'eudora-intl' ),
		get_permalink( get_option( 'page_for_posts' ) ) => __( 'Insights', 'eudora-intl' ),
		home_url( '/contact/' )          => __( 'Contact', 'eudora-intl' ),
	);
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		if ( $url ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
		}
	}
	echo '</ul>';
}
