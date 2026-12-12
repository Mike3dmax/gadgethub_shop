<?php
/**
 * Homepage journal.
 *
 * @package GadgetHub
 */

$gh_posts    = gh_recent_posts( 3 );
$gh_blog_url = get_permalink( get_option( 'page_for_posts' ) );
if ( ! $gh_blog_url ) {
	$gh_blog_url = home_url( '/blog/' );
}

if ( ! $gh_posts ) {
	return;
}
?>
<section class="section section--journal">
	<div class="container">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'THE GADGETHUB JOURNAL', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Smarter buying starts here', 'gadgethub' ); ?></h2>
			</div>
			<a href="<?php echo esc_url( $gh_blog_url ); ?>" class="view-all"><?php esc_html_e( 'Read the journal', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
		</div>
		<div class="post-grid">
			<?php foreach ( $gh_posts as $gh_post ) : ?>
				<article class="post-card">
					<a class="post-pic" href="<?php echo esc_url( get_permalink( $gh_post ) ); ?>">
						<?php if ( has_post_thumbnail( $gh_post ) ) : ?>
							<?php echo get_the_post_thumbnail( $gh_post, 'gh-banner', array( 'loading' => 'lazy', 'alt' => get_the_title( $gh_post ) ) ); ?>
						<?php else : ?>
							<span class="post-pic-fallback"><?php gh_the_icon( 'sparkles', 34 ); ?></span>
						<?php endif; ?>
						<span class="post-tag"><?php echo esc_html( get_the_category( $gh_post )[0]->name ?? __( 'Guides', 'gadgethub' ) ); ?></span>
					</a>
					<div class="post-copy">
						<div class="post-meta"><?php echo esc_html( get_the_date( 'M j, Y', $gh_post ) ); ?> · <?php echo esc_html( sprintf( __( '%d min read', 'gadgethub' ), gh_reading_time( $gh_post->post_content ) ) ); ?></div>
						<h3><a href="<?php echo esc_url( get_permalink( $gh_post ) ); ?>"><?php echo esc_html( get_the_title( $gh_post ) ); ?></a></h3>
						<p><?php echo esc_html( gh_trimmed_excerpt( 18, '…', $gh_post->ID ) ); ?></p>
						<a class="read-more" href="<?php echo esc_url( get_permalink( $gh_post ) ); ?>"><?php esc_html_e( 'Read article', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
