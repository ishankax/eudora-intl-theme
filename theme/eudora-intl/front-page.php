<?php
/**
 * Front page — Eudora Technology (international).
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

get_header();

/**
 * Service definitions. Slugs map to the real pages kept on the site;
 * links fall back to the contact page if a slug is missing.
 */
$eudora_services = array(
	array( 'icon' => 'cloud',     'title' => __( 'Cloud Solutions', 'eudora-intl' ),      'text' => __( 'Migration, architecture and managed cloud across AWS, Azure, Google Cloud and more.', 'eudora-intl' ), 'slug' => '' ),
	array( 'icon' => 'shield',    'title' => __( 'Cybersecurity', 'eudora-intl' ),        'text' => __( 'Protect your business with security assessments, hardening and monitoring.', 'eudora-intl' ), 'slug' => '' ),
	array( 'icon' => 'server',    'title' => __( 'Web Hosting & Domains', 'eudora-intl' ), 'text' => __( 'Reliable hosting, domain registration and email built for uptime and speed.', 'eudora-intl' ), 'slug' => '' ),
	array( 'icon' => 'megaphone', 'title' => __( 'Digital Marketing', 'eudora-intl' ),    'text' => __( 'Grow reach with targeted campaigns, SEO and content that converts.', 'eudora-intl' ), 'slug' => 'digital-marketing', 'amber' => true ),
	array( 'icon' => 'cart',      'title' => __( 'eCommerce Solutions', 'eudora-intl' ),   'text' => __( 'Launch and optimise online stores that deliver seamless customer experiences.', 'eudora-intl' ), 'slug' => 'ecommerce-services', 'amber' => true ),
	array( 'icon' => 'palette',   'title' => __( 'Branding & Design', 'eudora-intl' ),     'text' => __( 'Distinctive brand identities and interfaces that leave a lasting impression.', 'eudora-intl' ), 'slug' => 'branding-design-services', 'amber' => true ),
);
?>

<!-- HERO -->
<section class="e-hero">
	<div class="e-container e-hero__grid">
		<div class="e-hero__copy">
			<span class="e-eyebrow"><?php esc_html_e( 'Building your inspiration', 'eudora-intl' ); ?></span>
			<h1><?php esc_html_e( 'Technology that moves your business', 'eudora-intl' ); ?> <span class="grad"><?php esc_html_e( 'forward, worldwide.', 'eudora-intl' ); ?></span></h1>
			<p class="e-hero__lead"><?php esc_html_e( 'Eudora Technology partners with businesses around the globe on cloud, cybersecurity, web and IT services — turning ambitious ideas into secure, scalable solutions.', 'eudora-intl' ); ?></p>
			<div class="e-hero__actions">
				<a class="e-btn e-btn--primary" href="#services"><?php esc_html_e( 'Explore services', 'eudora-intl' ); ?> <?php echo eudora_intl_icon( 'arrow' ); // phpcs:ignore ?></a>
				<a class="e-btn e-btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Talk to us', 'eudora-intl' ); ?></a>
			</div>
			<div class="e-hero__stats">
				<div><div class="e-stat__n">10+</div><div class="e-stat__l"><?php esc_html_e( 'Services offered', 'eudora-intl' ); ?></div></div>
				<div><div class="e-stat__n">6</div><div class="e-stat__l"><?php esc_html_e( 'Major cloud platforms', 'eudora-intl' ); ?></div></div>
				<div><div class="e-stat__n">24/7</div><div class="e-stat__l"><?php esc_html_e( 'Support mindset', 'eudora-intl' ); ?></div></div>
			</div>
		</div>
		<div class="e-hero__art" aria-hidden="true">
			<div class="e-orbit">
				<div class="e-orbit__ring"><span class="e-orbit__dot"></span></div>
				<div class="e-orbit__ring"></div>
				<div class="e-orbit__ring"></div>
				<div class="e-orbit__core"></div>
			</div>
		</div>
	</div>
	<div class="e-trust">
		<div class="e-container e-trust__row">
			<span><?php esc_html_e( 'Cloud', 'eudora-intl' ); ?></span>
			<span><?php esc_html_e( 'Cybersecurity', 'eudora-intl' ); ?></span>
			<span><?php esc_html_e( 'Web & Hosting', 'eudora-intl' ); ?></span>
			<span><?php esc_html_e( 'Software Licensing', 'eudora-intl' ); ?></span>
			<span><?php esc_html_e( 'IoT & Smart Office', 'eudora-intl' ); ?></span>
		</div>
	</div>
</section>

<!-- SERVICES -->
<section class="e-section" id="services">
	<div class="e-container">
		<div class="e-section__head">
			<span class="e-eyebrow"><?php esc_html_e( 'What we do', 'eudora-intl' ); ?></span>
			<h2><?php esc_html_e( 'End-to-end technology services', 'eudora-intl' ); ?></h2>
			<p><?php esc_html_e( 'From infrastructure to interface, we cover every layer your business needs to compete globally — every service delivered remotely, wherever you are.', 'eudora-intl' ); ?></p>
		</div>
		<div class="e-grid e-grid--3">
			<?php foreach ( $eudora_services as $s ) :
				$url = $s['slug'] ? home_url( '/' . $s['slug'] . '/' ) : home_url( '/contact/' );
				?>
				<a class="e-card <?php echo ! empty( $s['amber'] ) ? 'e-card--amber' : ''; ?>" href="<?php echo esc_url( $url ); ?>">
					<div class="e-card__icon"><?php echo eudora_intl_icon( $s['icon'] ); // phpcs:ignore ?></div>
					<h3><?php echo esc_html( $s['title'] ); ?></h3>
					<p><?php echo esc_html( $s['text'] ); ?></p>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- WHY US -->
<section class="e-section e-section--soft">
	<div class="e-container">
		<div class="e-grid e-grid--2" style="align-items:center;gap:clamp(2rem,5vw,4rem)">
			<div>
				<span class="e-eyebrow"><?php esc_html_e( 'Why Eudora', 'eudora-intl' ); ?></span>
				<h2><?php esc_html_e( 'A partner, not just a provider', 'eudora-intl' ); ?></h2>
				<p style="color:var(--e-muted)"><?php esc_html_e( 'We do not just solve problems — we build your inspiration. Our team brings the technical depth of a global consultancy with the responsiveness of a dedicated partner.', 'eudora-intl' ); ?></p>
			</div>
			<div class="e-grid" style="gap:1.4rem">
				<?php
				$why = array(
					array( __( 'Global by design', 'eudora-intl' ), __( 'Solutions built for international teams, time zones and compliance needs.', 'eudora-intl' ) ),
					array( __( 'Security first', 'eudora-intl' ), __( 'Every build is hardened, monitored and designed to protect your data.', 'eudora-intl' ) ),
					array( __( 'Scalable & future-proof', 'eudora-intl' ), __( 'Architecture that grows with you, from startup to enterprise.', 'eudora-intl' ) ),
					array( __( 'Clear communication', 'eudora-intl' ), __( 'No jargon walls — just honest, practical guidance at every step.', 'eudora-intl' ) ),
				);
				foreach ( $why as $w ) : ?>
					<div class="e-feat">
						<span class="e-feat__tick"><?php echo eudora_intl_icon( 'check' ); // phpcs:ignore ?></span>
						<div><h3><?php echo esc_html( $w[0] ); ?></h3><p><?php echo esc_html( $w[1] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- INSIGHTS / LATEST POSTS -->
<?php
$eudora_recent = new WP_Query( array( 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) );
if ( $eudora_recent->have_posts() ) : ?>
<section class="e-section">
	<div class="e-container">
		<div class="e-section__head">
			<span class="e-eyebrow"><?php esc_html_e( 'Insights', 'eudora-intl' ); ?></span>
			<h2><?php esc_html_e( 'From our technology blog', 'eudora-intl' ); ?></h2>
			<p><?php esc_html_e( 'Guides and perspectives on cloud, security and the technologies shaping tomorrow.', 'eudora-intl' ); ?></p>
		</div>
		<div class="e-posts">
			<?php while ( $eudora_recent->have_posts() ) : $eudora_recent->the_post();
				$cats = get_the_category();
				?>
				<article class="e-post">
					<a class="e-post__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
						<?php eudora_intl_card_thumb(); ?>
					</a>
					<div class="e-post__body">
						<?php if ( ! empty( $cats ) ) : ?><div class="e-post__cat"><?php echo esc_html( $cats[0]->name ); ?></div><?php endif; ?>
						<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="e-post__excerpt"><?php echo esc_html( eudora_intl_excerpt( 20 ) ); ?></p>
						<div class="e-post__meta"><?php echo esc_html( get_the_date() ); ?></div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<div style="text-align:center;margin-top:2.4rem">
			<a class="e-btn e-btn--outline" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'View all insights', 'eudora-intl' ); ?></a>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); endif; ?>

<!-- CTA -->
<section class="e-section e-section--soft">
	<div class="e-container">
		<div class="e-cta">
			<h2><?php esc_html_e( 'Have a project in mind?', 'eudora-intl' ); ?></h2>
			<p><?php esc_html_e( 'Wherever you are in the world, we are ready to turn your vision into reality. Let us talk about what you want to build.', 'eudora-intl' ); ?></p>
			<div class="e-cta__actions">
				<a class="e-btn e-btn--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Start a conversation', 'eudora-intl' ); ?></a>
				<a class="e-btn e-btn--ghost" href="https://www.eudora.lk" rel="noopener"><?php esc_html_e( 'Visit eudora.lk (Sri Lanka)', 'eudora-intl' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
