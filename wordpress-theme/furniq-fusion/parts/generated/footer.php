<footer class="site-footer">
  <div class="wrap foot-grid">
    <div class="foot-brand">
      <a href="<?php echo esc_url( furniq_resolve_link( 'home' ) ); ?>"><img src="<?php echo esc_url( furniq_logo_url() ); ?>" width="287" height="82" alt="Furniq Fusion Furniture" loading="lazy"></a>
      <p><?php furniq_e( 'footer_tagline' ); ?></p>
      <?php furniq_social(); ?>
    </div>
    <div><h2><?php furniq_e( 'footer_links_title' ); ?></h2>
      <ul><li><a href="<?php echo esc_url( furniq_resolve_link( 'home' ) ); ?>">Home</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'page:about' ) ); ?>">About us</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'shop' ) ); ?>">Shop</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'page:blog' ) ); ?>">Blog</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'page:faq' ) ); ?>">FAQ</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'page:contact' ) ); ?>">Contact</a></li></ul></div>
    <div><h2><?php furniq_e( 'footer_cats_title' ); ?></h2>
      <ul class="two"><li><a href="<?php echo esc_url( furniq_resolve_link( 'term:product_cat:sofa' ) ); ?>">Sofas</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'term:product_cat:dining-table' ) ); ?>">Dining tables</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'term:product_cat:cot' ) ); ?>">Cots</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'term:product_cat:wardrobe' ) ); ?>">Wardrobes</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'term:product_cat:chair' ) ); ?>">Chairs</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'term:product_cat:fusion' ) ); ?>">Fusion</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'term:product_cat:glass-work' ) ); ?>">Glass work</a></li><li><a href="<?php echo esc_url( furniq_resolve_link( 'term:product_cat:blinds-and-curtains' ) ); ?>">Blinds &amp; curtains</a></li></ul></div>
    <div><h2><?php furniq_e( 'footer_help_title' ); ?></h2>
      <p class="foot-phone"><a href="tel:<?php echo esc_attr( furniq_phone_href() ); ?>"><?php furniq_e( 'phone' ); ?></a></p>
      <p><a href="mailto:<?php furniq_e( 'email_footer' ); ?>"><?php furniq_e( 'email_footer' ); ?></a></p>
      <p class="muted"><?php furniq_e( 'hours' ); ?></p></div>
  </div>
  <div class="wrap foot-end"><p><?php furniq_e( 'footer_copyright' ); ?></p><img src="<?php echo FURNIQ_A; ?>/img/pay.png" width="298" height="25" alt="Visa, Mastercard, PayPal, Skrill, Maestro and Visa Electron" loading="lazy"></div>
</footer>
<a class="wa-float" href="<?php echo esc_url( furniq_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.2-4A8 8 0 1 1 8.2 19L4 20Z"/><path d="M9 8.500c-.5 3 3 6.5 6.5 6.500l.8-1.7-2-1.1-1 .9c-1.2-.5-2-1.3-2.5-2.500l.9-1-1.1-2L9 8.500Z" fill="currentColor" stroke="none"/></svg></a>

<dialog class="drawer" id="list" aria-labelledby="list-title">
  <div class="drawer-head"><h2 id="list-title">Saved pieces</h2><button type="button" class="tool" data-close aria-label="Close"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button></div>
  <ul class="drawer-list"></ul>
  <p class="drawer-empty"></p>
  <div class="drawer-foot"><?php furniq_cart_link(); ?><button class="btn gold wide" type="button" data-enquire-list>Enquire about these</button><a class="btn line wide" data-wa-list href="#" target="_blank" rel="noopener">Ask on WhatsApp</a></div>
</dialog>

<dialog class="modal" id="enquire" aria-labelledby="enquire-title">
  <button type="button" class="tool modal-x" data-close aria-label="Close"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
  <h2 id="enquire-title"><?php furniq_e( 'popup_title' ); ?></h2>
  <p class="muted"><?php furniq_e( 'popup_text' ); ?></p>
  <form class="form" data-form="enquiry">
    <label>Name<input name="form_fields[name]" autocomplete="name"></label>
    <label>Email<input type="email" name="form_fields[email]" autocomplete="email" required></label>
    <label>Phone<input type="tel" name="form_fields[field_4f58c1e]" autocomplete="tel"></label>
    <label>Product name<input name="form_fields[field_a0eac2e]" data-product-field></label>
    <button class="btn gold wide" type="submit"><?php esc_html_e( 'Send', 'furniq-fusion' ); ?></button>
    <p class="form-note" role="status"></p>
  </form>
</dialog>

<dialog class="search" id="search" aria-label="Search products">
  <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
    <input type="hidden" name="post_type" value="product">
    <span aria-hidden="true"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5"/></svg></span><input type="search" name="s" placeholder="Search sofas, cots, dining tables" aria-label="Search products" autocomplete="off">
    <button type="button" class="tool" data-close aria-label="Close search"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
  </form>
  <ul class="search-results" aria-live="polite"></ul>
</dialog>
