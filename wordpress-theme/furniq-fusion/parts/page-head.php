<?php
/**
 * Heading band of inner pages. Printed by furniq_page_head().
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

$furniq_args = wp_parse_args( $args, array( 'title' => '', 'text' => '', 'photo' => '' ) );
?>
<header class="page-head<?php echo $furniq_args['photo'] ? ' has-photo' : ''; ?>">
	<?php if ( $furniq_args['photo'] ) : ?>
		<div class="page-head-photo"><?php furniq_img( $furniq_args['photo'], '', '(min-width: 800px) 55vw, 100vw', true ); ?></div>
	<?php endif; ?>
	<div class="wrap">
		<h1><?php echo esc_html( $furniq_args['title'] ); ?></h1>
		<?php if ( $furniq_args['text'] ) : ?>
			<div class="lead"><?php echo wp_kses_post( wpautop( $furniq_args['text'] ) ); ?></div>
		<?php endif; ?>
	</div>
</header>
