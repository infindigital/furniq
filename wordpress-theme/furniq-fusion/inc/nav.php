<?php
/**
 * Header menu.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the header menu (Appearance → Menus → "Main menu (header)").
 * Without a menu, the six main pages are shown.
 */
function furniq_primary_menu() {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	if ( $menu_id && wp_get_nav_menu_items( $menu_id ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '<ul class="menu">%3$s</ul>',
				'depth'          => 2,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	$links = array(
		array( __( 'Home', 'furniq-fusion' ), home_url( '/' ), is_front_page() ),
		array( __( 'About', 'furniq-fusion' ), furniq_page_url( 'about' ), 'about' === furniq_context() ),
		array( __( 'Shop', 'furniq-fusion' ), furniq_shop_url(), 'archive' === furniq_context() ),
		array( __( 'Blog', 'furniq-fusion' ), furniq_page_url( 'blog' ), 'blog' === furniq_context() ),
		array( __( 'FAQ', 'furniq-fusion' ), furniq_page_url( 'faq' ), 'faq' === furniq_context() ),
		array( __( 'Contact', 'furniq-fusion' ), furniq_page_url( 'contact' ), 'contact' === furniq_context() ),
	);
	echo '<ul class="menu">';
	foreach ( $links as $l ) {
		echo '<li><a href="' . esc_url( $l[1] ) . '"' . ( $l[2] ? ' aria-current="page"' : '' ) . '>' . esc_html( $l[0] ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * The eight categories of the home page: field ids and product category.
 *
 * @return array[] title field, text field, photo field, category slug.
 */
function furniq_home_categories() {
	return array(
		array( 'home_d9f6a57_front_title', 'home_d9f6a57_description', 'home_cat_sofa_photo', 'sofa' ),
		array( 'home_c600074_front_title', 'home_c600074_description', 'home_cat_dining_photo', 'dining-table' ),
		array( 'home_58028dcf_front_title', 'home_58028dcf_description', 'home_cat_cot_photo', 'cot' ),
		array( 'home_4686833a_front_title', 'home_4686833a_description', 'home_cat_wardrobe_photo', 'wardrobe' ),
		array( 'home_23e92f2d_front_title', 'home_23e92f2d_description', 'home_cat_chair_photo', 'chair' ),
		array( 'home_e108168_front_title', 'home_e108168_description', 'home_cat_curtains_photo', 'blinds-and-curtains' ),
		array( 'home_58281c91_front_title', 'home_58281c91_description', 'home_cat_fusion_photo', 'fusion' ),
		array( 'home_d656e49_front_title', 'home_d656e49_description', 'home_cat_glass_photo', 'glass-work' ),
	);
}
