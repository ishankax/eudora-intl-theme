<?php
/**
 * Template Name: Services Overview
 * Designed grid of all services.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

get_header();

$data  = eudora_services_data();
$order = eudora_service_order();
?>

<div class="e-page-hero">
	<div class="e-container">
		<span class="e-eyebrow"><?php esc_html_e( 'Eudora Technology', 'eudora-intl' ); ?></span>
		<h1><?php esc_html_e( 'Our Services', 'eudora-intl' ); ?></h1>
		<p><?php esc_html_e( 'End-to-end digital services for businesses worldwide — every one planned, delivered and supported entirely online, with no on-site visit required.', 'eudora-intl' ); ?></p>
	</div>
</div>

<section class="e-section">
	<div class="e-container">
		<div class="e-grid e-grid--3">
			<?php
			foreach ( $order as $slug ) {
				$svc  = $data[ $slug ];
				$page = get_page_by_path( $slug );
				$link = $page ? get_permalink( $page ) : home_url( '/services/' );
				printf(
					'<a class="e-card e-svc-card" href="%s"><div class="e-card__icon">%s</div><h3>%s</h3><p>%s</p><span class="e-svc-card__more">%s &rarr;</span></a>',
					esc_url( $link ),
					eudora_intl_icon( $svc['icon'] ), // phpcs:ignore
					esc_html( $svc['label'] ),
					wp_kses_post( $svc['tagline'] ),
					esc_html__( 'Learn more', 'eudora-intl' )
				);
			}
			?>
		</div>
	</div>
</section>

<section class="e-section e-section--soft">
	<div class="e-container">
		<div class="e-cta">
			<h2><?php esc_html_e( 'Not sure where to start?', 'eudora-intl' ); ?></h2>
			<p><?php esc_html_e( 'Tell us about your goals and we will recommend the right mix of services for your business.', 'eudora-intl' ); ?></p>
			<div class="e-cta__actions">
				<a class="e-btn e-btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Talk to us', 'eudora-intl' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
