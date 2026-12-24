<?php
/**
 * Search form.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;
?>
<form role="search" method="get" class="e-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="e-s"><?php esc_html_e( 'Search for:', 'eudora-intl' ); ?></label>
	<input type="search" id="e-s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'eudora-intl' ); ?>" style="padding:.8rem 1rem;border:1px solid var(--e-line);border-radius:12px;font:inherit;min-width:0" />
	<button class="e-btn e-btn--blue" type="submit"><?php esc_html_e( 'Search', 'eudora-intl' ); ?></button>
</form>
