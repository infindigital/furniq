<a class="skip" href="#content">Skip to content</a>
<header class="site-header" id="top">
  <div class="wrap bar">
    <a class="logo" href="<?php echo esc_url( furniq_resolve_link( 'home' ) ); ?>" aria-label="Furniq Fusion home"><img src="<?php echo esc_url( furniq_logo_url() ); ?>" width="287" height="82" alt="Furniq Fusion Furniture"></a>
    <nav class="nav" id="nav" aria-label="Main">
      <?php furniq_primary_menu(); ?>
      <div class="nav-extra"><a class="btn gold" href="<?php echo esc_url( furniq_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php furniq_e( 'header_whatsapp_text' ); ?></a><a href="tel:<?php echo esc_attr( furniq_phone_href() ); ?>"><?php furniq_e( 'phone' ); ?></a></div>
    </nav>
    <div class="tools">
      <button class="tool" type="button" data-open="search" aria-label="Search products"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5"/></svg></button>
      <button class="tool" type="button" data-open="saved" aria-label="Saved pieces"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.5C5 15.6 3 12.3 3 8.900A4.7 4.7 0 0 1 12 7a4.7 4.7 0 0 1 9 1.900c0 3.4-2 6.7-9 11.600Z"/></svg><span class="count" data-count="saved" hidden></span></button>
      <button class="tool" type="button" data-open="enquiry" aria-label="Enquiry list"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l1 12.500H4L5 8Z"/><path d="M8.5 10.500V7a3.5 3.5 0 0 1 7 0v3.5"/></svg><span class="count" data-count="enquiry" hidden></span></button>
      <button class="tool burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nav"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    </div>
  </div>
</header>
