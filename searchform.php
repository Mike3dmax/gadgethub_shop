<?php
/**
 * Search form.
 *
 * @package GadgetHub
 */

$gh_search_type = isset( $args['post_type'] ) ? $args['post_type'] : '';
?>
<form role="search" method="get" class="gh-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="gh-search-<?php echo esc_attr( wp_unique_id() ); ?>"><?php esc_html_e( 'Search', 'gadgethub' ); ?></label>
	<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles…', 'gadgethub' ); ?>">
	<?php if ( $gh_search_type ) : ?>
		<input type="hidden" name="post_type" value="<?php echo esc_attr( $gh_search_type ); ?>">
	<?php endif; ?>
	<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'gadgethub' ); ?>"><?php gh_the_icon( 'search', 18 ); ?></button>
</form>
