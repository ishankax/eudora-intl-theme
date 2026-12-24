<?php
/**
 * 404.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="e-section" style="text-align:center">
	<div class="e-container e-content">
		<span class="e-eyebrow"><?php esc_html_e( 'Error 404', 'eudora-intl' ); ?></span>
		<h1><?php esc_html_e( 'This page took a detour', 'eudora-intl' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for cannot be found. It may have moved, or the link may be out of date.', 'eudora-intl' ); ?></p>
		<div class="e-cta__actions" style="justify-content:center">
			<a class="e-btn e-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'eudora-intl' ); ?></a>
			<a class="e-btn e-btn--outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact us', 'eudora-intl' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
