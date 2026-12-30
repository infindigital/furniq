<?php
/**
 * Site footer, enquiry form and search box.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

$furniq_links = array(
	array( __( 'Home', 'furniq-fusion' ), home_url( '/' ) ),
	array( __( 'About Us', 'furniq-fusion' ), furniq_page_url( 'about' ) ),
	array( __( 'Shop', 'furniq-fusion' ), furniq_shop_url() ),
	array( __( 'Blog', 'furniq-fusion' ), furniq_page_url( 'blog' ) ),
	array( __( 'FAQ', 'furniq-fusion' ), furniq_page_url( 'faq' ) ),
	array( __( 'Contact', 'furniq-fusion' ), furniq_page_url( 'contact' ) ),
);
$furniq_social = array(
	'facebook'  => 'Facebook',
	'instagram' => 'Instagram',
	'twitter'   => 'X',
	'linkedin'  => 'LinkedIn',
);
?>
</main>

<footer class="site-footer">
	<div class="wrap site-footer-grid">
		<div class="footer-brand">
			<img src="<?php echo esc_url( furniq_logo_url() ); ?>" width="287" height="82" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy">
			<p><?php furniq_e( 'footer_about' ); ?></p>
			<ul class="social">
				<?php foreach ( $furniq_social as $furniq_id => $furniq_name ) : ?>
					<?php if ( ! in_array( furniq_mod( $furniq_id ), array( '', '#' ), true ) ) : ?>
						<li><a href="<?php furniq_e( $furniq_id ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $furniq_name ); ?>"><?php furniq_icon( $furniq_id ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>
		<nav aria-labelledby="footer-links">
			<h2 id="footer-links"><?php furniq_e( 'footer_e08c67b' ); ?></h2>
			<ul>
				<?php foreach ( $furniq_links as $furniq_l ) : ?>
					<li><a href="<?php echo esc_url( $furniq_l[1] ); ?>"><?php echo esc_html( $furniq_l[0] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<nav class="footer-cats" aria-labelledby="footer-cats">
			<h2 id="footer-cats"><?php furniq_e( 'footer_c5480a1' ); ?></h2>
			<ul>
				<?php foreach ( furniq_home_categories() as $furniq_c ) : ?>
					<li><a href="<?php echo esc_url( furniq_term_url( 'product_cat', $furniq_c[3] ) ); ?>"><?php furniq_e( $furniq_c[0] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div class="footer-help">
			<h2><?php furniq_e( 'footer_340119f' ); ?></h2>
			<p class="footer-phone"><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', furniq_mod( 'phone' ) ) ); ?>"><?php furniq_e( 'phone' ); ?></a></p>
			<p><a href="mailto:<?php echo esc_attr( furniq_mod( 'email_footer' ) ); ?>"><?php furniq_e( 'email_footer' ); ?></a></p>
			<p class="footer-hours"><?php furniq_e( 'footer_c706fed' ); ?></p>
		</div>
	</div>
	<div class="wrap site-footer-end">
		<?php furniq_e( 'footer_2f38ce9' ); ?>
		<?php furniq_img( 'footer_57a436f_image', __( 'Visa, MasterCard, PayPal, Skrill, Maestro and Visa Electron', 'furniq-fusion' ) ); ?>
	</div>
</footer>

<dialog class="dialog" id="enquiry-dialog" aria-labelledby="enquiry-title">
	<button class="tool dialog-close" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'furniq-fusion' ); ?>"><?php furniq_icon( 'close' ); ?></button>
	<h2 id="enquiry-title"><?php furniq_e( 'popup_d454741' ); ?></h2>
	<p><?php furniq_e( 'popup_text' ); ?></p>
	<?php furniq_form( 'enquiry', array( 'name', 'email', 'phone', 'product' ) ); ?>
</dialog>

<dialog class="dialog dialog-search" id="search-dialog" aria-label="<?php esc_attr_e( 'Search', 'furniq-fusion' ); ?>">
	<button class="tool dialog-close" type="button" data-close aria-label="<?php esc_attr_e( 'Close', 'furniq-fusion' ); ?>"><?php furniq_icon( 'close' ); ?></button>
	<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label for="site-search"><?php esc_html_e( 'What are you looking for?', 'furniq-fusion' ); ?></label>
		<div class="search-row">
			<input id="site-search" type="search" name="s" required>
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<button class="btn" type="submit"><?php esc_html_e( 'Search', 'furniq-fusion' ); ?></button>
		</div>
	</form>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
