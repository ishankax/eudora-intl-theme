<?php
/**
 * Blog / archive listing.
 *
 * @package EudoraIntl
 */

defined( 'ABSPATH' ) || exit;

get_header();

$eudora_title = __( 'Insights', 'eudora-intl' );
$eudora_sub   = __( 'Guides and perspectives on cloud, security and the technologies shaping tomorrow.', 'eudora-intl' );

if ( is_home() && get_option( 'page_for_posts' ) ) {
	$eudora_title = get_the_title( get_option( 'page_for_posts' ) );
} elseif ( is_category() ) {
	$eudora_title = single_cat_title( '', false );
	$eudora_sub   = category_description() ? wp_strip_all_tags( category_description() ) : $eudora_sub;
} elseif ( is_tag() ) {
	$eudora_title = single_tag_title( '', false );
} elseif ( is_search() ) {
	/* translators: %s: search term. */
	$eudora_title = sprintf( __( 'Search: %s', 'eudora-intl' ), get_search_query() );
	$eudora_sub   = '';
} elseif ( is_archive() ) {
	$eudora_title = get_the_archive_title();
	$eudora_sub   = '';
}
?>

<div class="e-page-hero">
	<div class="e-container">
		<span class="e-eyebrow"><?php esc_html_e( 'Eudora Technology', 'eudora-intl' ); ?></span>
		<h1><?php echo esc_html( $eudora_title ); ?></h1>
		<?php if ( $eudora_sub ) : ?><p><?php echo esc_html( $eudora_sub ); ?></p><?php endif; ?>
	</div>
</div>

<section class="e-section">
	<div class="e-container">
		<?php if ( have_posts() ) : ?>
			<div class="e-posts">
				<?php while ( have_posts() ) : the_post();
					$cats = get_the_category();
					?>
					<article <?php post_class( 'e-post' ); ?>>
						<a class="e-post__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<?php eudora_intl_card_thumb(); ?>
						</a>
						<div class="e-post__body">
							<?php if ( ! empty( $cats ) ) : ?><div class="e-post__cat"><?php echo esc_html( $cats[0]->name ); ?></div><?php endif; ?>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="e-post__excerpt"><?php echo esc_html( eudora_intl_excerpt( 22 ) ); ?></p>
							<div class="e-post__meta"><?php echo esc_html( get_the_date() ); ?></div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<div class="e-pagination">
				<?php echo paginate_links( array( 'mid_size' => 1, 'prev_text' => __( 'Prev', 'eudora-intl' ), 'next_text' => __( 'Next', 'eudora-intl' ) ) ); // phpcs:ignore ?>
			</div>
		<?php else : ?>
			<div class="e-content" style="text-align:center">
				<h2><?php esc_html_e( 'Nothing here yet', 'eudora-intl' ); ?></h2>
				<p><?php esc_html_e( 'We could not find any posts. Try a different search or head back home.', 'eudora-intl' ); ?></p>
				<a class="e-btn e-btn--blue" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'eudora-intl' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
