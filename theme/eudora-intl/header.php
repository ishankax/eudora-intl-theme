<?php
/**
 * Header.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="e-skip" href="#main"><?php esc_html_e( 'Skip to content', 'eudora-intl' ); ?></a>

<header class="e-header">
	<div class="e-container e-header__bar">
		<?php eudora_intl_brand(); ?>

		<nav class="e-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Primary', 'eudora-intl' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => '',
					'depth'          => 2,
				) );
			} else {
				eudora_intl_default_menu();
			}
			?>
			<div class="e-header__cta">
				<a class="e-lk-link" href="https://www.eudora.lk" rel="noopener" title="<?php esc_attr_e( 'Visit our Sri Lanka site', 'eudora-intl' ); ?>">
					<?php echo eudora_intl_icon( 'globe' ); // phpcs:ignore ?>
					<span><?php esc_html_e( 'eudora.lk', 'eudora-intl' ); ?></span>
				</a>
				<a class="e-btn e-btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
					<?php esc_html_e( 'Get in touch', 'eudora-intl' ); ?>
				</a>
			</div>
		</nav>

		<button class="e-navtoggle" type="button" aria-label="<?php esc_attr_e( 'Toggle menu', 'eudora-intl' ); ?>" aria-controls="site-nav" aria-expanded="false">
			<span></span><span></span><span></span>
		</button>
	</div>
</header>

<main id="main">
