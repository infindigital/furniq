<?php
/**
 * Stylesheet, script and the settings the script needs.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'furniq', FURNIQ_URI . '/assets/css/site.css', array(), FURNIQ_VERSION );
		wp_enqueue_script( 'furniq', FURNIQ_URI . '/assets/js/site.js', array(), FURNIQ_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_add_inline_script(
			'furniq',
			'window.FURNIQ=' . wp_json_encode(
				array(
					'wa'    => preg_replace( '/\D+/', '', furniq_mod( 'whatsapp_number' ) ),
					'hello' => furniq_mod( 'whatsapp_message' ),
					'ajax'  => admin_url( 'admin-ajax.php' ),
				)
			) . ';',
			'before'
		);
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	},
	20
);

// The design has its own WooCommerce styles, cart and checkout keep the default ones.
add_filter(
	'woocommerce_enqueue_styles',
	function ( $styles ) {
		return ( is_cart() || is_checkout() || is_account_page() ) ? $styles : array();
	}
);
