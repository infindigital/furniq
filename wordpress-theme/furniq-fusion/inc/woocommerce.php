<?php
/**
 * WooCommerce: product grids, shop loop and single product details in the
 * markup of the design.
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
	echo '<ul class="products home-grid">';
	while ( $q->have_posts() ) {
		$q->the_post();
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul>';
	wp_reset_postdata();
	wc_reset_loop();
}

/**
 * Shop / category / tag product loop .
 */
function furniq_archive_products() {
	if ( ! function_exists( 'woocommerce_product_loop' ) ) {
		return;
	}
	echo '<div class="woocommerce">';
	woocommerce_output_all_notices();
	if ( woocommerce_product_loop() ) {
		woocommerce_result_count();
		woocommerce_catalog_ordering();
		echo '<ul class="products">';
		if ( wc_get_loop_prop( 'total' ) ) {
			while ( have_posts() ) {
				the_post();
				do_action( 'woocommerce_shop_loop' );
				wc_get_template_part( 'content', 'product' );
			}
		}
		echo '</ul>' . "\n";
		woocommerce_pagination();
	} else {
		do_action( 'woocommerce_no_products_found' );
	}
	echo '</div>';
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
	$title = furniq_mod( 'archive_title' );
	return $title ? $title : __( 'Shop', 'furniq-fusion' );
}

/**
 * Data the saved / enquiry lists keep about a product.
 *
 * @param WC_Product $product Product.
 * @return string JSON for an HTML attribute.
 */
function furniq_product_data( $product ) {
	$img = $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '';
	return esc_attr(
		wp_json_encode(
			array(
				'id'   => (string) $product->get_id(),
				'name' => html_entity_decode( $product->get_name(), ENT_QUOTES ),
				'url'  => $product->get_permalink(),
				'img'  => $img ? $img : '',
			)
		)
	);
}

/**
 * Category a product is listed under: one of the menu categories when possible.
 *
 * @param int $product_id Product id.
 * @return array( url, label )
 */
function furniq_product_category( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	$terms = $terms && ! is_wp_error( $terms ) ? $terms : array();
	$by    = array();
	foreach ( $terms as $t ) {
		$by[ $t->slug ] = $t;
	}
	$menu = furniq_data( 'categories' );
	if ( isset( $by['chair'] ) && false !== stripos( get_the_title( $product_id ), 'chair' ) ) {
		$menu = array( 'chair' => $menu['chair'] ) + $menu;
	}
	foreach ( $menu as $slug => $label ) {
		if ( isset( $by[ $slug ] ) ) {
			return array( get_term_link( $by[ $slug ] ), $label );
		}
	}
	foreach ( $terms as $t ) {
		if ( 'uncategorized' !== $t->slug ) {
			return array( get_term_link( $t ), $t->name );
		}
	}
	return array( '', '' );
}

/**
 * Category filter links above the shop grid.
 */
function furniq_category_chips() {
	$links = furniq_category_links();
	if ( $links ) {
		// phpcs:ignore WordPress.Security.EscapeOutput -- escaped in furniq_category_links().
		echo '<ul class="chips"><li><a href="' . esc_url( furniq_shop_url() ) . '"' . ( is_shop() && ! is_search() ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'All', 'furniq-fusion' ) . '</a></li>' . $links . '</ul>';
	}
}

/**
 * Category link next to "Shop" on product pages.
 */
function furniq_product_crumb() {
	list( $url, $label ) = furniq_product_category( get_the_ID() );
	if ( $url && ! is_wp_error( $url ) ) {
		echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
	}
}

/**
 * Short description (falls back to the full description when empty).
 */
function furniq_product_short_description() {
	global $post;
	$short = apply_filters( 'woocommerce_short_description', $post->post_excerpt );
	echo $short ? $short : apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content.
}

/**
 * Full description, when it says something the short one does not.
 */
function furniq_product_description() {
	global $post;
	$same = trim( wp_strip_all_tags( $post->post_excerpt ) ) === trim( wp_strip_all_tags( $post->post_content ) );
	if ( ! $post->post_excerpt || ! trim( $post->post_content ) || $same ) {
		return;
	}
	// phpcs:ignore WordPress.Security.EscapeOutput -- filtered post content.
	echo '<section class="wrap band descr"><h2>' . esc_html__( 'About this piece', 'furniq-fusion' ) . '</h2><div class="rich">' . apply_filters( 'the_content', $post->post_content ) . '</div></section>';
}

/**
 * Quantity and "Add to cart", only for products with a price.
 */
function furniq_product_cart() {
	global $product;
	if ( $product && ( $product->is_purchasable() || $product->is_type( array( 'variable', 'grouped', 'external' ) ) ) ) {
		woocommerce_template_single_add_to_cart();
	}
}

/**
 * Save button on product pages.
 */
function furniq_product_save() {
	global $product;
	// phpcs:ignore WordPress.Security.EscapeOutput -- escaped in furniq_product_data(), theme icon.
	echo '<span data-product="' . furniq_product_data( $product ) . '"><button class="btn line save-btn" type="button" data-toggle="saved" aria-pressed="false">' . furniq_icon( 'heart' ) . esc_html__( 'Save', 'furniq-fusion' ) . '</button></span>';
}

/**
 * SKU, categories and tags.
 */
function furniq_product_meta() {
	global $product;
	if ( ! $product ) {
		return;
	}
	do_action( 'woocommerce_product_meta_start' );
	echo '<dl class="meta">';
	if ( wc_product_sku_enabled() && $product->get_sku() ) {
		echo '<dt>' . esc_html__( 'SKU', 'furniq-fusion' ) . '</dt><dd>' . esc_html( $product->get_sku() ) . '</dd>';
	}
	foreach ( array( 'product_cat' => __( 'Categories', 'furniq-fusion' ), 'product_tag' => __( 'Tags', 'furniq-fusion' ) ) as $tax => $label ) {
		$terms = get_the_term_list( $product->get_id(), $tax, '', ', ' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			echo '<dt>' . esc_html( $label ) . '</dt><dd>' . wp_kses_post( $terms ) . '</dd>';
		}
	}
	echo '</dl>';
	do_action( 'woocommerce_product_meta_end' );
}

/**
 * Four products of the same category.
 */
function furniq_related_products() {
	global $product;
	$ids = wc_get_related_products( $product->get_id(), 4 );
	if ( ! $ids ) {
		return;
	}
	echo '<section class="wrap band"><div class="head"><h2>' . esc_html__( 'You may also like', 'furniq-fusion' ) . '</h2><i aria-hidden="true"></i></div><ul class="products">';
	foreach ( $ids as $id ) {
		$GLOBALS['post'] = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		setup_postdata( $GLOBALS['post'] );
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul></section>';
	wp_reset_postdata();
}

/**
 * Link to the cart inside the enquiry list, when something is in it.
 */
function furniq_cart_link() {
	if ( function_exists( 'WC' ) && WC()->cart && WC()->cart->get_cart_contents_count() ) {
		/* translators: %d: number of items */
		echo '<a class="btn line wide" href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html( sprintf( __( 'View cart (%d)', 'furniq-fusion' ), WC()->cart->get_cart_contents_count() ) ) . '</a>';
	}
}
