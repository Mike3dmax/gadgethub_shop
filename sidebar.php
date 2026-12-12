<?php
/**
 * Blog sidebar.
 *
 * @package GadgetHub
 */

$gh_blog_cats = get_categories( array( 'hide_empty' => true, 'number' => 8 ) );
$gh_recent    = gh_recent_posts( 4, get_the_ID() );
?>
<aside class="blog-sidebar">
	<section class="widget widget-search">
		<h3 class="widget-title"><?php esc_html_e( 'Search the journal', 'gadgethub' ); ?></h3>
		<?php get_search_form(); ?>
	</section>

	<section class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'Browse topics', 'gadgethub' ); ?></h3>
		<ul class="cat-list">
			<?php foreach ( $gh_blog_cats as $gh_cat ) : ?>
				<li><a href="<?php echo esc_url( get_category_link( $gh_cat ) ); ?>"><?php echo esc_html( $gh_cat->name ); ?><span><?php echo esc_html( $gh_cat->count ); ?></span></a></li>
			<?php endforeach; ?>
		</ul>
	</section>

	<section class="widget">
		<h3 class="widget-title"><?php esc_html_e( 'Fresh off the press', 'gadgethub' ); ?></h3>
		<div class="sidebar-posts">
			<?php foreach ( $gh_recent as $gh_post ) : ?>
				<a class="sidebar-post" href="<?php echo esc_url( get_permalink( $gh_post ) ); ?>">
					<span class="pic"><?php echo has_post_thumbnail( $gh_post ) ? get_the_post_thumbnail( $gh_post, 'thumbnail', array( 'loading' => 'lazy' ) ) : gh_icon( 'sparkles', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><strong><?php echo esc_html( get_the_title( $gh_post ) ); ?></strong><small><?php echo esc_html( get_the_date( 'M j, Y', $gh_post ) ); ?></small></span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>

	<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'blog-sidebar' ); ?>
	<?php endif; ?>

	<section class="widget widget-cta">
		<span class="eyebrow eyebrow--light"><?php esc_html_e( 'MEMBER PERK', 'gadgethub' ); ?></span>
		<h3><?php esc_html_e( 'Save 10% on your first gadget', 'gadgethub' ); ?></h3>
		<p><?php esc_html_e( 'Join the GadgetHub insider list for launch alerts and honest gear guides.', 'gadgethub' ); ?></p>
		<?php gh_newsletter_form( 'newsletter-form--stacked' ); ?>
	</section>
</aside>
