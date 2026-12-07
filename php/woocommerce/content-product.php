<?php
defined('ABSPATH') || exit;

global $product;
if (!$product || !$product->is_visible()) return;
?>
<li <?php wc_product_class('product-card coffee-bg fade-in', $product); ?>>
    <a href="<?php the_permalink(); ?>">
        <figure class="product-card__image-wrapper image-slot preloader-block">
            <?php echo woocommerce_get_product_thumbnail(); ?>
        </figure>

        <h2 class="product-card__heading h4"><?php the_title(); ?></h2>
				
				<div class="product-card__summary">
						<?php echo wp_kses_post( $product->get_short_description() ); ?>
				</div>

        <div class="product-card__price"><?php echo $product->get_price_html(); ?></div>
    </a>

    <button type="button" class="product-card__button preloader-block preloader-block--xs"
        data-open-modal="callBackModal"
        data-product-name="<?php echo esc_attr(get_the_title()); ?>">
        Заказать
    </button>
</li>