<?php
/**
 * Home page (Settings → Reading → "A static page" → Homepage).
 * Every text and image is editable in Appearance → Customize → Furniq: Home page.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

if ( is_home() ) {
	// "Your latest posts" is selected as the homepage: show the blog design.
	get_template_part( 'home' );
	return;
}

$furniq_promises = array(
	array( 'craft', 'home_5128d901', 'home_1b3a8dc3' ),
	array( 'chair', 'home_752628b0', 'home_117b5364' ),
	array( 'custom', 'home_33d8033', 'home_35b288f2' ),
	array( 'service', 'home_34132da5', 'home_33e51664' ),
);

get_header();
?>
<section class="hero">
	<div class="hero-photo"><?php furniq_img( 'home_hero_slide1', '', '(min-width: 800px) 66vw, 100vw', true ); ?></div>
	<div class="wrap">
		<div class="hero-text">
			<p class="overline"><?php furniq_e( 'home_8076838' ); ?></p>
			<h1><?php furniq_e( 'home_63883482' ); ?></h1>
			<div class="lead"><?php furniq_e( 'home_5a9e2438' ); ?></div>
			<p><a class="btn" href="<?php furniq_e( 'home_71b7ba56_link' ); ?>"><?php furniq_e( 'home_71b7ba56_text' ); ?> <?php furniq_icon( 'arrow' ); ?></a></p>
			<a class="hero-help" href="<?php echo esc_url( furniq_whatsapp_url() ); ?>" target="_blank" rel="noopener">
				<span class="hero-help-icon"><?php furniq_icon( 'chat' ); ?></span>
				<span><strong><?php furniq_e( 'home_help_title' ); ?></strong><?php furniq_e( 'home_help_text' ); ?></span>
			</a>
		</div>
	</div>
</section>

<section class="promises wrap">
	<h2 class="screen-reader-text"><?php furniq_e( 'home_63f3694e' ); ?></h2>
	<ul>
		<?php foreach ( $furniq_promises as $furniq_p ) : ?>
			<li>
				<?php furniq_icon( $furniq_p[0] ); ?>
				<div><h3><?php furniq_e( $furniq_p[1] ); ?></h3><?php furniq_e( $furniq_p[2] ); ?></div>
			</li>
		<?php endforeach; ?>
	</ul>
</section>

<section class="categories wrap">
	<div class="section-head">
		<h2><?php furniq_e( 'home_792e2405' ); ?></h2>
		<a class="more" href="<?php echo esc_url( furniq_shop_url() ); ?>"><?php furniq_e( 'home_57a57579_text' ); ?> <?php furniq_icon( 'arrow' ); ?></a>
	</div>
	<ul>
		<?php foreach ( furniq_home_categories() as $furniq_c ) : ?>
			<li><a class="category" href="<?php echo esc_url( furniq_term_url( 'product_cat', $furniq_c[3] ) ); ?>">
				<span class="category-photo"><?php furniq_img( $furniq_c[2], '', '(min-width: 800px) 25vw, 50vw' ); ?></span>
				<span class="category-name"><?php furniq_e( $furniq_c[0] ); ?></span>
				<span class="category-text"><?php furniq_e( $furniq_c[1] ); ?></span>
				<span class="round"><?php furniq_icon( 'arrow' ); ?></span>
			</a></li>
		<?php endforeach; ?>
	</ul>
</section>

<div class="banners">
	<section class="banner-large">
		<div class="banner-large-photo"><?php furniq_img( 'home_feature_photo', '', '(min-width: 800px) 50vw, 100vw' ); ?></div>
		<div class="banner-large-text">
			<h2><?php furniq_e( 'home_1bda9c56' ); ?></h2>
			<?php furniq_e( 'home_4492e422' ); ?>
			<a class="btn" href="<?php furniq_e( 'home_7c40df78_link' ); ?>"><?php furniq_e( 'home_7c40df78_text' ); ?> <?php furniq_icon( 'arrow' ); ?></a>
		</div>
	</section>
	<a class="banner-small" href="<?php furniq_e( 'home_dining_link' ); ?>">
		<?php furniq_img( 'home_dining_photo', '', '(min-width: 800px) 30vw, 100vw' ); ?>
		<span class="banner-small-text">
			<span class="banner-title" role="heading" aria-level="2"><?php furniq_e( 'home_dining_title' ); ?></span>
			<span><?php furniq_e( 'home_dining_text' ); ?></span>
			<span class="round"><?php furniq_icon( 'arrow' ); ?></span>
		</span>
	</a>
</div>

<section class="story">
	<div class="story-photo"><?php furniq_img( 'home_story_photo', '', '(min-width: 800px) 60vw, 100vw' ); ?></div>
	<div class="wrap">
		<div class="story-text">
			<h2><?php furniq_e( 'home_3e0e8842' ); ?></h2>
			<?php furniq_e( 'home_741c7440' ); ?>
			<a class="btn btn-light" href="<?php furniq_e( 'home_6680d706_link' ); ?>"><?php furniq_e( 'home_6680d706_text' ); ?> <?php furniq_icon( 'arrow' ); ?></a>
		</div>
		<dl class="stats">
			<div><dt><?php furniq_e( 'home_6ef6d4c4_title' ); ?></dt><dd><?php furniq_e( 'home_6ef6d4c4_number' ); ?><?php furniq_e( 'home_6ef6d4c4_suffix' ); ?></dd></div>
			<div><dt><?php furniq_e( 'home_1d845325_title' ); ?></dt><dd><?php furniq_e( 'home_1d845325_number' ); ?><?php furniq_e( 'home_1d845325_suffix' ); ?></dd></div>
		</dl>
	</div>
</section>

<div class="home-featured wrap">
	<section>
		<div class="section-head">
			<h2><?php furniq_e( 'home_4a8c0fb' ); ?></h2>
			<a class="more" href="<?php echo esc_url( furniq_shop_url() ); ?>"><?php furniq_e( 'home_products_all' ); ?> <?php furniq_icon( 'arrow' ); ?></a>
		</div>
		<?php furniq_home_products(); ?>
	</section>
	<section class="custom">
		<?php furniq_img( 'home_custom_photo', '', '(min-width: 800px) 33vw, 100vw' ); ?>
		<div class="custom-text">
			<h2><?php furniq_e( 'home_custom_title' ); ?></h2>
			<p><?php furniq_e( 'home_custom_text' ); ?></p>
			<a class="btn" href="<?php echo esc_url( furniq_page_url( 'contact' ) ); ?>" data-enquire=""><?php furniq_e( 'home_custom_btn' ); ?> <?php furniq_icon( 'arrow' ); ?></a>
		</div>
	</section>
</div>

<section class="rooms">
	<?php for ( $furniq_i = 1; $furniq_i <= 4; $furniq_i++ ) : ?>
		<div class="room"><?php furniq_img( 'home_48e57a0c_img' . $furniq_i, '', '(min-width: 800px) 25vw, 50vw' ); ?></div>
	<?php endfor; ?>
	<div class="rooms-text">
		<h2><?php furniq_e( 'home_ba10ced' ); ?></h2>
		<p><?php furniq_e( 'home_rooms_text' ); ?></p>
		<a class="more" href="<?php furniq_e( 'home_396b6982_link' ); ?>"><?php furniq_e( 'home_396b6982_text' ); ?> <?php furniq_icon( 'arrow' ); ?></a>
	</div>
</section>
<?php
get_footer();
