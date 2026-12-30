<?php
/**
 * FAQ page. Questions: Appearance → Customize → Furniq: FAQ page.
 *
 * @package Furniq_Fusion
 */

defined( 'ABSPATH' ) || exit;

furniq_page_head( furniq_mod( 'faq_page_title' ), furniq_mod( 'faq_498bdf2e' ), 'faq_head_photo' );
?>
<div class="faq wrap">
	<div class="faq-list">
		<?php for ( $furniq_i = 1; $furniq_i <= 6; $furniq_i++ ) : ?>
			<?php if ( furniq_mod( 'faq_q' . $furniq_i ) ) : ?>
				<details<?php echo 1 === $furniq_i ? ' open' : ''; ?>>
					<summary><h2><?php furniq_e( 'faq_q' . $furniq_i ); ?></h2></summary>
					<?php furniq_e( 'faq_a' . $furniq_i ); ?>
				</details>
			<?php endif; ?>
		<?php endfor; ?>
	</div>
	<section class="panel">
		<h2><?php furniq_e( 'contact_16d7361' ); ?></h2>
		<?php furniq_form( 'contact', array( 'name', 'email', 'message' ) ); ?>
	</section>
</div>
