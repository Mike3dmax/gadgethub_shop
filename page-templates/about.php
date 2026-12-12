<?php
/**
 * Template Name: About GadgetHub
 *
 * @package GadgetHub
 */

get_header();

gh_page_hero( array(
	'eyebrow'  => __( 'OUR STORY', 'gadgethub' ),
	'title'    => __( 'Gadgets, honestly chosen.', 'gadgethub' ),
	'subtitle' => __( 'We started GadgetHub because buying tech should feel like a conversation with someone who actually uses it — not a race to the bottom.', 'gadgethub' ),
) );

$gh_services = get_posts( array(
	'post_type'      => 'service',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );
?>

<div class="container section about-content">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( get_the_content() ) :
			?>
			<div class="entry-content about-intro"><?php the_content(); ?></div>
			<?php
		endif;
	endwhile;
	?>

	<div class="about-stats">
		<div><strong>12k+</strong><span><?php esc_html_e( 'Orders delivered', 'gadgethub' ); ?></span></div>
		<div><strong>4.9<span>/5</span></strong><span><?php esc_html_e( 'Average rating', 'gadgethub' ); ?></span></div>
		<div><strong>8</strong><span><?php esc_html_e( 'Curated categories', 'gadgethub' ); ?></span></div>
		<div><strong>24h</strong><span><?php esc_html_e( 'Metro dispatch', 'gadgethub' ); ?></span></div>
	</div>

	<section class="about-story">
		<figure class="about-story-media">
			<img src="<?php echo esc_url( GH_URI . '/assets/images/about-desk.jpg' ); ?>" alt="<?php esc_attr_e( 'A tidy desk setup with gadgets from GadgetHub', 'gadgethub' ); ?>" loading="lazy" width="900" height="506">
			<figcaption>
				<span class="about-chip"><?php gh_the_icon( 'map-pin', 14 ); ?><?php esc_html_e( 'Davao City, PH', 'gadgethub' ); ?></span>
				<span class="about-chip"><?php gh_the_icon( 'shield', 14 ); ?><?php esc_html_e( 'Official warranty', 'gadgethub' ); ?></span>
			</figcaption>
		</figure>
		<div class="about-story-copy">
			<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'WHY WE EXIST', 'gadgethub' ); ?></span>
			<h2><?php esc_html_e( 'Fewer SKUs. Better answers.', 'gadgethub' ); ?></h2>
			<p><?php esc_html_e( 'The tech aisle is noisy: a hundred near-identical models, spec sheets written for engineers, and prices that change by the hour. We test what we stock, publish the trade-offs, and only keep gear we would recommend to a friend.', 'gadgethub' ); ?></p>
			<p><?php esc_html_e( 'Every unit is sourced through official Philippine distributors. Every order includes a real invoice, a warranty you can actually claim, and support from people who know the difference between 60 Hz and 120 Hz without checking a manual.', 'gadgethub' ); ?></p>
			<ul class="about-checklist">
				<li><?php gh_the_icon( 'check', 16 ); ?><?php esc_html_e( 'Hands-on testing before anything goes live', 'gadgethub' ); ?></li>
				<li><?php gh_the_icon( 'check', 16 ); ?><?php esc_html_e( 'Transparent pricing in Philippine pesos', 'gadgethub' ); ?></li>
				<li><?php gh_the_icon( 'check', 16 ); ?><?php esc_html_e( 'No commission-driven upsells, ever', 'gadgethub' ); ?></li>
			</ul>
			<a class="btn btn--violet" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'Shop the collection', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 16 ); ?></a>
		</div>
	</section>

	<?php if ( $gh_services ) : ?>
		<section class="about-values">
			<div class="section-head">
				<div>
					<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'THE GADGETHUB PROMISE', 'gadgethub' ); ?></span>
					<h2><?php esc_html_e( 'What every order includes', 'gadgethub' ); ?></h2>
				</div>
			</div>
			<div class="about-values-grid">
				<?php foreach ( $gh_services as $gh_service ) : ?>
					<?php
					$gh_icon   = get_post_meta( $gh_service->ID, '_gh_icon', true ) ?: 'shield';
					$gh_metric = get_post_meta( $gh_service->ID, '_gh_metric', true );
					?>
					<article class="about-value">
						<span class="about-value-icon"><?php gh_the_icon( $gh_icon, 22 ); ?></span>
						<h3><?php echo esc_html( get_the_title( $gh_service ) ); ?></h3>
						<p><?php echo esc_html( $gh_service->post_excerpt ?: wp_trim_words( wp_strip_all_tags( $gh_service->post_content ), 24 ) ); ?></p>
						<?php if ( $gh_metric ) : ?><span class="about-value-metric"><?php echo esc_html( $gh_metric ); ?></span><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="about-team">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'THE PEOPLE BEHIND THE COUNTER', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Small team. Strong opinions.', 'gadgethub' ); ?></h2>
			</div>
			<a class="view-all" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Say hello', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 15 ); ?></a>
		</div>
		<div class="about-team-grid">
			<article class="team-card">
				<img src="<?php echo esc_url( GH_URI . '/assets/images/team-anna.jpg' ); ?>" alt="<?php esc_attr_e( 'Portrait of Anna Reyes', 'gadgethub' ); ?>" width="128" height="128" loading="lazy">
				<div><strong>Anna Reyes</strong><span><?php esc_html_e( 'Founder & buying lead', 'gadgethub' ); ?></span></div>
				<p><?php esc_html_e( 'Reviews every audio product before it earns a shelf slot.', 'gadgethub' ); ?></p>
			</article>
			<article class="team-card">
				<img src="<?php echo esc_url( GH_URI . '/assets/images/team-carlo.jpg' ); ?>" alt="<?php esc_attr_e( 'Portrait of Carlo Dizon', 'gadgethub' ); ?>" width="128" height="128" loading="lazy">
				<div><strong>Carlo Dizon</strong><span><?php esc_html_e( 'Customer experience', 'gadgethub' ); ?></span></div>
				<p><?php esc_html_e( 'Turns “it won’t pair” into a five-minute fix, not a return.', 'gadgethub' ); ?></p>
			</article>
			<article class="team-card">
				<img src="<?php echo esc_url( GH_URI . '/assets/images/team-miguel.jpg' ); ?>" alt="<?php esc_attr_e( 'Portrait of Miguel Santos', 'gadgethub' ); ?>" width="128" height="128" loading="lazy">
				<div><strong>Miguel Santos</strong><span><?php esc_html_e( 'Logistics & fulfilment', 'gadgethub' ); ?></span></div>
				<p><?php esc_html_e( 'Gets orders out the door before the 2 PM cutoff, every day.', 'gadgethub' ); ?></p>
			</article>
		</div>
	</section>

	<section class="about-cta">
		<div>
			<span class="eyebrow eyebrow--light"><?php esc_html_e( 'COME SAY HI', 'gadgethub' ); ?></span>
			<h2><?php esc_html_e( 'Visit the GadgetHub experience store.', 'gadgethub' ); ?></h2>
			<p><?php esc_html_e( 'Try the headphones, compare phone sizes, and ask the questions spec sheets never answer.', 'gadgethub' ); ?></p>
		</div>
		<div class="about-cta-actions">
			<a class="btn btn--light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Store details', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 16 ); ?></a>
			<a class="btn btn--outline-light" href="<?php echo esc_url( gh_shop_url() ); ?>"><?php esc_html_e( 'Shop online', 'gadgethub' ); ?></a>
		</div>
	</section>
</div>

<?php
get_footer();
