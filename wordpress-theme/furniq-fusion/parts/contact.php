<?php
/**
 * Contact page. Texts: Appearance → Customize → Furniq: Contact page.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

$furniq_address = furniq_mod( 'contact_cb5b13c' );
furniq_page_head( furniq_mod( 'contact_44fc511' ), furniq_mod( 'contact_intro' ), 'contact_head_photo' );
?>
<div class="contact wrap">
	<dl class="contact-list">
		<div><dt><?php furniq_e( 'contact_fffaaba' ); ?></dt><dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', furniq_mod( 'phone' ) ) ); ?>"><?php furniq_e( 'phone' ); ?></a></dd></div>
		<div><dt><?php esc_html_e( 'WhatsApp', 'furniq-fusion' ); ?></dt><dd><a href="<?php echo esc_url( furniq_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Start a chat', 'furniq-fusion' ); ?></a></dd></div>
		<div><dt><?php furniq_e( 'contact_b29ea9f' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( furniq_mod( 'email_footer' ) ); ?>"><?php furniq_e( 'email_footer' ); ?></a></dd></div>
		<div><dt><?php furniq_e( 'contact_6c4c1ac' ); ?></dt><dd><?php furniq_e( 'footer_c706fed' ); ?></dd></div>
		<?php if ( $furniq_address ) : ?>
			<div><dt><?php furniq_e( 'contact_0518b58' ); ?></dt><dd><?php furniq_e( 'contact_cb5b13c' ); ?></dd></div>
		<?php endif; ?>
	</dl>
	<section class="panel">
		<h2><?php furniq_e( 'contact_16d7361' ); ?></h2>
		<?php furniq_form( 'contact', array( 'name', 'email', 'phone', 'message' ) ); ?>
	</section>
</div>
<?php if ( $furniq_address ) : ?>
	<?php $furniq_place = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( array( '<br', '</p>' ), array( ', <br', ' </p>' ), $furniq_address ) ) ) ); ?>
	<iframe class="map" loading="lazy" title="<?php echo esc_attr( $furniq_place ); ?>" src="<?php echo esc_url( 'https://maps.google.com/maps?z=14&output=embed&q=' . rawurlencode( $furniq_place ) ); ?>"></iframe>
<?php endif; ?>
