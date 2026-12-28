<?php
/**
 * Blog post cards.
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
	<article class="post-card">
		<?php the_post_thumbnail( 'medium_large', array( 'alt' => '' ) ); ?>
		<div>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		</div>
	</article>
	<?php
}

/**
 * Cards of the current archive or search, with page links.
 */
function furniq_post_list() {
	if ( ! have_posts() ) {
		echo '<p>' . esc_html__( 'Nothing found.', 'furniq-fusion' ) . '</p>';
		return;
	}
	echo '<div class="posts">';
	while ( have_posts() ) {
		the_post();
		furniq_post_card();
	}
	echo '</div>';
	furniq_post_pages();
}

/**
 * Page links under a list of posts.
 */
function furniq_post_pages() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => '&larr;',
			'next_text' => '&rarr;',
		)
	);
}

/**
 * Posts loop used inside the Blog page design (main query on the posts page,
 * latest posts when the design is shown anywhere else).
 */
function furniq_blog_posts() {
	global $wp_query;
	$q = is_home() ? $wp_query : new WP_Query(
		array(
			'posts_per_page'      => max( 1, (int) get_theme_mod( 'furniq_blog_posts_per_page', 9 ) ),
			'ignore_sticky_posts' => true,
		)
	);
	if ( ! $q->have_posts() ) {
		?>
		<div class="empty"><div>
			<h2><?php esc_html_e( 'No posts yet', 'furniq-fusion' ); ?></h2>
			<p><?php esc_html_e( 'New posts will show here. Until then, have a look at rooms with our furniture.', 'furniq-fusion' ); ?></p>
			<a class="btn gold" href="<?php echo esc_url( home_url( '/#rooms' ) ); ?>"><?php esc_html_e( 'See our rooms', 'furniq-fusion' ); ?></a>
		</div><img src="<?php echo esc_url( FURNIQ_URI . '/assets/img/gallery-2.webp' ); ?>" width="900" height="1023" alt=""></div>
		<?php
		return;
	}
	echo '<div class="posts">';
	while ( $q->have_posts() ) {
		$q->the_post();
		furniq_post_card();
	}
	echo '</div>';
	if ( is_home() ) {
		furniq_post_pages();
	} else {
		wp_reset_postdata();
	}
}
