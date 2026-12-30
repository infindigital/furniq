<?php
/**
 * Site header.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

$furniq_wa   = furniq_whatsapp_url();
$furniq_shop = class_exists( 'WooCommerce' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'furniq-fusion' ); ?></a>

<header class="site-header">
	<div class="wrap site-header-row">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( furniq_logo_url() ); ?>" width="287" height="82" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"></a>

		<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main menu', 'furniq-fusion' ); ?>">
			<?php furniq_primary_menu(); ?>
			<a class="btn site-nav-wa" href="<?php echo esc_url( $furniq_wa ); ?>" target="_blank" rel="noopener"><?php furniq_e( 'header_3a987311_text' ); ?></a>
		</nav>

		<div class="site-tools">
			<button class="tool" type="button" data-open="search-dialog" aria-label="<?php esc_attr_e( 'Search', 'furniq-fusion' ); ?>"><?php furniq_icon( 'search' ); ?></button>
			<?php if ( $furniq_shop ) : ?>
				<a class="tool" href="<?php echo esc_url( furniq_wc_url( 'cart' ) ); ?>" aria-label="<?php esc_attr_e( 'Shopping bag', 'furniq-fusion' ); ?>"><?php furniq_icon( 'bag' ); ?><?php echo furniq_bag_count(); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
			<a class="btn btn-small tool-wa" href="<?php echo esc_url( $furniq_wa ); ?>" target="_blank" rel="noopener"><?php furniq_e( 'header_3a987311_text' ); ?></a>
			<button class="tool tool-menu" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?php esc_attr_e( 'Menu', 'furniq-fusion' ); ?>"><?php furniq_icon( 'menu' ); ?><?php furniq_icon( 'close' ); ?></button>
		</div>
	</div>
</header>

<main id="content" tabindex="-1">
