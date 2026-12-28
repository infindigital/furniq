<main id="content">
<div class="wrap crumbs"><a href="<?php echo esc_url( furniq_resolve_link( 'shop' ) ); ?>">Shop</a><?php furniq_product_crumb(); ?></div>
<section class="wrap product">
  <div class="product-media"><?php woocommerce_show_product_images(); ?></div>
  <div class="product-info">
    <h1><?php the_title(); ?></h1>
    <?php woocommerce_template_single_price(); ?>
    <div class="rich"><?php furniq_product_short_description(); ?></div>
    <?php furniq_product_cart(); ?>
    <div class="btns"><button class="btn gold" type="button" data-enquire="<?php the_title_attribute(); ?>"><?php furniq_e( 'product_enquire_text' ); ?></button><a class="btn line" href="<?php echo esc_url( furniq_product_whatsapp_url() ); ?>" target="_blank" rel="noopener"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20l1.2-4A8 8 0 1 1 8.2 19L4 20Z"/><path d="M9 8.500c-.5 3 3 6.5 6.5 6.500l.8-1.7-2-1.1-1 .9c-1.2-.5-2-1.3-2.5-2.500l.9-1-1.1-2L9 8.500Z" fill="currentColor" stroke="none"/></svg><?php furniq_e( 'product_whatsapp_text' ); ?></a><?php furniq_product_save(); ?></div>
    <?php furniq_product_meta(); ?>
  </div>
</section>
<?php furniq_product_description(); ?>
<?php furniq_related_products(); ?>
</main>
