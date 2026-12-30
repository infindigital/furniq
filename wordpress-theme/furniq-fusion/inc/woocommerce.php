<?php
/**
 * WooCommerce: product grids, shop loop, category links and product details.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

// The theme draws its own wrappers, breadcrumbs and sidebar.
add_action(
	'init',
	function () {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	}
);

// 16 products per page, 4 columns, as on the original shop.
add_filter(
	'loop_shop_per_page',
	function () {
		return (int) apply_filters( 'furniq_products_per_page', 16 );
	},
	20
);
add_filter(
	'loop_shop_columns',
	function () {
		return 4;
	}
);

/**
 * Featured products grid on the home page.
 */
function furniq_home_products() {
	if ( ! function_exists( 'wc_get_template_part' ) ) {
		echo '<p class="furniq-notice">' . esc_html__( 'Install and activate WooCommerce to show products here.', 'furniq-fusion' ) . '</p>';
		return;
	}
	$source = get_theme_mod( 'furniq_home_products_source', 'featured' );
	$count  = max( 1, (int) get_theme_mod( 'furniq_home_products_count', 8 ) );
	$args   = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'orderby'             => array(
			'date' => 'DESC',
			'ID'   => 'DESC',
		),
		'tax_query'           => WC()->query->get_tax_query(), // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	if ( 'random' === $source ) {
		$args['orderby'] = 'rand';
	}
	if ( 'featured' === $source ) {
		$ids = wc_get_featured_product_ids();
		if ( $ids ) {
			$args['post__in'] = $ids;
		}
	}
	$q = new WP_Query( $args );
	if ( ! $q->have_posts() ) {
		echo '<p class="furniq-notice">' . esc_html__( 'No products yet. Add them in Products → Add New.', 'furniq-fusion' ) . '</p>';
		return;
	}
	wc_set_loop_prop( 'columns', 4 );
	wc_set_loop_prop( 'name', 'furniq_home' );
	echo '<ul class="products">';
	while ( $q->have_posts() ) {
		$q->the_post();
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul>';
	wp_reset_postdata();
	wc_reset_loop();
}

/**
 * Category links above the shop grid.
 */
function furniq_category_links() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			'orderby'    => 'count',
			'order'      => 'DESC',
		)
	);
	if ( is_wp_error( $terms ) || ! $terms ) {
		return;
	}
	$current = is_product_taxonomy() ? get_queried_object() : null;
	$active  = $current ? array_merge( array( $current->term_id ), get_ancestors( $current->term_id, $current->taxonomy ) ) : array();
	echo '<nav class="cats" aria-label="' . esc_attr__( 'Product categories', 'furniq-fusion' ) . '"><ul>';
	echo '<li><a href="' . esc_url( furniq_shop_url() ) . '"' . ( ! $current && ! is_search() ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'All', 'furniq-fusion' ) . '</a></li>';
	foreach ( $terms as $term ) {
		echo '<li><a href="' . esc_url( get_term_link( $term ) ) . '"' . ( in_array( $term->term_id, $active, true ) ? ' aria-current="page"' : '' ) . '>' . esc_html( $term->name ) . '</a></li>';
	}
	echo '</ul></nav>';
}

/**
 * Shop / category / tag product loop.
 */
function furniq_archive_products() {
	woocommerce_output_all_notices();
	if ( ! woocommerce_product_loop() ) {
		do_action( 'woocommerce_no_products_found' );
		return;
	}
	echo '<div class="shop-bar">';
	woocommerce_result_count();
	woocommerce_catalog_ordering();
	echo '</div><ul class="products">';
	while ( have_posts() ) {
		the_post();
		do_action( 'woocommerce_shop_loop' );
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul>';
	woocommerce_pagination();
}

/**
 * Heading of the shop banner: "Shop", or the category / tag name.
 *
 * @return string
 */
function furniq_archive_title() {
	if ( is_product_taxonomy() ) {
		return single_term_title( '', false );
	}
	if ( is_search() ) {
		/* translators: %s: search terms */
		return sprintf( __( 'Search results: “%s”', 'furniq-fusion' ), get_search_query() );
	}
	return furniq_mod( 'archive_title' );
}

/**
 * Short description (falls back to the full description when empty).
 */
function furniq_product_short_description() {
	global $post;
	$short = apply_filters( 'woocommerce_short_description', $post->post_excerpt );
	if ( ! $short ) {
		$short = apply_filters( 'the_content', $post->post_content );
	}
	echo '<div class="woocommerce-product-details__short-description">' . $short . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content.
}

/**
 * Categories and tags as label and value.
 */
function furniq_product_meta() {
	global $product;
	if ( ! $product ) {
		return;
	}
	echo '<div class="product_meta">';
	do_action( 'woocommerce_product_meta_start' );
	if ( wc_product_sku_enabled() && $product->get_sku() ) {
		echo '<span class="sku_wrapper detail-container"><span class="detail-label">' . esc_html__( 'SKU', 'furniq-fusion' ) . '</span> <span class="sku">' . esc_html( $product->get_sku() ) . '</span></span>';
	}
	$cats = get_the_term_list( $product->get_id(), 'product_cat', '', ', ' );
	if ( $cats && ! is_wp_error( $cats ) ) {
		echo '<span class="posted_in detail-container"><span class="detail-label">' . esc_html( _n( 'Category', 'Categories', count( $product->get_category_ids() ), 'furniq-fusion' ) ) . '</span> <span class="detail-content">' . wp_kses_post( $cats ) . '</span></span>';
	}
	$tags = get_the_term_list( $product->get_id(), 'product_tag', '', ', ' );
	if ( $tags && ! is_wp_error( $tags ) ) {
		echo '<span class="tagged_as detail-container"><span class="detail-label">' . esc_html( _n( 'Tag', 'Tags', count( $product->get_tag_ids() ), 'furniq-fusion' ) ) . '</span> <span class="detail-content">' . wp_kses_post( $tags ) . '</span></span>';
	}
	do_action( 'woocommerce_product_meta_end' );
	echo '</div>';
}

/**
 * Keep the bag count in the header up to date after "Add to cart".
 */
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$fragments['.bag-count'] = furniq_bag_count();
		return $fragments;
	}
);

/**
 * Number of items in the cart (empty when there are none).
 *
 * @return string
 */
function furniq_bag_count() {
	$n = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="bag-count"' . ( $n ? '' : ' hidden' ) . '>' . (int) $n . '</span>';
}
