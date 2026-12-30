<?php
/**
 * Single product page.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

get_header();
do_action( 'woocommerce_before_main_content' );
while ( have_posts() ) :
	the_post();
	global $product, $post;
	if ( ! is_a( $product, 'WC_Product' ) ) {
		$product = wc_get_product( get_the_ID() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	}
	$furniq_related = wc_get_related_products( $product->get_id(), 4 );
	?>
	<div class="wrap">
		<?php woocommerce_breadcrumb( array( 'delimiter' => '<span aria-hidden="true">/</span>' ) ); ?>
		<?php woocommerce_output_all_notices(); ?>
	</div>
	<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'wrap product-page', $product ); ?>>
		<div class="product-photos"><?php woocommerce_show_product_sale_flash(); ?><?php woocommerce_show_product_images(); ?></div>
		<div class="summary">
			<h1><?php the_title(); ?></h1>
			<?php woocommerce_template_single_price(); ?>
			<div class="product-text prose"><?php furniq_product_short_description(); ?></div>
			<?php
			if ( $product->is_purchasable() ) {
				woocommerce_template_single_add_to_cart();
			}
			?>
			<div class="product-actions">
				<a class="btn" href="<?php echo esc_url( furniq_page_url( 'contact' ) ); ?>" data-enquire="<?php the_title_attribute(); ?>"><?php furniq_e( 'product_0613622_text' ); ?></a>
				<a class="btn btn-line" href="<?php echo esc_url( furniq_product_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php furniq_icon( 'chat' ); ?> <?php furniq_e( 'product_c0f3bb0_text' ); ?></a>
			</div>
			<?php furniq_product_meta(); ?>
			<?php if ( $post->post_excerpt && trim( wp_strip_all_tags( $post->post_content ) ) ) : ?>
				<div class="product-more prose"><?php the_content(); ?></div>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( $furniq_related ) : ?>
		<section class="wrap related">
			<div class="section-head"><h2><?php furniq_e( 'product_related_title' ); ?></h2></div>
			<ul class="products">
				<?php
				foreach ( $furniq_related as $furniq_id ) {
					$post = get_post( $furniq_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
					setup_postdata( $post );
					wc_get_template_part( 'content', 'product' );
				}
				wp_reset_postdata();
				?>
			</ul>
		</section>
		<?php
	endif;
endwhile;
do_action( 'woocommerce_after_main_content' );
get_footer();
