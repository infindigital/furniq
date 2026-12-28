<?php
/**
 * Fallback template.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'parts/content-wrap-start' );
furniq_post_list();
get_template_part( 'parts/content-wrap-end' );
get_footer();
