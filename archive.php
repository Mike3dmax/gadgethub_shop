<?php
/**
 * Archive template.
 *
 * @package GadgetHub
 */

get_header();

$gh_archive_title = get_the_archive_title();
$gh_archive_title = preg_replace( '/^[^:]+:\s*/', '', $gh_archive_title );
$gh_archive_desc  = get_the_archive_description();
if ( ! $gh_archive_desc && is_category() ) {
	$gh_archive_desc = __( 'Practical advice, honest reviews, and ideas for getting more from your gear.', 'gadgethub' );
}
gh_page_hero( array(
	'eyebrow'  => __( 'GADGETHUB JOURNAL', 'gadgethub' ),
	'title'    => $gh_archive_title,
	'subtitle' => $gh_archive_desc,
) );
?>
<div class="container section">
	<div class="blog-layout">
		<div class="blog-main">
			<?php if ( have_posts() ) : ?>
				<div class="results-meta">
					<span><?php echo esc_html( sprintf( _n( '%s article', '%s articles', $wp_query->found_posts, 'gadgethub' ), number_format_i18n( $wp_query->found_posts ) ) ); ?></span>
					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'All articles', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
				</div>
				<div class="post-grid post-grid--archive">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/post/card' ); ?>
					<?php endwhile; ?>
				</div>
				<div class="gh-pagination"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => esc_html__( 'Previous', 'gadgethub' ), 'next_text' => esc_html__( 'Next', 'gadgethub' ) ) ); ?></div>
			<?php else : ?>
				<div class="gh-empty">
					<span class="gh-empty-icon"><?php gh_the_icon( 'search', 32 ); ?></span>
					<h2><?php esc_html_e( 'Nothing archived here yet', 'gadgethub' ); ?></h2>
					<p><?php esc_html_e( 'Try the journal index or explore the latest gear.', 'gadgethub' ); ?></p>
					<a class="btn btn--violet" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Back to the journal', 'gadgethub' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
