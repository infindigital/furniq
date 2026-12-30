<?php
/**
 * Page not found.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

get_header();
furniq_page_head( furniq_banner_title(), __( 'This page does not exist or has moved.', 'furniq-fusion' ) );
?>
<section class="wrap section">
	<a class="btn" href="<?php echo esc_url( furniq_shop_url() ); ?>"><?php esc_html_e( 'Go to the shop', 'furniq-fusion' ); ?></a>
</section>
<?php
get_footer();
