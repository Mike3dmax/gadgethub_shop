<?php
/**
 * Customer login / registration.
 *
 * @package GadgetHub
 * @version 9.9.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_customer_login_form' );

$gh_registration = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
?>

<div class="gh-auth">
	<aside class="gh-auth-aside">
		<a class="gh-auth-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="brand-mark"><?php echo gh_logo_mark( 42 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span><?php echo esc_html( get_bloginfo( 'name' ) ?: 'GadgetHub' ); ?></span>
		</a>
		<span class="eyebrow eyebrow--light"><?php esc_html_e( 'MEMBER BENEFITS', 'gadgethub' ); ?></span>
		<h2><?php esc_html_e( 'Your gadgets, your history, one tidy account.', 'gadgethub' ); ?></h2>
		<ul class="gh-auth-benefits">
			<li><?php gh_the_icon( 'package', 17 ); ?><?php esc_html_e( 'Track every order from packing to doorstep', 'gadgethub' ); ?></li>
			<li><?php gh_the_icon( 'print', 17 ); ?><?php esc_html_e( 'Download printable invoices any time', 'gadgethub' ); ?></li>
			<li><?php gh_the_icon( 'truck', 17 ); ?><?php esc_html_e( 'Save addresses for faster checkout', 'gadgethub' ); ?></li>
			<li><?php gh_the_icon( 'gift', 17 ); ?><?php esc_html_e( 'Member-only drops and early access', 'gadgethub' ); ?></li>
		</ul>
		<blockquote class="gh-auth-quote">
			<?php echo gh_stars( 5, 0 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<p><?php esc_html_e( '“Ordered at lunch, unboxed the next morning. The account area made tracking effortless.”', 'gadgethub' ); ?></p>
			<cite><?php esc_html_e( 'Andrea M. · Davao City', 'gadgethub' ); ?></cite>
		</blockquote>
	</aside>

	<div class="gh-auth-main">
		<?php if ( $gh_registration ) : ?>
			<div class="u-columns col2-set gh-auth-grid" id="customer_login">
				<div class="u-column1 col-1 gh-auth-card">
		<?php else : ?>
			<div class="gh-auth-card gh-auth-card--solo">
		<?php endif; ?>

			<div class="gh-auth-card-head">
				<span class="gh-auth-icon"><?php gh_the_icon( 'user', 20 ); ?></span>
				<div>
					<h2><?php esc_html_e( 'Welcome back', 'gadgethub' ); ?></h2>
					<p><?php esc_html_e( 'Log in to track orders and check out faster.', 'gadgethub' ); ?></p>
				</div>
			</div>

			<form class="woocommerce-form woocommerce-form-login login gh-form" method="post" novalidate>

				<?php do_action( 'woocommerce_login_form_start' ); ?>

				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide gh-field">
					<label for="username"><?php esc_html_e( 'Username or email address', 'gadgethub' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'gadgethub' ); ?></span></label>
					<span class="gh-input-wrap"><?php gh_the_icon( 'user', 16 ); ?><input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" placeholder="<?php esc_attr_e( 'you@example.com', 'gadgethub' ); ?>"><?php // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized ?></span>
				</p>
				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide gh-field">
					<label for="password"><?php esc_html_e( 'Password', 'gadgethub' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'gadgethub' ); ?></span></label>
					<span class="gh-input-wrap"><?php gh_the_icon( 'lock', 16 ); ?><input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" placeholder="<?php esc_attr_e( 'Your password', 'gadgethub' ); ?>"></span>
				</p>

				<?php do_action( 'woocommerce_login_form' ); ?>

				<div class="gh-form-row gh-form-row--between">
					<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme gh-checkbox">
						<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever"> <span><?php esc_html_e( 'Remember me', 'gadgethub' ); ?></span>
					</label>
					<a class="gh-lost-password" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'gadgethub' ); ?></a>
				</div>

				<p class="form-row gh-form-actions">
					<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
					<button type="submit" class="woocommerce-button button woocommerce-form-login__submit btn btn--violet btn--block<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="login" value="<?php esc_attr_e( 'Log in', 'gadgethub' ); ?>"><?php esc_html_e( 'Log in', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 16 ); ?></button>
				</p>

				<?php do_action( 'woocommerce_login_form_end' ); ?>

			</form>

		<?php if ( $gh_registration ) : ?>
				</div>

				<div class="u-column2 col-2 gh-auth-card gh-auth-card--register">
					<div class="gh-auth-card-head">
						<span class="gh-auth-icon"><?php gh_the_icon( 'sparkles', 20 ); ?></span>
						<div>
							<h2><?php esc_html_e( 'Create an account', 'gadgethub' ); ?></h2>
							<p><?php esc_html_e( 'Join GadgetHub and keep every order in one place.', 'gadgethub' ); ?></p>
						</div>
					</div>

					<form method="post" class="woocommerce-form woocommerce-form-register register gh-form" <?php do_action( 'woocommerce_register_form_tag' ); ?>>

						<?php do_action( 'woocommerce_register_form_start' ); ?>

						<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
							<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide gh-field">
								<label for="reg_username"><?php esc_html_e( 'Username', 'gadgethub' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'gadgethub' ); ?></span></label>
								<span class="gh-input-wrap"><?php gh_the_icon( 'user', 16 ); ?><input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required aria-required="true" placeholder="<?php esc_attr_e( 'Choose a username', 'gadgethub' ); ?>"><?php // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized ?></span>
							</p>
						<?php endif; ?>

						<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide gh-field">
							<label for="reg_email"><?php esc_html_e( 'Email address', 'gadgethub' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'gadgethub' ); ?></span></label>
							<span class="gh-input-wrap"><?php gh_the_icon( 'mail', 16 ); ?><input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required aria-required="true" placeholder="<?php esc_attr_e( 'you@example.com', 'gadgethub' ); ?>"><?php // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized ?></span>
						</p>

						<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
							<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide gh-field">
								<label for="reg_password"><?php esc_html_e( 'Password', 'gadgethub' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'gadgethub' ); ?></span></label>
								<span class="gh-input-wrap"><?php gh_the_icon( 'lock', 16 ); ?><input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" required aria-required="true" placeholder="<?php esc_attr_e( 'Create a strong password', 'gadgethub' ); ?>"></span>
							</p>
						<?php else : ?>
							<p class="gh-form-hint"><?php gh_the_icon( 'mail', 15 ); ?><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'gadgethub' ); ?></p>
						<?php endif; ?>

						<?php do_action( 'woocommerce_register_form' ); ?>

						<p class="gh-form-hint"><?php esc_html_e( 'By creating an account you agree to our terms and privacy policy.', 'gadgethub' ); ?></p>

						<p class="woocommerce-form-row form-row gh-form-actions">
							<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
							<button type="submit" class="woocommerce-Button woocommerce-button button btn btn--ink btn--block<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?> woocommerce-form-register__submit" name="register" value="<?php esc_attr_e( 'Register', 'gadgethub' ); ?>"><?php esc_html_e( 'Create my account', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 16 ); ?></button>
						</p>

						<?php do_action( 'woocommerce_register_form_end' ); ?>

					</form>
				</div>
			</div>
		<?php else : ?>
			<p class="gh-auth-register-note"><?php esc_html_e( 'New to GadgetHub? Registration is currently closed — but you can still check out as a guest.', 'gadgethub' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
