<?php
/**
 * Styles and scripts.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'furniq', FURNIQ_URI . '/assets/css/theme.css', array(), FURNIQ_VERSION );
		wp_enqueue_script(
			'furniq',
			FURNIQ_URI . '/assets/js/theme.js',
			array(),
			FURNIQ_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	},
	20
);

// Fonts used on the first screen.
add_action(
	'wp_head',
	function () {
		foreach ( array( 'newsreader', 'dmsans' ) as $font ) {
			echo '<link rel="preload" href="' . esc_url( FURNIQ_URI . '/assets/fonts/' . $font . '-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
	},
	2
);

// The layout of shop pages is in theme.css; WooCommerce's column rules are not needed.
add_filter(
	'woocommerce_enqueue_styles',
	function ( $styles ) {
		unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
		return $styles;
	}
);
