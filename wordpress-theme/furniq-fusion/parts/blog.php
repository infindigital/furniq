<?php
/**
 * Blog page. Texts: Appearance → Customize → Furniq: Blog page.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

furniq_page_head( furniq_mod( 'blog_325c92ab' ), furniq_mod( 'blog_intro' ), 'blog_head_photo' );
?>
<section class="wrap section">
	<div class="section-head"><h2><?php furniq_e( 'blog_2dc8027d' ); ?></h2></div>
	<?php furniq_posts_grid(); ?>
</section>
