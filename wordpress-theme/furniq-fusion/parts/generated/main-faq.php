<main id="content">
<section class="wrap page-top faq">
  <div><h1><?php furniq_e( 'faq_title' ); ?></h1><p class="lead"><?php furniq_e( 'faq_text' ); ?></p><a class="btn line" href="<?php echo esc_url( furniq_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php furniq_e( 'faq_btn' ); ?></a></div>
  <div class="qa">
    <details open><summary><?php furniq_e( 'faq_q1' ); ?></summary><p><?php furniq_e( 'faq_a1' ); ?></p></details>
    <details><summary><?php furniq_e( 'faq_q2' ); ?></summary><p><?php furniq_e( 'faq_a2' ); ?></p></details>
    <details><summary><?php furniq_e( 'faq_q3' ); ?></summary><p><?php furniq_e( 'faq_a3' ); ?></p></details>
    <details><summary><?php furniq_e( 'faq_q4' ); ?></summary><p><?php furniq_e( 'faq_a4' ); ?></p></details>
  </div>
</section>
<section class="wrap band">
  <div class="contact">
    <div class="contact-info"><img src="<?php furniq_e( 'contact_image' ); ?>" width="900" height="1023" alt="" loading="lazy">
      <dl><?php furniq_address(); ?>
        <div><dt>Telephone</dt><dd><a href="tel:<?php echo esc_attr( furniq_phone_href() ); ?>"><?php furniq_e( 'phone' ); ?></a></dd></div>
        <div><dt>Email us</dt><dd><a href="mailto:<?php furniq_e( 'email_footer' ); ?>"><?php furniq_e( 'email_footer' ); ?></a></dd></div>
        <div><dt>Working hours</dt><dd><?php furniq_e( 'hours' ); ?></dd></div>
      </dl></div>
    <form class="form" data-form="contact">
      <h2><?php furniq_e( 'contact_form_title' ); ?></h2>
      <label>Name<input name="form_fields[name]" autocomplete="name"></label>
      <label>Email<input type="email" name="form_fields[email]" autocomplete="email" required></label>
      <label>Message<textarea name="form_fields[message]" rows="5"></textarea></label>
      <button class="btn gold" type="submit"><?php esc_html_e( 'Send', 'furniq-fusion' ); ?></button>
      <p class="form-note" role="status"></p>
    </form>
  </div>
</section>

</main>
