<?php
/**
 * Header menu.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sub menus use the class of the design.
 */
class Furniq_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Submenu start.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="sub">';
	}

	/**
	 * Item start.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $item   Item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 * @param int      $id     Id.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes  = (array) $item->classes;
		$has_kids = in_array( 'menu-item-has-children', $classes, true );
		$is_shop  = 0 === $depth && function_exists( 'wc_get_page_id' ) && (int) $item->object_id === (int) wc_get_page_id( 'shop' );
		$current  = in_array( 'current-menu-item', $classes, true );
		if ( $current || ( is_singular( 'post' ) && in_array( 'current_page_parent', $classes, true ) ) || ( $is_shop && in_array( furniq_context(), array( 'archive', 'product' ), true ) ) ) {
			$classes[] = 'active';
		}
		$atts = $current ? ' aria-current="page"' : '';
		if ( ! empty( $item->target ) ) {
			$atts .= ' target="' . esc_attr( $item->target ) . '" rel="noopener"';
		}
		// The Shop item lists the product categories unless it has its own sub items.
		$cats    = $is_shop && ! $has_kids ? furniq_category_links() : '';
		$output .= '<li class="' . esc_attr( implode( ' ', array_filter( $classes ) ) ) . '"><a href="' . esc_url( $item->url ) . '"' . $atts . '>'
			. esc_html( apply_filters( 'the_title', $item->title, $item->ID ) )
			. ( 0 === $depth && ( $has_kids || $cats ) ? furniq_icon( 'down' ) : '' ) . '</a>'
			. ( $cats ? '<ul class="sub">' . $cats . '</ul>' : '' );
	}
}

/**
 * Category links that exist in the shop, as list items.
 *
 * @return string
 */
function furniq_category_links() {
	$out = '';
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return $out;
	}
	$current = is_tax( 'product_cat' ) ? get_queried_object()->slug : '';
	foreach ( furniq_data( 'categories' ) as $slug => $label ) {
		$link = get_term_link( $slug, 'product_cat' );
		if ( ! is_wp_error( $link ) ) {
			$out .= '<li><a href="' . esc_url( $link ) . '"' . ( $slug === $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
		}
	}
	return $out;
}

/**
 * Print the header menu (Appearance → Menus → "Main menu (header)").
 * Without a menu, the default six links are shown.
 */
function furniq_primary_menu() {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	if ( $menu_id && wp_get_nav_menu_object( $menu_id ) && wp_get_nav_menu_items( $menu_id ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '<ul>%3$s</ul>',
				'walker'         => new Furniq_Nav_Walker(),
				'depth'          => 3,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	$ctx   = furniq_context();
	$links = array(
		array( __( 'Home', 'furniq-fusion' ), home_url( '/' ), 'home' === $ctx, '' ),
		array( __( 'Shop', 'furniq-fusion' ), furniq_shop_url(), in_array( $ctx, array( 'archive', 'product' ), true ), furniq_category_links() ),
		array( __( 'About', 'furniq-fusion' ), furniq_page_url( 'about' ), 'about' === $ctx, '' ),
		array( __( 'Blog', 'furniq-fusion' ), furniq_page_url( 'blog' ), 'blog' === $ctx, '' ),
		array( __( 'FAQ', 'furniq-fusion' ), furniq_page_url( 'faq' ), 'faq' === $ctx, '' ),
		array( __( 'Contact', 'furniq-fusion' ), furniq_page_url( 'contact' ), 'contact' === $ctx, '' ),
	);
	echo '<ul>';
	foreach ( $links as $l ) {
		// phpcs:ignore WordPress.Security.EscapeOutput -- icon and list are built and escaped above.
		echo '<li' . ( $l[2] ? ' class="active"' : '' ) . '><a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . ( $l[3] ? furniq_icon( 'down' ) : '' ) . '</a>' . ( $l[3] ? '<ul class="sub">' . $l[3] . '</ul>' : '' ) . '</li>';
	}
	echo '</ul>';
}
