<?php
/**
 * Template Name: Pricing / Packages
 * Shows all service packages grouped by service.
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
		<h1><?php esc_html_e( 'Packages & Pricing', 'eudora-intl' ); ?></h1>
		<p><?php esc_html_e( 'Clear, transparent starting prices in USD across every service. Each engagement is scoped and quoted before we begin — and we happily tailor a package to fit your needs.', 'eudora-intl' ); ?></p>
	</div>
</div>

<?php
$alt = false;
foreach ( $order as $slug ) :
	$svc = $data[ $slug ];
	if ( empty( $svc['packages'] ) ) {
		continue;
	}
	$page = get_page_by_path( $slug );
	$link = $page ? get_permalink( $page ) : home_url( '/services/' );
	$alt  = ! $alt;
	?>
	<section class="e-section <?php echo $alt ? 'e-section--soft' : ''; ?>">
		<div class="e-container">
			<div class="e-section__head">
				<span class="e-eyebrow"><?php echo eudora_intl_icon( $svc['icon'] ); // phpcs:ignore ?> <?php esc_html_e( 'Service', 'eudora-intl' ); ?></span>
				<h2><a href="<?php echo esc_url( $link ); ?>" style="color:inherit"><?php echo esc_html( $svc['label'] ); ?></a></h2>
				<p><?php echo wp_kses_post( $svc['tagline'] ); ?></p>
			</div>
			<div class="e-pricing">
				<?php foreach ( $svc['packages'] as $pkg ) :
					$is_num = is_numeric( str_replace( ',', '', $pkg['price'] ) );
					?>
					<div class="e-price <?php echo $pkg['featured'] ? 'e-price--featured' : ''; ?>">
						<?php if ( $pkg['featured'] ) : ?><span class="e-price__badge"><?php esc_html_e( 'Most popular', 'eudora-intl' ); ?></span><?php endif; ?>
						<h3 class="e-price__name"><?php echo esc_html( $pkg['name'] ); ?></h3>
						<div class="e-price__amount">
							<?php if ( $is_num ) : ?><span class="e-price__cur">$</span><?php endif; ?><span class="e-price__num"><?php echo wp_kses_post( $pkg['price'] ); ?></span><span class="e-price__per"><?php echo esc_html( $pkg['period'] ); ?></span>
						</div>
						<p class="e-price__blurb"><?php echo wp_kses_post( $pkg['blurb'] ); ?></p>
						<ul class="e-price__list">
							<?php foreach ( $pkg['features'] as $f ) : ?>
								<li><?php echo eudora_intl_icon( 'check' ); // phpcs:ignore ?><span><?php echo wp_kses_post( $f ); ?></span></li>
							<?php endforeach; ?>
						</ul>
						<a class="e-btn <?php echo $pkg['featured'] ? 'e-btn--primary' : 'e-btn--outline'; ?> e-price__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get started', 'eudora-intl' ); ?></a>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endforeach; ?>

<section class="e-section <?php echo $alt ? '' : 'e-section--soft'; ?>">
	<div class="e-container">
		<div class="e-cta">
			<h2><?php esc_html_e( 'Not sure which package fits?', 'eudora-intl' ); ?></h2>
			<p><?php esc_html_e( 'Tell us your goals and budget and we will recommend the right plan — or build a custom one just for you.', 'eudora-intl' ); ?></p>
			<div class="e-cta__actions">
				<a class="e-btn e-btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get a custom quote', 'eudora-intl' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
