<?php
defined('ABSPATH') || exit;

get_header();
?>

<main class="shop-page">
    <?php get_template_part('template-parts/shop-hero'); ?>

    <div class="container shop-page__inner">
        
        <?php
        /* === Catalog === */
        do_action('woocommerce_before_main_content');
        do_action('woocommerce_shop_loop_header');

        if (woocommerce_product_loop()) {
            do_action('woocommerce_before_shop_loop');
            woocommerce_product_loop_start();

            if (wc_get_loop_prop('total')) {
                while (have_posts()) {
                    the_post();
                    do_action('woocommerce_shop_loop');
                    wc_get_template_part('content', 'product');
                }
            }

            woocommerce_product_loop_end();
            do_action('woocommerce_after_shop_loop');
        } else {
            do_action('woocommerce_no_products_found');
        }

        do_action('woocommerce_after_main_content');
        do_action('woocommerce_sidebar');
				/* === END Catalog === */
        ?>
    </div> 
</main> 

<?php
get_footer();