<?php
/**
 * Shop, product category, product tag and product search pages.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

$furniq_text = is_product_taxonomy() ? term_description() : ( is_search() ? '' : furniq_mod( 'archive_text' ) );

get_header();
do_action( 'woocommerce_before_main_content' );
furniq_page_head( furniq_archive_title(), $furniq_text );
echo '<div class="wrap shop">';
furniq_category_links();
furniq_archive_products();
echo '</div>';
do_action( 'woocommerce_after_main_content' );
get_footer();
