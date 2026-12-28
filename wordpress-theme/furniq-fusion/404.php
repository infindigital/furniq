<?php
/**
 * Page not found.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'parts/content-wrap-start' );
?>
<div class="entry">
	<p class="lead"><?php esc_html_e( 'The page you are looking for does not exist. Try the shop or the search below.', 'furniq-fusion' ); ?></p>
	<?php get_search_form(); ?>
	<a class="btn gold" href="<?php echo esc_url( furniq_shop_url() ); ?>"><?php esc_html_e( 'Go to the shop', 'furniq-fusion' ); ?></a>
</div>
<?php
get_template_part( 'parts/content-wrap-end' );
get_footer();
