<?php
/**
 * Template Name: Service Page
 * Designed layout for a single service, driven by the service registry (inc/services.php).
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

get_header();

$slug     = get_post_field( 'post_name', get_queried_object_id() );
$data     = eudora_services_data();
$svc      = isset( $data[ $slug ] ) ? $data[ $slug ] : null;
$order    = eudora_service_order();

if ( ! $svc ) {
	// Fall back to the standard page rendering if this page is not a known service.
	while ( have_posts() ) {
		the_post();
		echo '<div class="e-page-hero"><div class="e-container"><h1>' . esc_html( get_the_title() ) . '</h1></div></div>';
		echo '<section class="e-section"><div class="e-container"><div class="e-content entry-content">';
		the_content();
		echo '</div></div></section>';
	}
	get_footer();
	return;
}
?>

<!-- Service hero -->
<section class="e-svc-hero">
	<div class="e-container e-svc-hero__inner">
		<div class="e-svc-hero__copy">
			<div class="e-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'eudora-intl' ); ?></a>
				&nbsp;/&nbsp;<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'eudora-intl' ); ?></a>
			</div>
			<span class="e-eyebrow"><?php esc_html_e( 'Eudora Technology', 'eudora-intl' ); ?></span>
			<h1><?php echo esc_html( get_the_title() ); ?></h1>
			<p class="e-svc-hero__tag"><?php echo wp_kses_post( $svc['tagline'] ); ?></p>
			<p class="e-svc-hero__intro"><?php echo wp_kses_post( $svc['intro'] ); ?></p>
			<div class="e-hero__actions">
				<a class="e-btn e-btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get a free consultation', 'eudora-intl' ); ?></a>
				<a class="e-btn e-btn--ghost" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'All services', 'eudora-intl' ); ?></a>
			</div>
		</div>
		<div class="e-svc-hero__badge" aria-hidden="true">
			<div class="e-svc-hero__icon"><?php echo eudora_intl_icon( $svc['icon'] ); // phpcs:ignore ?></div>
		</div>
	</div>
	<?php if ( ! empty( $svc['stats'] ) ) : ?>
	<div class="e-trust">
		<div class="e-container e-svc-stats">
			<?php foreach ( $svc['stats'] as $st ) : ?>
				<div class="e-svc-stat"><span class="e-svc-stat__n"><?php echo wp_kses_post( $st[0] ); ?></span><span class="e-svc-stat__l"><?php echo wp_kses_post( $st[1] ); ?></span></div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php endif; ?>
</section>

<!-- Capabilities -->
<section class="e-section">
	<div class="e-container">
		<div class="e-section__head">
			<span class="e-eyebrow"><?php esc_html_e( 'What we deliver', 'eudora-intl' ); ?></span>
			<h2><?php esc_html_e( 'A complete, remotely-delivered service', 'eudora-intl' ); ?></h2>
			<p><?php esc_html_e( 'Everything below is planned, delivered and supported online — wherever your business is based.', 'eudora-intl' ); ?></p>
		</div>
		<div class="e-grid e-grid--3">
			<?php foreach ( $svc['caps'] as $cap ) : ?>
				<div class="e-card">
					<div class="e-card__icon"><?php echo eudora_intl_icon( $cap[0] ); // phpcs:ignore ?></div>
					<h3><?php echo wp_kses_post( $cap[1] ); ?></h3>
					<p><?php echo wp_kses_post( $cap[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- Benefits + process -->
<section class="e-section e-section--soft">
	<div class="e-container e-grid e-grid--2" style="gap:clamp(2rem,5vw,4rem);align-items:start">
		<div>
			<span class="e-eyebrow"><?php esc_html_e( 'Why Eudora', 'eudora-intl' ); ?></span>
			<h2><?php esc_html_e( 'What you gain', 'eudora-intl' ); ?></h2>
			<div class="e-grid" style="gap:1.1rem;margin-top:1.2rem">
				<?php foreach ( $svc['benefits'] as $b ) : ?>
					<div class="e-feat">
						<span class="e-feat__tick"><?php echo eudora_intl_icon( 'check' ); // phpcs:ignore ?></span>
						<div><p style="margin:0;color:var(--e-ink);font-weight:600"><?php echo wp_kses_post( $b ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<div>
			<span class="e-eyebrow"><?php esc_html_e( 'How we work', 'eudora-intl' ); ?></span>
			<h2><?php esc_html_e( 'A clear, simple process', 'eudora-intl' ); ?></h2>
			<ol class="e-steps">
				<li><strong><?php esc_html_e( 'Discover', 'eudora-intl' ); ?></strong><?php esc_html_e( 'We start with an online call to understand your goals and constraints.', 'eudora-intl' ); ?></li>
				<li><strong><?php esc_html_e( 'Plan', 'eudora-intl' ); ?></strong><?php esc_html_e( 'You receive a clear proposal with scope, timeline and transparent pricing.', 'eudora-intl' ); ?></li>
				<li><strong><?php esc_html_e( 'Deliver', 'eudora-intl' ); ?></strong><?php esc_html_e( 'We build and implement remotely, keeping you updated at every step.', 'eudora-intl' ); ?></li>
				<li><strong><?php esc_html_e( 'Support', 'eudora-intl' ); ?></strong><?php esc_html_e( 'Ongoing monitoring, maintenance and help whenever you need it.', 'eudora-intl' ); ?></li>
			</ol>
		</div>
	</div>
</section>

<!-- Pricing packages -->
<?php if ( ! empty( $svc['packages'] ) ) : ?>
<section class="e-section" id="packages">
	<div class="e-container">
		<div class="e-section__head">
			<span class="e-eyebrow"><?php esc_html_e( 'Packages', 'eudora-intl' ); ?></span>
			<h2><?php esc_html_e( 'Simple, transparent pricing', 'eudora-intl' ); ?></h2>
			<p><?php esc_html_e( 'Indicative starting prices in USD. Every engagement is scoped and quoted clearly before we begin — no surprises.', 'eudora-intl' ); ?></p>
		</div>
		<div class="e-pricing e-reveal">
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
		<p class="e-pricing__note"><?php esc_html_e( 'Need something in between or a custom scope? We tailor packages to fit.', 'eudora-intl' ); ?> <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Ask for a quote', 'eudora-intl' ); ?></a>.</p>
	</div>
</section>
<?php endif; ?>

<!-- Any editor content added to the page still renders here -->
<?php
while ( have_posts() ) {
	the_post();
	$extra = trim( wp_strip_all_tags( get_the_content() ) );
	if ( '' !== $extra ) {
		echo '<section class="e-section"><div class="e-container"><div class="e-content entry-content">';
		the_content();
		echo '</div></div></section>';
	}
}
?>

<!-- Related services -->
<section class="e-section">
	<div class="e-container">
		<div class="e-section__head">
			<span class="e-eyebrow"><?php esc_html_e( 'Explore more', 'eudora-intl' ); ?></span>
			<h2><?php esc_html_e( 'Other services', 'eudora-intl' ); ?></h2>
		</div>
		<div class="e-grid e-grid--3">
			<?php
			$count = 0;
			foreach ( $order as $other ) {
				if ( $other === $slug || $count >= 3 ) {
					continue;
				}
				$o = $data[ $other ];
				$page = get_page_by_path( $other );
				$link = $page ? get_permalink( $page ) : home_url( '/services/' );
				printf(
					'<a class="e-card" href="%s"><div class="e-card__icon">%s</div><h3>%s</h3><p>%s</p></a>',
					esc_url( $link ),
					eudora_intl_icon( $o['icon'] ), // phpcs:ignore
					esc_html( $o['label'] ),
					wp_kses_post( $o['tagline'] )
				);
				$count++;
			}
			?>
		</div>
	</div>
</section>

<!-- CTA -->
<section class="e-section e-section--soft">
	<div class="e-container">
		<div class="e-cta">
			<h2><?php esc_html_e( 'Ready to get started?', 'eudora-intl' ); ?></h2>
			<p><?php esc_html_e( 'Tell us what you need and we will get back to you with clear next steps — usually within one business day.', 'eudora-intl' ); ?></p>
			<div class="e-cta__actions">
				<a class="e-btn e-btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Start a conversation', 'eudora-intl' ); ?></a>
				<a class="e-btn e-btn--ghost" href="https://www.eudora.lk" rel="noopener"><?php esc_html_e( 'Visit eudora.lk (Sri Lanka)', 'eudora-intl' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
