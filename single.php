<?php
/**
 * Single blog post.
 *
 * @package GadgetHub
 */

get_header();

while ( have_posts() ) :
	the_post();
	$gh_cats = get_the_category();
	$gh_cat  = $gh_cats ? $gh_cats[0] : null;
	$gh_url  = get_permalink();
	gh_page_hero( array(
		'eyebrow'  => $gh_cat ? $gh_cat->name : __( 'GADGETHUB JOURNAL', 'gadgethub' ),
		'title'    => get_the_title(),
		'subtitle' => get_the_excerpt(),
		'actions'  => '<a class="btn btn--ghost btn--sm" href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' ) ) . '">' . gh_icon( 'arrow-left', 14 ) . esc_html__( 'All articles', 'gadgethub' ) . '</a>',
	) );
	?>
	<div class="container section">
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="article-hero"><?php the_post_thumbnail( 'gh-wide', array( 'loading' => 'eager' ) ); ?></figure>
		<?php endif; ?>

		<div class="article-layout">
			<article <?php post_class( 'article-main' ); ?>>
				<div class="article-byline">
					<div class="byline-author">
						<span class="avatar"><?php echo get_avatar( get_the_author_meta( 'ID' ), 42 ); ?></span>
						<div><strong><?php the_author(); ?></strong><span><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span></div>
					</div>
					<div class="byline-meta">
						<span><?php gh_the_icon( 'clock', 15 ); ?><?php echo esc_html( sprintf( __( '%d min read', 'gadgethub' ), gh_reading_time( get_the_content() ) ) ); ?></span>
						<?php if ( $gh_cat ) : ?><a class="pill" href="<?php echo esc_url( get_category_link( $gh_cat ) ); ?>"><?php echo esc_html( $gh_cat->name ); ?></a><?php endif; ?>
					</div>
				</div>

				<div class="entry-content article-content">
					<?php the_content(); ?>
					<?php wp_link_pages( array( 'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'gadgethub' ), 'after' => '</div>' ) ); ?>
				</div>

				<footer class="article-footer">
					<?php if ( has_tag() ) : ?>
						<div class="article-tags"><?php the_tags( '<span>' . esc_html__( 'Tagged:', 'gadgethub' ) . '</span> ', '' ); ?></div>
					<?php endif; ?>
					<div class="article-share">
						<span><?php esc_html_e( 'Share', 'gadgethub' ); ?></span>
						<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $gh_url ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on Facebook', 'gadgethub' ); ?>"><?php gh_the_icon( 'facebook', 16 ); ?></a>
						<a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?url=' . rawurlencode( $gh_url ) . '&text=' . rawurlencode( get_the_title() ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on X', 'gadgethub' ); ?>"><?php gh_the_icon( 'twitter', 16 ); ?></a>
						<button type="button" class="gh-copy-link" data-copy="<?php echo esc_url( $gh_url ); ?>" aria-label="<?php esc_attr_e( 'Copy article link', 'gadgethub' ); ?>"><?php gh_the_icon( 'copy', 16 ); ?></button>
					</div>
				</footer>

				<div class="author-box">
					<span class="avatar"><?php echo get_avatar( get_the_author_meta( 'ID' ), 72 ); ?></span>
					<div>
						<span class="eyebrow"><?php esc_html_e( 'WRITTEN BY', 'gadgethub' ); ?></span>
						<h3><?php the_author(); ?></h3>
						<p><?php echo esc_html( get_the_author_meta( 'description' ) ?: __( 'Part of the GadgetHub editorial team, testing everyday tech so you can buy once and buy well.', 'gadgethub' ) ); ?></p>
					</div>
				</div>

				<nav class="post-nav" aria-label="<?php esc_attr_e( 'Article navigation', 'gadgethub' ); ?>">
					<?php
					$gh_prev = get_previous_post();
					$gh_next = get_next_post();
					?>
					<?php if ( $gh_prev ) : ?>
						<a href="<?php echo esc_url( get_permalink( $gh_prev ) ); ?>"><span><?php esc_html_e( 'Previous article', 'gadgethub' ); ?></span><strong><?php echo esc_html( get_the_title( $gh_prev ) ); ?></strong></a>
					<?php endif; ?>
					<?php if ( $gh_next ) : ?>
						<a class="next" href="<?php echo esc_url( get_permalink( $gh_next ) ); ?>"><span><?php esc_html_e( 'Next article', 'gadgethub' ); ?></span><strong><?php echo esc_html( get_the_title( $gh_next ) ); ?></strong></a>
					<?php endif; ?>
				</nav>

				<?php if ( comments_open() || get_comments_number() ) : ?>
					<div class="article-comments"><?php comments_template(); ?></div>
				<?php endif; ?>
			</article>
			<?php get_sidebar(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
