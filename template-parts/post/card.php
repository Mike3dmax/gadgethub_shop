<?php
/**
 * Blog post card.
 *
 * @package GadgetHub
 */

$gh_post_id = get_the_ID();
$gh_cats    = get_the_category( $gh_post_id );
$gh_cat     = $gh_cats ? $gh_cats[0] : null;
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="post-pic" href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'gh-banner', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="post-pic-fallback"><?php gh_the_icon( 'sparkles', 34 ); ?></span>
		<?php endif; ?>
		<?php if ( $gh_cat ) : ?>
			<span class="post-tag"><?php echo esc_html( $gh_cat->name ); ?></span>
		<?php endif; ?>
	</a>
	<div class="post-copy">
		<div class="post-meta"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?> · <?php echo esc_html( sprintf( __( '%d min read', 'gadgethub' ), gh_reading_time( get_the_content() ) ) ); ?></div>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( gh_trimmed_excerpt( 24 ) ); ?></p>
		<div class="post-foot">
			<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read article', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
			<span><?php echo esc_html( get_the_author() ); ?></span>
		</div>
	</div>
</article>
