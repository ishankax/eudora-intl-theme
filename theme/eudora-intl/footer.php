<?php
/**
 * Footer.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

$eudora_year  = gmdate( 'Y' );
$eudora_name  = get_bloginfo( 'name' );
$eudora_blog  = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' );
?>
</main>

<footer class="e-footer">
	<div class="e-container">
		<div class="e-footer__grid">
			<div class="e-footer__brand">
				<?php
				if ( has_custom_logo() ) {
					echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'alt' => $eudora_name ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				} else {
					printf( '<div style="font-family:var(--e-font-display);font-weight:800;font-size:1.3rem;color:#fff">Eudora <span style="color:var(--e-amber-500)">Technology</span></div>' );
				}
				?>
				<p><?php esc_html_e( 'A global technology partner for cloud, cybersecurity, web and IT services — helping businesses everywhere build their inspiration.', 'eudora-intl' ); ?></p>
				<div class="e-footer__social">
					<a href="https://www.facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 9h3V6h-3c-1.7 0-3 1.3-3 3v2H9v3h2v6h3v-6h2.5l.5-3H14V9z"/></svg></a>
					<a href="https://www.linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.9 8.5v9H4V8.5h2.9zM5.5 4a1.7 1.7 0 1 1 0 3.4 1.7 1.7 0 0 1 0-3.4zM20 17.5h-2.9v-4.3c0-1.1-.4-1.9-1.4-1.9-.8 0-1.2.5-1.4 1-.1.2-.1.5-.1.8v4.4H9.3s.1-8.2 0-9h2.9v1.3c.4-.6 1.1-1.5 2.7-1.5 2 0 3.4 1.3 3.4 4v5.2z"/></svg></a>
					<a href="https://www.youtube.com/" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12s0-3-.4-4.3a2.6 2.6 0 0 0-1.8-1.8C18.5 5.5 12 5.5 12 5.5s-6.5 0-7.8.4a2.6 2.6 0 0 0-1.8 1.8C2 9 2 12 2 12s0 3 .4 4.3c.2.9.9 1.6 1.8 1.8 1.3.4 7.8.4 7.8.4s6.5 0 7.8-.4a2.6 2.6 0 0 0 1.8-1.8C22 15 22 12 22 12zm-12 3V9l5 3z"/></svg></a>
				</div>
			</div>

			<div>
				<h4><?php esc_html_e( 'Services', 'eudora-intl' ); ?></h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/digital-marketing/' ) ); ?>"><?php esc_html_e( 'Digital Marketing', 'eudora-intl' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/ecommerce-services/' ) ); ?>"><?php esc_html_e( 'eCommerce Solutions', 'eudora-intl' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/branding-design-services/' ) ); ?>"><?php esc_html_e( 'Branding &amp; Design', 'eudora-intl' ); ?></a></li>
				</ul>
			</div>

			<div>
				<h4><?php esc_html_e( 'Company', 'eudora-intl' ); ?></h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'eudora-intl' ); ?></a></li>
					<li><a href="<?php echo esc_url( $eudora_blog ); ?>"><?php esc_html_e( 'Insights', 'eudora-intl' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>"><?php esc_html_e( 'FAQs', 'eudora-intl' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'eudora-intl' ); ?></a></li>
				</ul>
			</div>

			<div>
				<h4><?php esc_html_e( 'Get in touch', 'eudora-intl' ); ?></h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'eudora-intl' ); ?></a></li>
					<li><a href="https://www.eudora.lk" rel="noopener"><?php esc_html_e( 'Sri Lanka site (eudora.lk)', 'eudora-intl' ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="e-footer__bottom">
			<span>&copy; <?php echo esc_html( $eudora_year . ' ' . $eudora_name ); ?>. <?php esc_html_e( 'All rights reserved.', 'eudora-intl' ); ?></span>
			<span>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1, 'menu_class' => 'e-footer__inline' ) );
				} else {
					printf( '<a href="%s">%s</a>', esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' ) ), esc_html__( 'Privacy Policy', 'eudora-intl' ) );
				}
				?>
			</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
