<?php
/**
 * Comments.
 *
 * @package GadgetHub
 */

if ( post_password_required() ) {
	return;
}

if ( ! function_exists( 'gh_comment_template' ) ) {
	/**
	 * Comment list item.
	 *
	 * @param WP_Comment $comment Comment.
	 * @param array      $args    Args.
	 * @param int        $depth   Depth.
	 */
	function gh_comment_template( $comment, $args, $depth ) {
		?>
		<li <?php comment_class( 'gh-comment' ); ?> id="comment-<?php comment_ID(); ?>">
			<article class="comment-body">
				<div class="comment-avatar"><?php echo get_avatar( $comment, 52 ); ?></div>
				<div class="comment-main">
					<header class="comment-meta">
						<strong><?php comment_author(); ?></strong>
						<time datetime="<?php comment_time( 'c' ); ?>"><?php echo esc_html( get_comment_date( 'M j, Y' ) . ' · ' . get_comment_time() ); ?></time>
						<?php if ( '0' === $comment->comment_approved ) : ?>
							<span class="comment-awaiting"><?php esc_html_e( 'Awaiting moderation', 'gadgethub' ); ?></span>
						<?php endif; ?>
					</header>
					<div class="comment-content"><?php comment_text(); ?></div>
					<footer class="comment-actions">
						<?php
						comment_reply_link( array_merge( $args, array(
							'depth'     => $depth,
							'max_depth' => $args['max_depth'],
							'reply_text'=> __( 'Reply', 'gadgethub' ),
						) ) );
						edit_comment_link( __( 'Edit', 'gadgethub' ), '<span class="comment-edit">', '</span>' );
						?>
					</footer>
				</div>
			</article>
		<?php
	}
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<div class="comments-head">
			<h2><?php echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'gadgethub' ), number_format_i18n( get_comments_number() ) ) ); ?></h2>
			<span><?php esc_html_e( 'Join the conversation', 'gadgethub' ); ?></span>
		</div>
		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 52,
				'callback'    => 'gh_comment_template',
			) );
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'gadgethub' ); ?></p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'          => __( 'Leave a thought', 'gadgethub' ),
		'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
		'title_reply_after'    => '</h3>',
		'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'Your email address will not be published. Required fields are marked *', 'gadgethub' ) . '</p>',
		'comment_field'        => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Your comment', 'gadgethub' ) . ' *</label><textarea id="comment" name="comment" rows="6" required></textarea></p>',
		'class_submit'         => 'btn btn--violet',
		'label_submit'         => __( 'Post comment', 'gadgethub' ),
		'fields'               => array(
			'author' => '<p class="comment-form-author"><label for="author">' . esc_html__( 'Name', 'gadgethub' ) . ' *</label><input id="author" name="author" type="text" required></p>',
			'email'  => '<p class="comment-form-email"><label for="email">' . esc_html__( 'Email', 'gadgethub' ) . ' *</label><input id="email" name="email" type="email" required></p>',
			'url'    => '<p class="comment-form-url"><label for="url">' . esc_html__( 'Website', 'gadgethub' ) . '</label><input id="url" name="url" type="url"></p>',
		),
	) );
	?>
</section>
