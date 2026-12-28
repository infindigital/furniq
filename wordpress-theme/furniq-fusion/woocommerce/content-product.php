<?php
/**
 * Product card.
 *
 * @package Furniq_Fusion
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;
if ( ! is_a( $product, 'WC_Product' ) || ! $product->is_visible() ) {
	return;
}
$furniq_cat = furniq_product_category( $product->get_id() );
$furniq_buy = $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' );
$name       = $product->get_name();
// phpcs:disable WordPress.Security.EscapeOutput -- furniq_product_data() is escaped, furniq_icon() is theme markup, prices come from WooCommerce.
?>
<li class="card" data-product="<?php echo furniq_product_data( $product ); ?>">
	<div class="card-img">
		<?php if ( $product->get_image_id() ) : ?>
			<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'alt' => $name ) ); ?>
		<?php else : ?>
			<span class="noimg"><?php echo furniq_icon( 'sofa' ); ?><?php esc_html_e( 'Photo on request', 'furniq-fusion' ); ?></span>
		<?php endif; ?>
	</div>
	<button class="tool heart" type="button" data-toggle="saved" aria-pressed="false" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product */ __( 'Save %s', 'furniq-fusion' ), $name ) ); ?>"><?php echo furniq_icon( 'heart' ); ?></button>
	<div class="card-body">
		<div>
			<h3><a href="<?php the_permalink(); ?>"><?php echo esc_html( $name ); ?></a></h3>
			<p><?php echo $product->get_price_html() ? $product->get_price_html() : esc_html( $furniq_cat[1] ); ?></p>
		</div>
		<?php if ( $furniq_buy ) : ?>
			<a class="add" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" rel="nofollow" aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>"><?php echo furniq_icon( 'bag' ); ?></a>
		<?php else : ?>
			<button class="add" type="button" data-toggle="enquiry" aria-pressed="false" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product */ __( 'Add %s to enquiry list', 'furniq-fusion' ), $name ) ); ?>"><?php echo furniq_icon( 'bag' ); ?></button>
		<?php endif; ?>
	</div>
</li>
