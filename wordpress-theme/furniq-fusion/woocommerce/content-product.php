<?php
/**
 * One product in a grid: photo, name, price when there is one, and an enquiry button.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

global $product;
if ( ! is_a( $product, 'WC_Product' ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'card', $product ); ?>>
	<a class="card-link" href="<?php the_permalink(); ?>">
		<span class="card-photo">
			<?php woocommerce_show_product_loop_sale_flash(); ?>
			<?php echo woocommerce_get_product_thumbnail( 'woocommerce_thumbnail', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</span>
		<span class="card-name"><?php the_title(); ?></span>
		<?php if ( $product->get_price_html() ) : ?>
			<span class="card-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		<?php endif; ?>
	</a>
	<?php /* translators: %s: product name */ ?>
	<a class="card-ask" href="<?php the_permalink(); ?>" data-enquire="<?php the_title_attribute(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Enquire about %s', 'furniq-fusion' ), the_title_attribute( array( 'echo' => false ) ) ) ); ?>"><?php furniq_icon( 'chat' ); ?></a>
	<?php
	if ( $product->is_purchasable() && $product->is_in_stock() ) {
		woocommerce_template_loop_add_to_cart();
	}
	?>
</li>
