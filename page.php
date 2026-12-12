<?php
/**
 * Default page template.
 *
 * @package GadgetHub
 */

get_header();

while ( have_posts() ) :
	the_post();
	$gh_hide_hero = get_post_meta( get_the_ID(), '_gh_hide_hero', true );
	$gh_eyebrow   = get_post_meta( get_the_ID(), '_gh_hero_eyebrow', true );
	$gh_subtitle  = get_post_meta( get_the_ID(), '_gh_hero_subtitle', true );
	if ( ! $gh_hide_hero ) {
		gh_page_hero( array(
			'eyebrow'  => $gh_eyebrow ?: __( 'GADGETHUB STORE', 'gadgethub' ),
			'title'    => get_the_title(),
			'subtitle' => $gh_subtitle ?: get_the_excerpt(),
		) );
	}
	?>
	<article <?php post_class( 'container section page-content-wrap' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="page-feature"><?php the_post_thumbnail( 'gh-wide', array( 'loading' => 'eager' ) ); ?></figure>
		<?php endif; ?>
		<div class="entry-content page-content">
			<?php the_content(); ?>
			<?php wp_link_pages( array( 'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'gadgethub' ), 'after' => '</div>' ) ); ?>
		</div>
		<?php if ( comments_open() || get_comments_number() ) : ?>
			<div class="page-comments"><?php comments_template(); ?></div>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
