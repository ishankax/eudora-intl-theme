<?php
/**
 * Static page.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) : the_post();
	?>
	<div class="e-page-hero">
		<div class="e-container">
			<span class="e-eyebrow"><?php esc_html_e( 'Eudora Technology', 'eudora-intl' ); ?></span>
			<h1><?php the_title(); ?></h1>
		</div>
	</div>

	<section class="e-section">
		<div class="e-container">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="e-content" style="max-width:900px;margin-bottom:2rem">
					<?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;border-radius:var(--e-radius)' ) ); ?>
				</div>
			<?php endif; ?>
			<div class="e-content entry-content">
				<?php
				the_content();
				wp_link_pages( array( 'before' => '<div class="e-pagination">', 'after' => '</div>' ) );
				?>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
