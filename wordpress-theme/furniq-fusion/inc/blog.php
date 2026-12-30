<?php
/**
 * Blog post cards and lists.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Blog page posts per page (Customizer → Furniq: Blog page).
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_home() ) {
			$q->set( 'posts_per_page', max( 1, (int) get_theme_mod( 'furniq_blog_posts_per_page', 9 ) ) );
		}
	}
);

/**
 * One post card.
 */
function furniq_post_card() {
	?>
	<li class="post-card">
		<?php if ( has_post_thumbnail() ) : ?>
			<a class="post-card-photo" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?></a>
		<?php endif; ?>
		<p class="post-date"><?php echo esc_html( get_the_date() ); ?></p>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
	</li>
	<?php
}

/**
 * A grid of posts with page numbers: the main query, or the newest posts when the
 * Blog design is shown on a normal page.
 */
function furniq_posts_grid() {
	global $wp_query;
	$main = ! is_page();
	$q    = $main ? $wp_query : new WP_Query(
		array(
			'posts_per_page'      => max( 1, (int) get_theme_mod( 'furniq_blog_posts_per_page', 9 ) ),
			'ignore_sticky_posts' => true,
		)
	);
	if ( ! $q->have_posts() ) {
		echo '<p class="empty">' . esc_html( is_search() ? __( 'Nothing matched your search. Try another word.', 'furniq-fusion' ) : __( 'No posts yet. Please check back soon.', 'furniq-fusion' ) ) . '</p>';
		return;
	}
	echo '<ul class="posts">';
	while ( $q->have_posts() ) {
		$q->the_post();
		furniq_post_card();
	}
	echo '</ul>';
	if ( $main ) {
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Previous', 'furniq-fusion' ),
				'next_text' => __( 'Next', 'furniq-fusion' ),
			)
		);
	} else {
		wp_reset_postdata();
	}
}
