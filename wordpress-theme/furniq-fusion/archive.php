<?php
/**
 * Post category / tag / date / author archives – same cards as the Blog page.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'parts/content-wrap-start' );
furniq_post_list();
get_template_part( 'parts/content-wrap-end' );
get_footer();
