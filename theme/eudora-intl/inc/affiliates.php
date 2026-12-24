<?php
/**
 * Affiliate box, inline affiliate links and the disclosure (eudora-digital Requirement 7).
 * Affiliate links live in one setting (Settings > Affiliate links), never in posts, so changing a
 * link there changes every post. Links use rel="sponsored nofollow" and open the vendor's site.
 *
 * In a post:
 *   [eudora_affiliate program="nordvpn" product="NordVPN" verdict="Fast and easy" price="See current
 *    prices on the vendor's site" button="Get NordVPN"]
 *   [eudora_aff_link program="nordvpn"]NordVPN[/eudora_aff_link]
 * A post that uses either shortcode gets the disclosure line at the top, above the first link.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'eudora_affiliate', 'eudora_intl_affiliate_box' );
add_shortcode( 'eudora_aff_link', 'eudora_intl_affiliate_link' );
add_filter( 'the_content', 'eudora_intl_affiliate_disclosure', 9 );
add_action( 'admin_menu', 'eudora_intl_affiliate_menu' );
add_action( 'admin_init', 'eudora_intl_affiliate_register' );

/**
 * Programs: slug => array( name, url ). Seeded with the programs the Owner is applying to.
 *
 * @return array<string, array{name: string, url: string}>
 */
function eudora_intl_affiliate_programs() {
	$saved = get_option( 'eudora_intl_affiliates', null );
	if ( is_array( $saved ) ) {
		return $saved;
	}
	$out = array();
	foreach ( array(
		'nordvpn'      => 'NordVPN',
		'surfshark'    => 'Surfshark',
		'bitdefender'  => 'Bitdefender',
		'malwarebytes' => 'Malwarebytes',
		'wondershare'  => 'Wondershare',
	) as $slug => $name ) {
		$out[ $slug ] = array(
			'name' => $name,
			'url'  => '',
		);
	}
	return $out;
}

/**
 * The affiliate URL for a program ('' until one is saved).
 *
 * @param string $slug Program slug.
 */
function eudora_intl_affiliate_url( $slug ) {
	$programs = eudora_intl_affiliate_programs();
	return (string) ( $programs[ sanitize_key( $slug ) ]['url'] ?? '' );
}

/**
 * Anchor for an affiliate URL.
 *
 * @param string $url   URL.
 * @param string $text  Link text (plain).
 * @param string $class CSS class.
 */
function eudora_intl_affiliate_anchor( $url, $text, $class = '' ) {
	return sprintf(
		'<a href="%1$s" rel="sponsored nofollow noopener" target="_blank"%2$s>%3$s</a>',
		esc_url( $url ),
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		esc_html( $text )
	);
}

/**
 * [eudora_affiliate] box: product, short verdict, price note, button to the vendor.
 *
 * @param array $atts Attributes.
 */
function eudora_intl_affiliate_box( $atts ) {
	$a   = shortcode_atts(
		array(
			'program' => '',
			'product' => '',
			'verdict' => '',
			'price'   => __( 'Prices change often: check the current price on the vendor\'s site.', 'eudora-intl' ),
			'button'  => '',
		),
		$atts,
		'eudora_affiliate'
	);
	$url = eudora_intl_affiliate_url( $a['program'] );
	$name = $a['product'] ? $a['product'] : ( eudora_intl_affiliate_programs()[ sanitize_key( $a['program'] ) ]['name'] ?? '' );
	$html  = '<aside class="e-aff" aria-label="' . esc_attr( $name ) . '">';
	$html .= '<p class="e-aff__name">' . esc_html( $name ) . '</p>';
	if ( $a['verdict'] ) {
		$html .= '<p class="e-aff__verdict">' . esc_html( $a['verdict'] ) . '</p>';
	}
	$html .= '<p class="e-aff__price">' . esc_html( $a['price'] ) . '</p>';
	if ( $url ) {
		/* translators: %s: product */
		$html .= eudora_intl_affiliate_anchor( $url, $a['button'] ? $a['button'] : sprintf( __( 'Visit %s', 'eudora-intl' ), $name ), 'e-btn e-btn--primary e-aff__btn' );
	}
	return $html . '</aside>';
}

/**
 * [eudora_aff_link program="x"]text[/eudora_aff_link]: inline link, plain text until the program has a URL.
 *
 * @param array  $atts    Attributes.
 * @param string $content Link text.
 */
function eudora_intl_affiliate_link( $atts, $content = '' ) {
	$a    = shortcode_atts( array( 'program' => '' ), $atts, 'eudora_aff_link' );
	$url  = eudora_intl_affiliate_url( $a['program'] );
	$text = wp_strip_all_tags( (string) $content );
	return $url ? eudora_intl_affiliate_anchor( $url, $text ) : esc_html( $text );
}

/**
 * Disclosure above the post content when the post has affiliate shortcodes (Requirement 7.2).
 *
 * @param string $content Post content.
 */
function eudora_intl_affiliate_disclosure( $content ) {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	if ( ! has_shortcode( $content, 'eudora_affiliate' ) && ! has_shortcode( $content, 'eudora_aff_link' ) ) {
		return $content;
	}
	$note = '<p class="e-aff-disclosure"><strong>' . esc_html__( 'Affiliate disclosure:', 'eudora-intl' ) . '</strong> ' .
		esc_html__( 'some links on this page are affiliate links. If you buy through them, Eudora may earn a commission at no extra cost to you. It does not change our opinion, and you buy directly from the vendor.', 'eudora-intl' ) . '</p>';
	return $note . $content;
}

/**
 * Settings > Affiliate links.
 */
function eudora_intl_affiliate_menu() {
	add_options_page( 'Affiliate links', 'Affiliate links', 'manage_options', 'eudora-intl-affiliates', 'eudora_intl_affiliate_page' );
}

/**
 * Register the setting.
 */
function eudora_intl_affiliate_register() {
	register_setting(
		'eudora_intl_affiliates',
		'eudora_intl_affiliates',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'eudora_intl_affiliate_sanitize',
		)
	);
}

/**
 * Parse "slug | Name | https://affiliate-link" lines.
 *
 * @param mixed $input Textarea text (or an array already in shape).
 */
function eudora_intl_affiliate_sanitize( $input ) {
	if ( is_array( $input ) ) {
		$lines = array();
		foreach ( $input as $slug => $p ) {
			$lines[] = $slug . '|' . ( $p['name'] ?? '' ) . '|' . ( $p['url'] ?? '' );
		}
	} else {
		$lines = preg_split( '/\r\n|\r|\n/', (string) $input );
	}
	$out = array();
	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		$slug  = sanitize_key( $parts[0] ?? '' );
		if ( ! $slug ) {
			continue;
		}
		$url          = esc_url_raw( $parts[2] ?? '', array( 'https' ) );
		$out[ $slug ] = array(
			'name' => sanitize_text_field( $parts[1] ?? $slug ),
			'url'  => $url,
		);
	}
	return $out;
}

/**
 * Settings page.
 */
function eudora_intl_affiliate_page() {
	$lines = array();
	foreach ( eudora_intl_affiliate_programs() as $slug => $p ) {
		$lines[] = $slug . ' | ' . $p['name'] . ' | ' . $p['url'];
	}
	echo '<div class="wrap"><h1>Affiliate links</h1><p>One program per line: <code>slug | Name | https://affiliate link</code>. Posts use the slug, so changing a link here changes it in every post. A program without a link shows its box without a button.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'eudora_intl_affiliates' );
	echo '<textarea name="eudora_intl_affiliates" rows="10" class="large-text code">' . esc_textarea( implode( "\n", $lines ) ) . '</textarea>';
	submit_button();
	echo '</form></div>';
}
