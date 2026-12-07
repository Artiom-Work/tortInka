<?php
defined('ABSPATH') || exit;

get_header();
?>

<main class="shop-page">
    <div class="container shop-page__inner">
        <?php
        do_action('woocommerce_before_main_content');

        while (have_posts()) {
            the_post();
            wc_get_template_part('content', 'single-product');
        }

        do_action('woocommerce_after_main_content');
        do_action('woocommerce_sidebar');
        ?>
    </div>
</main>

<?php
get_footer();