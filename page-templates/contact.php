<?php
/**
 * Template Name: Contact GadgetHub
 *
 * @package GadgetHub
 */

get_header();

$gh_address = gh_store_meta( 'address', "123 Innovation Avenue\nDavao City, 8000 Philippines" );
$gh_email   = gh_store_meta( 'email', get_option( 'admin_email' ) );
$gh_phone   = gh_store_meta( 'phone', '+63 917 555 0142' );
$gh_hours   = gh_store_meta( 'hours', __( 'Mon–Sat · 9:00 AM – 7:00 PM', 'gadgethub' ) );
$gh_map     = gh_store_meta( 'map_url', 'https://maps.google.com/?q=Davao+City' );

gh_page_hero( array(
	'eyebrow'  => __( 'SUPPORT & STORE', 'gadgethub' ),
	'title'    => __( 'Talk to real gadget people.', 'gadgethub' ),
	'subtitle' => __( 'Product advice, order updates, warranty claims or just a second opinion — we answer every message within one business day.', 'gadgethub' ),
) );
?>

<div class="container section contact-page">
	<div class="contact-grid">
		<div class="contact-info">
			<div class="contact-cards">
				<a class="contact-card" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $gh_phone ) ); ?>">
					<span class="contact-card-icon"><?php gh_the_icon( 'phone', 20 ); ?></span>
					<div><strong><?php esc_html_e( 'Call or text', 'gadgethub' ); ?></strong><span><?php echo esc_html( $gh_phone ); ?></span><small><?php esc_html_e( 'Fastest for delivery questions', 'gadgethub' ); ?></small></div>
					<?php gh_the_icon( 'arrow-right', 15 ); ?>
				</a>
				<a class="contact-card" href="mailto:<?php echo esc_attr( $gh_email ); ?>">
					<span class="contact-card-icon"><?php gh_the_icon( 'mail', 20 ); ?></span>
					<div><strong><?php esc_html_e( 'Email us', 'gadgethub' ); ?></strong><span><?php echo esc_html( $gh_email ); ?></span><small><?php esc_html_e( 'Replies within 1 business day', 'gadgethub' ); ?></small></div>
					<?php gh_the_icon( 'arrow-right', 15 ); ?>
				</a>
				<div class="contact-card">
					<span class="contact-card-icon"><?php gh_the_icon( 'map-pin', 20 ); ?></span>
					<div><strong><?php esc_html_e( 'Visit the store', 'gadgethub' ); ?></strong><span><?php echo nl2br( esc_html( $gh_address ) ); ?></span><small><?php echo esc_html( $gh_hours ); ?></small></div>
				</div>
			</div>

			<div class="contact-map">
				<div class="contact-map-art" aria-hidden="true">
					<span class="map-grid"></span>
					<span class="map-road map-road--a"></span>
					<span class="map-road map-road--b"></span>
					<span class="map-pin-lg"><?php gh_the_icon( 'map-pin', 28 ); ?></span>
				</div>
				<div class="contact-map-foot">
					<div><strong><?php esc_html_e( 'GadgetHub Experience Store', 'gadgethub' ); ?></strong><span><?php echo esc_html( $gh_hours ); ?></span></div>
					<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $gh_map ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get directions', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 14 ); ?></a>
				</div>
			</div>

			<div class="contact-response">
				<?php gh_the_icon( 'clock', 18 ); ?>
				<p><strong><?php esc_html_e( 'Average reply time: 3 hours.', 'gadgethub' ); ?></strong> <?php esc_html_e( 'Messages sent after 6 PM are answered the next morning.', 'gadgethub' ); ?></p>
			</div>
		</div>

		<div class="contact-form-card">
			<div class="contact-form-head">
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'SEND A MESSAGE', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'How can we help?', 'gadgethub' ); ?></h2>
				<p><?php esc_html_e( 'Include your order number if your question is about a delivery.', 'gadgethub' ); ?></p>
			</div>

			<form class="contact-form gh-form" data-gh-contact novalidate>
				<div class="gh-form-row gh-form-row--two">
					<label class="gh-field">
						<span><?php esc_html_e( 'Your name', 'gadgethub' ); ?> <em>*</em></span>
						<input type="text" name="name" required autocomplete="name" placeholder="<?php esc_attr_e( 'Maria Santos', 'gadgethub' ); ?>">
					</label>
					<label class="gh-field">
						<span><?php esc_html_e( 'Email address', 'gadgethub' ); ?> <em>*</em></span>
						<input type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'you@example.com', 'gadgethub' ); ?>">
					</label>
				</div>
				<div class="gh-form-row gh-form-row--two">
					<label class="gh-field">
						<span><?php esc_html_e( 'Phone (optional)', 'gadgethub' ); ?></span>
						<input type="tel" name="phone" autocomplete="tel" placeholder="<?php esc_attr_e( '+63 9XX XXX XXXX', 'gadgethub' ); ?>">
					</label>
					<label class="gh-field">
						<span><?php esc_html_e( 'Topic', 'gadgethub' ); ?></span>
						<select name="subject">
							<option value="Product advice"><?php esc_html_e( 'Product advice', 'gadgethub' ); ?></option>
							<option value="Order status"><?php esc_html_e( 'Order status', 'gadgethub' ); ?></option>
							<option value="Warranty claim"><?php esc_html_e( 'Warranty claim', 'gadgethub' ); ?></option>
							<option value="Returns"><?php esc_html_e( 'Returns & exchanges', 'gadgethub' ); ?></option>
							<option value="Wholesale"><?php esc_html_e( 'Wholesale & corporate', 'gadgethub' ); ?></option>
							<option value="Other"><?php esc_html_e( 'Something else', 'gadgethub' ); ?></option>
						</select>
					</label>
				</div>
				<label class="gh-field">
					<span><?php esc_html_e( 'Message', 'gadgethub' ); ?> <em>*</em></span>
					<textarea name="message" rows="6" required placeholder="<?php esc_attr_e( 'Tell us what you are trying to do, and what you have tried so far…', 'gadgethub' ); ?>"></textarea>
				</label>

				<label class="gh-honeypot" aria-hidden="true">
					<span><?php esc_html_e( 'Company website', 'gadgethub' ); ?></span>
					<input type="text" name="company_url" tabindex="-1" autocomplete="off">
				</label>

				<div class="contact-form-foot">
					<button class="btn btn--violet" type="submit"><?php esc_html_e( 'Send message', 'gadgethub' ); ?><?php gh_the_icon( 'arrow-right', 16 ); ?></button>
					<span class="form-status" role="status" aria-live="polite"></span>
				</div>
				<p class="contact-privacy"><?php gh_the_icon( 'lock', 13 ); ?><?php esc_html_e( 'We only use your details to reply to this message.', 'gadgethub' ); ?></p>
			</form>
		</div>
	</div>

	<section class="contact-faq">
		<div class="section-head">
			<div>
				<span class="eyebrow eyebrow--violet"><?php esc_html_e( 'BEFORE YOU ASK', 'gadgethub' ); ?></span>
				<h2><?php esc_html_e( 'Quick answers', 'gadgethub' ); ?></h2>
			</div>
		</div>
		<div class="contact-faq-grid">
			<details>
				<summary><?php esc_html_e( 'How fast is delivery?', 'gadgethub' ); ?><?php gh_the_icon( 'chevron-down', 16 ); ?></summary>
				<p><?php esc_html_e( 'Metro Davao orders placed before 2 PM are delivered the same day. Nationwide delivery takes 2–4 business days, with free shipping over ₱5,000.', 'gadgethub' ); ?></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'Are the products genuine and covered by warranty?', 'gadgethub' ); ?><?php gh_the_icon( 'chevron-down', 16 ); ?></summary>
				<p><?php esc_html_e( 'Yes. Every unit comes from an official Philippine distributor with a 1-year manufacturer warranty. Your invoice is your proof of purchase.', 'gadgethub' ); ?></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'Can I return or exchange an item?', 'gadgethub' ); ?><?php gh_the_icon( 'chevron-down', 16 ); ?></summary>
				<p><?php esc_html_e( 'You have 30 days from delivery for a return or exchange, provided the unit is complete and in resale condition. Defective units are replaced at no cost.', 'gadgethub' ); ?></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'Which payment methods do you accept?', 'gadgethub' ); ?><?php gh_the_icon( 'chevron-down', 16 ); ?></summary>
				<p><?php esc_html_e( 'Cash on delivery, plus Visa and Mastercard through our sandbox card gateway. The card gateway is for demonstration and never stores full card numbers.', 'gadgethub' ); ?></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'Do you offer student or bulk discounts?', 'gadgethub' ); ?><?php gh_the_icon( 'chevron-down', 16 ); ?></summary>
				<p><?php esc_html_e( 'Yes. Message us with your school ID or company details and we will prepare a quote. Bulk orders of five units or more receive tiered pricing.', 'gadgethub' ); ?></p>
			</details>
			<details>
				<summary><?php esc_html_e( 'Where can I find my invoice?', 'gadgethub' ); ?><?php gh_the_icon( 'chevron-down', 16 ); ?></summary>
				<p><?php esc_html_e( 'Log in, open My Account → Invoices, and print or save any invoice as a PDF. A copy is also emailed when your order is placed.', 'gadgethub' ); ?></p>
			</details>
		</div>
	</section>
</div>

<?php
get_footer();
