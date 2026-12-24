<?php
/**
 * Single post — rich reading layout.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$cats       = get_the_category();
	$blog_url   = get_permalink( get_option( 'page_for_posts' ) );
	$word_count = str_word_count( wp_strip_all_tags( get_the_content() ) );
	$read_min   = max( 1, (int) round( $word_count / 225 ) );
	?>
	<div class="e-page-hero">
		<div class="e-container">
			<div class="e-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'eudora-intl' ); ?></a>
				<?php if ( $blog_url ) : ?>
					&nbsp;/&nbsp;<a href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'Insights', 'eudora-intl' ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $cats ) ) : ?>
				<span class="e-eyebrow"><?php echo esc_html( $cats[0]->name ); ?></span>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<div class="e-postmeta">
				<span><?php echo esc_html( get_the_date() ); ?></span>
				<span class="e-postmeta__dot" aria-hidden="true">&middot;</span>
				<span><?php echo esc_html( get_the_author() ); ?></span>
				<span class="e-postmeta__dot" aria-hidden="true">&middot;</span>
				<span><?php
					/* translators: %d: estimated reading time in minutes. */
					printf( esc_html( _n( '%d min read', '%d min read', $read_min, 'eudora-intl' ) ), (int) $read_min );
				?></span>
			</div>
		</div>
	</div>

	<article <?php post_class( array( 'e-section', 'e-article' ) ); ?>>
		<div class="e-container">
			<?php
			$thumb_id = get_post_thumbnail_id();
			if ( $thumb_id ) :
				$credit = wp_get_attachment_caption( $thumb_id );
				?>
				<figure class="e-hero-figure">
					<?php
					echo wp_get_attachment_image(
						$thumb_id,
						'large',
						false,
						array(
							'class'    => 'e-hero-figure__img',
							'loading'  => 'eager',
							'decoding' => 'async',
							'sizes'    => '(max-width: 960px) 100vw, 940px',
						)
					);
					?>
					<?php if ( $credit ) : ?>
						<figcaption><?php echo wp_kses_post( $credit ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<div class="e-content entry-content">
				<?php
				the_content();
				wp_link_pages(
					array(
						'before' => '<div class="e-pagination">',
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php $tags = get_the_tags(); ?>
			<?php if ( $tags || $blog_url ) : ?>
				<div class="e-content">
					<div class="e-article__foot">
						<?php if ( $tags ) : ?>
							<div class="e-article__foot-title"><?php esc_html_e( 'Topics', 'eudora-intl' ); ?></div>
							<div class="e-post-tags">
								<?php foreach ( $tags as $tag ) : ?>
									<a class="e-tag" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">#<?php echo esc_html( $tag->name ); ?></a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if ( $blog_url ) : ?>
							<p style="margin-top:1.6rem;text-align:center">
								<a class="e-btn e-btn--blue" href="<?php echo esc_url( $blog_url ); ?>"><?php esc_html_e( 'More insights', 'eudora-intl' ); ?></a>
							</p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</article>

	<?php
	$eudora_related_cat = ! empty( $cats ) ? (int) $cats[0]->term_id : 0;
	$eudora_current_id  = get_the_ID();
endwhile;

// Related posts from the same category — rendered after the main loop so the global
// $post is safe to swap with setup_postdata().
if ( ! empty( $eudora_related_cat ) ) {
	$eudora_related = new WP_Query(
		array(
			'category__in'        => array( $eudora_related_cat ),
			'post__not_in'        => array( $eudora_current_id ),
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $eudora_related->have_posts() ) :
		?>
		<section class="e-section e-section--soft">
			<div class="e-container">
				<div class="e-section__head">
					<span class="e-eyebrow"><?php esc_html_e( 'Keep reading', 'eudora-intl' ); ?></span>
					<h2><?php esc_html_e( 'Related insights', 'eudora-intl' ); ?></h2>
				</div>
				<div class="e-posts">
					<?php
					while ( $eudora_related->have_posts() ) :
						$eudora_related->the_post();
						$rcats = get_the_category();
						?>
						<article class="e-post">
							<a class="e-post__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1"><?php eudora_intl_card_thumb(); ?></a>
							<div class="e-post__body">
								<?php if ( ! empty( $rcats ) ) : ?>
									<div class="e-post__cat"><?php echo esc_html( $rcats[0]->name ); ?></div>
								<?php endif; ?>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="e-post__excerpt"><?php echo esc_html( eudora_intl_excerpt( 18 ) ); ?></p>
								<div class="e-post__meta"><?php echo esc_html( get_the_date() ); ?></div>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	endif;
}

get_footer();
