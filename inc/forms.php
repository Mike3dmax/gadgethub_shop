<?php
/**
 * Public forms and the store inbox.
 *
 * @package GadgetHub
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Verify the shared AJAX nonce.
 */
function gh_verify_ajax_nonce() {
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'gh_ajax' ) ) {
		wp_send_json_error( array( 'message' => __( 'Your session expired. Refresh the page and try again.', 'gadgethub' ) ), 403 );
	}
}

/**
 * Save a newsletter subscriber.
 */
function gh_handle_newsletter() {
	gh_verify_ajax_nonce();

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'gadgethub' ) ), 422 );
	}

	$honeypot = isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '';
	if ( $honeypot ) {
		wp_send_json_success( array( 'message' => __( 'Thanks for subscribing!', 'gadgethub' ) ) );
	}

	$rate_key = 'gh_nl_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'local' );
	if ( get_transient( $rate_key ) ) {
		wp_send_json_error( array( 'message' => __( 'Please wait a moment before subscribing again.', 'gadgethub' ) ), 429 );
	}
	set_transient( $rate_key, 1, 20 );

	$subscribers = get_option( 'gh_newsletter_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}
	if ( ! isset( $subscribers[ $email ] ) ) {
		$subscribers[ $email ] = current_time( 'mysql' );
		update_option( 'gh_newsletter_subscribers', $subscribers, false );

		wp_mail(
			get_option( 'admin_email' ),
			__( 'New GadgetHub newsletter subscriber', 'gadgethub' ),
			sprintf( "%s subscribed to the GadgetHub newsletter at %s.", $email, current_time( 'mysql' ) )
		);
	}

	wp_send_json_success( array( 'message' => __( 'You are on the list. Watch your inbox!', 'gadgethub' ) ) );
}
add_action( 'wp_ajax_gh_newsletter', 'gh_handle_newsletter' );
add_action( 'wp_ajax_nopriv_gh_newsletter', 'gh_handle_newsletter' );

/**
 * Save and email a contact inquiry.
 */
function gh_handle_contact() {
	gh_verify_ajax_nonce();

	$honeypot = isset( $_POST['company_url'] ) ? sanitize_text_field( wp_unslash( $_POST['company_url'] ) ) : '';
	if ( $honeypot ) {
		wp_send_json_success( array( 'message' => __( 'Message sent. We will reply within one business day.', 'gadgethub' ) ) );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || strlen( $message ) < 10 ) {
		wp_send_json_error( array( 'message' => __( 'Please enter your name, a valid email, and at least 10 characters in your message.', 'gadgethub' ) ), 422 );
	}

	$rate_key = 'gh_contact_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'local' );
	if ( get_transient( $rate_key ) ) {
		wp_send_json_error( array( 'message' => __( 'Please wait a moment before sending another message.', 'gadgethub' ) ), 429 );
	}
	set_transient( $rate_key, 1, 30 );

	$messages = get_option( 'gh_contact_messages', array() );
	if ( ! is_array( $messages ) ) {
		$messages = array();
	}
	$entry = array(
		'id'      => wp_generate_uuid4(),
		'name'    => $name,
		'email'   => $email,
		'phone'   => $phone,
		'subject' => $subject ?: __( 'General inquiry', 'gadgethub' ),
		'message' => $message,
		'date'    => current_time( 'mysql' ),
		'read'    => 0,
	);
	array_unshift( $messages, $entry );
	update_option( 'gh_contact_messages', array_slice( $messages, 0, 100 ), false );

	$body = sprintf(
		"New message from the GadgetHub contact form.\n\nName: %s\nEmail: %s\nPhone: %s\nSubject: %s\n\n%s\n\nSent: %s",
		$name,
		$email,
		$phone,
		$entry['subject'],
		$message,
		current_time( 'mysql' )
	);
	wp_mail(
		gh_store_meta( 'email', get_option( 'admin_email' ) ),
		sprintf( '[GadgetHub] %s', $entry['subject'] ),
		$body,
		array( 'Reply-To: ' . $name . ' <' . $email . '>' )
	);

	wp_send_json_success( array( 'message' => __( 'Message sent. We will reply within one business day.', 'gadgethub' ) ) );
}
add_action( 'wp_ajax_gh_contact', 'gh_handle_contact' );
add_action( 'wp_ajax_nopriv_gh_contact', 'gh_handle_contact' );

/**
 * Register the GadgetHub inbox submenu.
 */
function gh_inbox_menu() {
	add_submenu_page(
		'gadgethub',
		__( 'Store inbox', 'gadgethub' ),
		__( 'Store inbox', 'gadgethub' ),
		'manage_options',
		'gadgethub-inbox',
		'gh_render_inbox_page'
	);
}
add_action( 'admin_menu', 'gh_inbox_menu', 20 );

/**
 * Inbox screen.
 */
function gh_render_inbox_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'gadgethub' ) );
	}

	$messages    = get_option( 'gh_contact_messages', array() );
	$subscribers = get_option( 'gh_newsletter_subscribers', array() );
	$messages    = is_array( $messages ) ? $messages : array();
	$subscribers = is_array( $subscribers ) ? $subscribers : array();
	?>
	<div class="wrap gh-admin-wrap">
		<h1><?php esc_html_e( 'Store inbox', 'gadgethub' ); ?></h1>
		<p class="gh-lede"><?php esc_html_e( 'Contact form messages and newsletter subscribers are stored securely in WordPress options. The latest 100 messages are retained.', 'gadgethub' ); ?></p>

		<div class="gh-admin-grid">
			<section class="gh-admin-panel">
				<div class="gh-panel-head">
					<h2><?php esc_html_e( 'Contact messages', 'gadgethub' ); ?></h2>
					<span class="gh-pill"><?php echo esc_html( count( $messages ) ); ?></span>
				</div>
				<?php if ( ! $messages ) : ?>
					<p><?php esc_html_e( 'No contact messages yet.', 'gadgethub' ); ?></p>
				<?php else : ?>
					<div class="gh-message-list">
						<?php foreach ( array_slice( $messages, 0, 20 ) as $message ) : ?>
							<article class="gh-message <?php echo empty( $message['read'] ) ? 'is-unread' : ''; ?>">
								<div class="gh-message-head">
									<div>
										<strong><?php echo esc_html( $message['subject'] ?: __( 'General inquiry', 'gadgethub' ) ); ?></strong>
										<span><?php echo esc_html( $message['name'] ); ?> · <?php echo esc_html( $message['email'] ); ?></span>
									</div>
									<time><?php echo esc_html( mysql2date( 'M j, Y g:i a', $message['date'] ) ); ?></time>
								</div>
								<p><?php echo nl2br( esc_html( $message['message'] ) ); ?></p>
								<div class="gh-message-actions">
									<a href="mailto:<?php echo esc_attr( $message['email'] ); ?>?subject=Re: <?php echo esc_attr( rawurlencode( $message['subject'] ) ); ?>" class="button"><?php esc_html_e( 'Reply', 'gadgethub' ); ?></a>
									<?php if ( ! empty( $message['phone'] ) ) : ?>
										<span><?php echo esc_html( $message['phone'] ); ?></span>
									<?php endif; ?>
									<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
										<?php wp_nonce_field( 'gh_delete_message_' . $message['id'] ); ?>
										<input type="hidden" name="action" value="gh_delete_message">
										<input type="hidden" name="id" value="<?php echo esc_attr( $message['id'] ); ?>">
										<button class="button-link-delete" type="submit"><?php esc_html_e( 'Delete', 'gadgethub' ); ?></button>
									</form>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
					<?php if ( count( $messages ) > 20 ) : ?>
						<p class="description"><?php echo esc_html( sprintf( __( 'Showing the 20 newest of %d messages.', 'gadgethub' ), count( $messages ) ) ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</section>

			<section class="gh-admin-panel">
				<div class="gh-panel-head">
					<h2><?php esc_html_e( 'Newsletter subscribers', 'gadgethub' ); ?></h2>
					<span class="gh-pill"><?php echo esc_html( count( $subscribers ) ); ?></span>
				</div>
				<?php if ( ! $subscribers ) : ?>
					<p><?php esc_html_e( 'No subscribers yet.', 'gadgethub' ); ?></p>
				<?php else : ?>
					<p><a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=gh_export_subscribers' ), 'gh_export_subscribers' ) ); ?>"><?php esc_html_e( 'Export CSV', 'gadgethub' ); ?></a></p>
					<table class="widefat striped">
						<thead><tr><th><?php esc_html_e( 'Email', 'gadgethub' ); ?></th><th><?php esc_html_e( 'Joined', 'gadgethub' ); ?></th></tr></thead>
						<tbody>
							<?php foreach ( array_slice( $subscribers, -30, 30, true ) as $email => $date ) : ?>
								<tr><td><?php echo esc_html( $email ); ?></td><td><?php echo esc_html( mysql2date( 'M j, Y', $date ) ); ?></td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</section>
		</div>
	</div>
	<?php
}

/**
 * Delete a contact message.
 */
function gh_delete_message() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'gadgethub' ) );
	}
	$id = isset( $_POST['id'] ) ? sanitize_text_field( wp_unslash( $_POST['id'] ) ) : '';
	check_admin_referer( 'gh_delete_message_' . $id );

	$messages = get_option( 'gh_contact_messages', array() );
	$messages = array_values( array_filter( (array) $messages, function( $message ) use ( $id ) {
		return ( $message['id'] ?? '' ) !== $id;
	} ) );
	update_option( 'gh_contact_messages', $messages, false );

	wp_safe_redirect( admin_url( 'admin.php?page=gadgethub-inbox&deleted=1' ) );
	exit;
}
add_action( 'admin_post_gh_delete_message', 'gh_delete_message' );

/**
 * Export newsletter subscribers as CSV.
 */
function gh_export_subscribers() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'gadgethub' ) );
	}
	check_admin_referer( 'gh_export_subscribers' );

	$subscribers = get_option( 'gh_newsletter_subscribers', array() );
	$subscribers = is_array( $subscribers ) ? $subscribers : array();

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=gadgethub-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$output = fopen( 'php://output', 'w' );
	fputcsv( $output, array( 'Email', 'Joined' ) );
	foreach ( $subscribers as $email => $date ) {
		fputcsv( $output, array( $email, $date ) );
	}
	fclose( $output );
	exit;
}
add_action( 'admin_post_gh_export_subscribers', 'gh_export_subscribers' );

/**
 * Mark inbox messages as read when opened.
 */
function gh_mark_messages_read() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_GET['page'] ) && 'gadgethub-inbox' === $_GET['page'] ) {
		$messages = get_option( 'gh_contact_messages', array() );
		if ( is_array( $messages ) && $messages ) {
			$changed = false;
			foreach ( $messages as &$message ) {
				if ( empty( $message['read'] ) ) {
					$message['read'] = 1;
					$changed = true;
				}
			}
			unset( $message );
			if ( $changed ) {
				update_option( 'gh_contact_messages', $messages, false );
			}
		}
	}
}
add_action( 'admin_init', 'gh_mark_messages_read' );

/**
 * Count unread messages for the admin menu bubble.
 *
 * @return int
 */
function gh_unread_message_count() {
	$messages = get_option( 'gh_contact_messages', array() );
	if ( ! is_array( $messages ) ) {
		return 0;
	}
	return count( array_filter( $messages, function( $message ) {
		return empty( $message['read'] );
	} ) );
}
