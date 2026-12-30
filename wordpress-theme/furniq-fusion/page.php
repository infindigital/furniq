<?php
/**
 * Plain pages (default template), including cart, checkout and account. Pages called
 * About, FAQ or Contact can use the matching "Furniq – … design" template.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

get_header();
if ( in_array( furniq_context(), array( 'about', 'faq', 'contact', 'blog' ), true ) ) {
	get_template_part( 'parts/' . furniq_context() );
	get_footer();
	return;
}

furniq_page_head( furniq_banner_title() );
$furniq_wide = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'wrap section' ); ?>>
		<div class="<?php echo $furniq_wide ? 'shop-page' : 'prose'; ?>"><?php the_content(); ?></div>
		<?php
		wp_link_pages();
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
endwhile;
get_footer();
