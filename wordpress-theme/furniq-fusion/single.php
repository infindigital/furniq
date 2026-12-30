<?php
/**
 * Single blog post.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-single' ); ?>>
		<header class="wrap post-head">
			<p class="post-date"><?php echo esc_html( get_the_date() ); ?><?php if ( has_category() ) : ?> <?php esc_html_e( 'in', 'furniq-fusion' ); ?> <?php the_category( ', ' ); ?><?php endif; ?></p>
			<h1><?php the_title(); ?></h1>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="wrap post-photo"><?php the_post_thumbnail( 'full', array( 'alt' => '' ) ); ?></div>
		<?php endif; ?>
		<div class="wrap">
			<div class="prose"><?php the_content(); ?></div>
			<?php
			wp_link_pages();
			the_tags( '<p class="post-tags">' . esc_html__( 'Tags:', 'furniq-fusion' ) . ' ', ', ', '</p>' );
			the_post_navigation(
				array(
					'prev_text' => '<span>' . esc_html__( 'Previous', 'furniq-fusion' ) . '</span> %title',
					'next_text' => '<span>' . esc_html__( 'Next', 'furniq-fusion' ) . '</span> %title',
				)
			);
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</article>
	<?php
endwhile;
get_footer();
