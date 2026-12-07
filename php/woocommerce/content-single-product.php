<?php
/**
 * Переопределенный шаблон карточки товара WooCommerce (content-single-product.php).
 */

// Защита от прямого доступа к файлу (стандарт безопасности WordPress).
defined('ABSPATH') || exit;

// Получаем глобальный объект текущего товара для использования в функциях WooCommerce.
global $product;

// Хук перед выводом карточки товара (обычно выводит системные уведомления, например "Товар добавлен в корзину"). Никогда не удалять.
do_action('woocommerce_before_single_product');

// Проверка: если товар защищен паролем, выводим форму запроса пароля и прерываем загрузку карточки.
if (post_password_required()) {
    echo get_the_password_form();
    return;
}
?>

<!-- 
  Главный контейнер товара. 
  Функция wc_product_class() автоматически добавляет системные классы WooCommerce (для работы скриптов и стилей),
  а также наш кастомный класс 'product-single' (для стилизации по методологии БЭМ).
-->
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('product-single', $product); ?>>
    <div class="product-single__gallery">
        <?php 
        do_action('woocommerce_before_single_product_summary'); 
        ?>
    </div>

    <!-- 
      Кастомная обёртка для описания товара (правая колонка).
    -->
    <div class="product-single__summary">
        <?php 
        do_action('woocommerce_single_product_summary'); 
        ?>
    </div>

</div>

<?php 
// Нативный хук после описания товара. Обычно выводит табы (Описание, Отзывы) и блок "Похожие товары".
do_action('woocommerce_after_single_product_summary'); 

// Завершающий хук товара.
do_action('woocommerce_after_single_product'); 
?>