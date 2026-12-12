<?php
/**
 * Blog index.
 *
 * @package GadgetHub
 */

get_header();

$gh_blog_page = (int) get_option( 'page_for_posts' );
$gh_title     = $gh_blog_page ? get_the_title( $gh_blog_page ) : __( 'The GadgetHub journal', 'gadgethub' );
$gh_subtitle  = $gh_blog_page ? get_post_field( 'post_excerpt', $gh_blog_page ) : __( 'Honest reviews, practical setup guides, and the tech news worth your attention.', 'gadgethub' );
if ( ! $gh_subtitle ) {
	$gh_subtitle = __( 'Honest reviews, practical setup guides, and the tech news worth your attention.', 'gadgethub' );
}
gh_page_hero( array(
	'eyebrow'  => __( 'IDEAS, REVIEWS & GUIDES', 'gadgethub' ),
	'title'    => $gh_title,
	'subtitle' => $gh_subtitle,
	'actions'  => '<a class="btn btn--ghost btn--sm" href="' . esc_url( gh_shop_url() ) . '">' . esc_html__( 'Shop the gear', 'gadgethub' ) . gh_icon( 'arrow-right', 14 ) . '</a>',
) );
?>
<div class="container section">
	<div class="blog-layout">
		<div class="blog-main">
			<?php if ( have_posts() ) : ?>
				<div class="post-grid post-grid--archive">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/post/card' ); ?>
					<?php endwhile; ?>
				</div>
				<div class="gh-pagination">
					<?php
					the_posts_pagination( array(
						'mid_size'  => 1,
						'prev_text' => esc_html__( 'Previous', 'gadgethub' ),
						'next_text' => esc_html__( 'Next', 'gadgethub' ),
					) );
					?>
				</div>
			<?php else : ?>
				<div class="gh-empty">
					<span class="gh-empty-icon"><?php gh_the_icon( 'search', 32 ); ?></span>
					<h2><?php esc_html_e( 'No stories here yet', 'gadgethub' ); ?></h2>
					<p><?php esc_html_e( 'We are working on fresh guides. In the meantime, explore the store.', 'gadgethub' ); ?></p>
					<a class="btn btn--violet" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'Shop gadgets', 'gadgethub' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
