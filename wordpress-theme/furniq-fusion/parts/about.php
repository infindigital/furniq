<?php
/**
 * About page. Texts: Appearance → Customize → Furniq: About page.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

furniq_page_head( furniq_mod( 'about_54680a51' ), '', 'about_head_photo' );
?>
<section class="split wrap">
	<div class="split-text">
		<h2><?php furniq_e( 'about_3f777d0b' ); ?></h2>
		<?php furniq_e( 'about_528c4d1' ); ?>
		<dl class="stats">
			<div><dt><?php furniq_e( 'about_7a4e89ab_title' ); ?></dt><dd><?php furniq_e( 'about_7a4e89ab_number' ); ?><?php furniq_e( 'about_7a4e89ab_suffix' ); ?></dd></div>
			<div><dt><?php furniq_e( 'about_1c7338c_title' ); ?></dt><dd><?php furniq_e( 'about_1c7338c_number' ); ?><?php furniq_e( 'about_1c7338c_suffix' ); ?></dd></div>
		</dl>
		<a class="btn" href="<?php furniq_e( 'about_76b067c6_link' ); ?>"><?php furniq_e( 'about_76b067c6_text' ); ?> <?php furniq_icon( 'arrow' ); ?></a>
	</div>
	<div class="split-photo"><?php furniq_img( 'about_21f841c8_image', '', '(min-width: 800px) 50vw, 100vw' ); ?></div>
</section>

<section class="vision">
	<div class="vision-photo"><?php furniq_img( 'about_5ba9f8c8_image', '', '(min-width: 800px) 45vw, 100vw' ); ?></div>
	<div class="vision-text">
		<h2><?php furniq_e( 'about_8c071dd' ); ?></h2>
		<div class="vision-pair">
			<div><h3><?php furniq_e( 'about_2bfe6099' ); ?></h3><?php furniq_e( 'about_6ffb2618' ); ?></div>
			<div><h3><?php furniq_e( 'about_48c77175' ); ?></h3><?php furniq_e( 'about_4d4c02f8' ); ?></div>
		</div>
	</div>
</section>

<section class="gallery wrap">
	<div class="section-head">
		<h2><?php furniq_e( 'about_8670618' ); ?></h2>
		<a class="more" href="<?php furniq_e( 'about_b8797b2_link' ); ?>"><?php furniq_e( 'about_b8797b2_text' ); ?> <?php furniq_icon( 'arrow' ); ?></a>
	</div>
	<ul>
		<?php for ( $furniq_i = 1; $furniq_i <= 11; $furniq_i++ ) : ?>
			<li><?php furniq_img( 'about_ea1d361_img' . $furniq_i, '', '(min-width: 800px) 25vw, 50vw' ); ?></li>
		<?php endfor; ?>
	</ul>
</section>
