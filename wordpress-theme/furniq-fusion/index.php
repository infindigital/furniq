<?php
/**
 * Post categories, tags, dates, authors and post search results.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

get_header();
furniq_page_head( furniq_banner_title() );
echo '<section class="wrap section">';
furniq_posts_grid();
echo '</section>';
get_footer();
