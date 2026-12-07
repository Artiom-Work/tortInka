<?php
/*  класс для отключение скролла */
add_action('wp_head', 'tortinka_lock_scroll_early', 0); 

function tortinka_lock_scroll_early() {
    ?>
    <script>document.documentElement.classList.add('is-loading');</script>
    <?php
}

/* Стили для прелоудера */
add_action('wp_head', 'tortinka_preloader_critical_css', 1);

function tortinka_preloader_critical_css() {
	    $logo_url = get_theme_mod( 'preloader_logo', get_template_directory_uri() . '/assets/images/preloader/logo-tortInka-dark-pink.svg' );
    ?>
    <style id="preloader-critical-css">
			/* ===  Preloader styles === */
			html.is-loading,
			html.is-loading body {
				overflow: hidden;
				height: 100%;
			}
			body.woocommerce-page svg.loader__trace-svg {
				top: -0.25rem !important;
			}
			body.woocommerce-page .preloader svg.loader__trace-svg,
			body.woocommerce-page .preloader .loader__sheen {
				top: -2.25rem !important;
			}

			.woocommerce .loader::before {
				display: none !important;
			}

			.preloader {
				display: flex;
				align-items: center;
				justify-content: center;
				position: absolute;
				z-index: 10;
				width: 100%;
				height: 100vh;
				background-color: #0e0c0c;
				opacity: 1;
				transition-duration: 1s;
			}
			.preloader.is-hidden {
				animation: hide-preloader 1.5s ease-out;
			}
			.preloader__backdrop {
				position: absolute;
				overflow: hidden;
				width: 100%;
				height: 100%;
				left: 50%;
				top: 50%;
				translate: -50% -50%;
				border-radius: 50%;
				background: radial-gradient(circle, rgba(116, 6, 47, 0.75) 0%, rgba(116, 6, 47, 0.01) 30%, transparent 100%);
				filter: blur(30px);
				pointer-events: none;
			}

			.preloader-block {
				position: relative;
				display: inline-block;
			}
			.preloader-block[aria-busy=true] span {
				visibility: hidden;
			}

			.preloader-block--xs .loader--sm {
				width: 2.375rem;
				height: 1.875rem;
			}

			.preloader-block--xs .loader__trace-svg--sm {
				top: -0.125rem;
			}
			
			.loader {
				position: relative;
				display: inline-flex;
			}

			.loader--full {
				background-color: transparent;
				width: 16.25rem;
				height: 14.5625rem;
			}

			.loader--sm {
				width: 3.5rem;
				height: 3.125rem;
				position: absolute;
				top: 50%;
				left: 50%;
				transform: translate(-50%, -50%);
			}

			.loader__art {
				position: absolute;
				inset: 0;
				width: 100%;
				height: 100%;
				object-fit: contain;
			}

			.loader__trace {
				fill: none;
				stroke-linecap: round;
				stroke-dasharray: 0.0001 1;
				stroke-dashoffset: 1;
				animation: loader-trace 2.6s cubic-bezier(0.22, 1, 0.36, 1) infinite;
			}

			.loader__trace-svg {
				position: absolute;
				top: -1.25rem !important;
				left: 0.25rem;
				right: -0.25rem;
				bottom: 0;
				width: 100%;
				height: 130%;
				overflow: visible;
				pointer-events: none;
			}

			.loader__trace-svg--sm {
				top: -0.3125rem !important;
				left: 0;
			}

			.loader__trace--halo {
				stroke-width: 30;
				filter: blur(0.4375rem);
				opacity: 0.5;
			}

			.loader__trace--core {
				stroke-width: 6;
				filter: blur(0.0625rem) drop-shadow(0 0 0.375rem rgba(255, 255, 255, 0.9));
				opacity: 1;
			}

			.loader__sheen {
				position: absolute;
				inset: 0;
				pointer-events: none;
				mix-blend-mode: overlay;
				mask-image: url("<?php echo esc_url( $logo_url ); ?>");
				mask-repeat: no-repeat;
				mask-position: center;
				mask-size: contain;
				-webkit-mask-image: url("<?php echo esc_url( $logo_url ); ?>");
				-webkit-mask-repeat: no-repeat;
				-webkit-mask-position: center;
				-webkit-mask-size: contain;
				background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.9) 50%, transparent 100%);
				background-size: 40% 100%;
				background-repeat: no-repeat;
				background-position: -40% 0;
				animation: loader-sheen 2.8s ease-in infinite;
			}

			@keyframes loader-trace {
							0% {
								stroke-dashoffset: 1;
								opacity: 0.5;
							}
							15% {
								opacity: 1;
							}
							35% {
								opacity: 0.5;
							}
							60% {
								opacity: 1;
							}
							85% {
								opacity: 0.6;
							}
							100% {
								stroke-dashoffset: 0;
								opacity: 1;
							}
						}

			@keyframes loader-sheen {
							0% {
								background-position: -40% 0;
							}
							22% {
								background-position: 140% 0;
							}
							100% {
								background-position: 140% 0;
							}
			}
			@keyframes hide-preloader {
				0% {
					opacity: 1;
				}

				99% {
					opacity: 0;
				}

				100% {
					display: none;
				}
			}
			@media (prefers-reduced-motion: reduce) {
							.loader__trace,
							.loader__halo,
							.loader__core,
							.loader__sheen {
								animation: none;
						}
			}
    </style>
    <?php
}

/* Разметка для прелоудера вначале body */
add_action('wp_body_open', 'tortinka_render_preloader', 5);

function tortinka_render_preloader() {
    $logo = get_theme_mod('preloader_logo', get_template_directory_uri() . '/assets/images/preloader/logo-tortInka-dark-pink.svg');
    ?>
    <div class="preloader" data-preloader>
        <div class="preloader__backdrop"></div>

        <div class="loader loader--full">
            <img class="loader__art" src="<?php echo esc_url($logo); ?>" width="250" height="197" alt="" aria-hidden="true">

            <svg class="loader__trace-svg" viewBox="0 0 259 233" aria-hidden="true">
                <path class="loader__trace loader__trace--halo"
                    d="M244.569 27.9018C278.632 94.7141 126.186 204.5 125.351 204.5C124.515 204.5 -23.9806 112.188 3.35934 35.7863C30.6992 -40.6154 122.713 35.2501 122.22 35.2508C121.728 35.2515 210.507 -38.9105 244.569 27.9018Z"
                    pathLength="1" fill="none" stroke="#fff"></path>
                <path class="loader__trace loader__trace--core"
                    d="M244.569 27.9018C278.632 94.7141 126.186 204.5 125.351 204.5C124.515 204.5 -23.9806 112.188 3.35934 35.7863C30.6992 -40.6154 122.713 35.2501 122.22 35.2508C121.728 35.2515 210.507 -38.9105 244.569 27.9018Z"
                    pathLength="1" fill="none" stroke="#fff"></path>
            </svg>

            <div class="loader__sheen"></div>
        </div>
    </div>
    <?php
}

/* Скрипт закрывающий прелоудер при полной прогрузке дом дерева */
add_action('wp_footer', 'tortinka_preloader_hide_script', 5);

function tortinka_preloader_hide_script() {
    ?>
		<script>
			document.addEventListener('DOMContentLoaded', function () {
				var preloader = document.querySelector('[data-preloader]');

				if (!preloader) {
							// Прелоудера нет на странице — сразу сообщаем остальным скриптам,
							// что "загрузка завершена", чтобы welcome-блок не ждал вечно
					document.dispatchEvent(new CustomEvent('preloader:hidden'));
					return;
				}

				function hide() {
					preloader.classList.add('is-hidden');
					document.documentElement.classList.remove('is-loading');
					document.dispatchEvent(new CustomEvent('preloader:hidden'));
					setTimeout(function () {
							preloader.remove();
					}, 400);
				}

					window.addEventListener('load', hide);
					setTimeout(hide, 8000);
			});

			document.addEventListener('preloader:hidden', function () {
				if (!location.hash) return;

				const target = document.querySelector(location.hash);
				if (target) {
					// небольшая задержка — даём картинкам/parallax чуть устаканиться
					requestAnimationFrame(function () {
						target.scrollIntoView({ behavior: 'smooth', block: 'start' });
					});
				}
			});
		</script>
    <?php
}

add_action( 'wp_enqueue_scripts', function() {
		wp_enqueue_style( 'swiper-css', get_template_directory_uri() . '/assets/libs/swiper/swiper-bundle.min.css', array(), '11.2.4' );

		wp_enqueue_style( 'style', get_template_directory_uri() . '/assets/styles/style.css' );

		wp_enqueue_script( 'imask', get_template_directory_uri() . '/assets/libs/imask/imask7-6-1.min.js', array(), '7.6.1', true );

		wp_enqueue_script( 'swiper-js', get_template_directory_uri() . '/assets/libs/swiper/swiper-bundle.min.js', array(), '11.2.4', true );

		wp_enqueue_script( 'favotites-swiper-init', get_template_directory_uri() . '/assets/js/favorites-slider.js', array( 'swiper-js' ), null, true );

		wp_enqueue_script( 'main', get_template_directory_uri() . '/assets/js/main.js', array(), null, true );
		/* Для передачи URL а PHP формате в js файл ( на прямую нельзя ). Подходит ко многим вариантам , но в моём случае путь нужен в модуле inline-preloader.js для шаблонизатора. Создаётся глобальная переменная ...*/
		wp_localize_script( 'main', 'themeSettings', [
			'templateUrl' => get_template_directory_uri(),
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
		] );
});

/* Добавляет тип module для скриптов при его рендеренге */
add_filter( 'script_loader_tag', function( $tag, $handle, $src ) {
    if ( 'main' === $handle ) {
        return '<script type="module" src="' . esc_url( $src ) . '"></script>';
    }

   if ( 'favotites-swiper-init' === $handle ) {
        return '<script type="module" src="' . esc_url( $src ) . '"></script>';
    }

    return $tag;
}, 10, 3 );

/* Для работы с админкой */
add_theme_support("post-thumbnails");
add_theme_support("title-tag");
add_theme_support("custom-logo");

/* Для работы svg */
add_filter( 'upload_mimes', 'svg_upload_allow' );

function svg_upload_allow( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';

	return $mimes;
}
add_filter( 'wp_check_filetype_and_ext', 'fix_svg_mime_type', 10, 5 );

function fix_svg_mime_type( $data, $file, $filename, $mimes, $real_mime = '' ){

	if( version_compare( $GLOBALS['wp_version'], '5.1.0', '>=' ) ){
		$dosvg = in_array( $real_mime, [ 'image/svg', 'image/svg+xml' ] );
	}
	else {
		$dosvg = ( '.svg' === strtolower( substr( $filename, -4 ) ) );
	}

	if( $dosvg ){

		if( current_user_can('manage_options') ){

			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}
		else {
			$data['ext']  = false;
			$data['type'] = false;
		}

	}

	return $data;
}
/* Хук для телегрм бота перехватывающий отправку формы */
add_action('wpcf7_before_send_mail', 'tortinka_send_to_telegram');

function tortinka_send_to_telegram($contact_form) {
    $submission = WPCF7_Submission::get_instance();
    if (!$submission) return;

    $data = $submission->get_posted_data();

    $name     = sanitize_text_field($data['your-name'] ?? 'Не указано');
    $phone    = sanitize_text_field($data['your-phone'] ?? 'Не указан');
    $note     = sanitize_textarea_field($data['your-note'] ?? '—');
    $product  = sanitize_text_field($data['product-name'] ?? '');
    $quantity = sanitize_text_field($data['product-quantity'] ?? '');

    $message = "🎂 Новая заявка с сайта tortInka\n\n";
    $message .= "👤 Имя: {$name}\n";
    $message .= "📞 Телефон: {$phone}\n";

    if ($product !== '') {
        $message .= "🍰 Изделие: {$product}";
        if ($quantity !== '') {
            $message .= " (кол-во: {$quantity})";
        }
        $message .= "\n";
    }

    $message .= "📝 Пожелания: {$note}";

		$bot_token = TORTINKA_TG_BOT_TOKEN;
    $chat_id   = TORTINKA_TG_CHAT_ID;

    $image_path = get_template_directory() . '/assets/images/tg-message.jpg';
    if ( ! file_exists( $image_path ) ) {
        $image_path = get_template_directory() . '/assets/images/tg-message.webp';
    }

    if ( file_exists( $image_path ) ) {
        $url = "https://api.telegram.org/bot{$bot_token}/sendPhoto";

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => [
                'chat_id'    => $chat_id,
                'photo'      => new CURLFile( $image_path ),
                'caption'    => $message,
            ],
        ]);

        $result = curl_exec($ch);
        
        if ( $result === false ) {
            error_log( 'Telegram sendPhoto cURL error: ' . curl_error( $ch ) );
        } else {
            $response = json_decode( $result, true );
            if ( empty( $response['ok'] ) ) {
                error_log( 'Telegram API error: ' . $result );
            }
        }
        curl_close($ch);

    } else {
        wp_remote_post("https://api.telegram.org/bot{$bot_token}/sendMessage", [
            'timeout' => 10,
            'body'    => [
                'chat_id' => $chat_id,
                'text'    => $message,
            ],
        ]);
    }
}

/* Фильтр для добавления атрибута imask в поле ввода номера телефона */
add_filter('wpcf7_form_elements', function ($content) {
    $content = preg_replace(
        '/(<input[^>]*name="your-phone"[^>]*)(\/?>)/',
        '$1 data-js-input-mask="(00) 000-00-00"$2',
        $content
    );
    return $content;
});

/* === Комментарии к записям блога (AJAX) === */
/* 2 хука для пользователей: не авторизованных и вошедших */
add_action( 'wp_ajax_nopriv_tortinka_post_comment', 'tortinka_ajax_post_comment' );
add_action( 'wp_ajax_tortinka_post_comment', 'tortinka_ajax_post_comment' );

function tortinka_ajax_post_comment() {
	// Ловушка для ботов: человек это поле не видит и не заполняет
	if ( ! empty( $_POST['hp_website'] ) ) {
		wp_send_json_success();
	}

	$post_id = absint( $_POST['comment_post_ID'] ?? 0 );
	if ( ! $post_id || 'post' !== get_post_type( $post_id ) ) {
		wp_send_json_error( [ 'message' => 'Запись не найдена.' ], 400 );
	}

	if ( empty( $_POST['privacy_consent'] ) ) {
		wp_send_json_error( [ 'message' => 'Нужно согласие с политикой.' ], 400 );
	}

	$comment = wp_handle_comment_submission( wp_unslash( $_POST ) );

	if ( is_wp_error( $comment ) ) {
		wp_send_json_error( [ 'message' => wp_strip_all_tags( $comment->get_error_message() ) ], 400 );
	}

	// Метка: откуда комментарий
	update_comment_meta( $comment->comment_ID, 'comment_source', 'blog' );
	wp_send_json_success( [ 'approved' => '1' === $comment->comment_approved ] );
}

/* wooCommerse */
add_action('after_setup_theme', function () {
    add_theme_support('woocommerce');
});
/* Переопределение "обёртки" контента страниц от wooCommerce под свою сетку */
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

/* Двухколоночная сетка для блока товаров на странице shop */
add_action('woocommerce_before_shop_loop', function () {
    echo '<div class="shop-page__layout">';
    echo '<aside class="shop-page__filters">';
    if (is_active_sidebar('shop-filters')) {
        dynamic_sidebar('shop-filters');
    }
    echo '</aside>';
    echo '<div class="shop-page__products">';
}, 5);

add_action('woocommerce_after_shop_loop', function () {
    echo '</div></div>';
}, 100);

/* Регистрация виджет-зоны для фильтров товаров */
add_action('widgets_init', function () {
    register_sidebar([
        'name' => 'Фильтры каталога',
        'id' => 'shop-filters',
        'before_widget' => '<div class="shop-filter">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="shop-filter__title">',
        'after_title' => '</h3>',
    ]);
});

/* Отключаем дефолтный WooCommerce-сайдбар — у нас свои фильтры, а не встроенный sidebar.php темы */
remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar');

/* === ACF === */
/* Функция для вызова ACF полей со страницы настроек админки  */
function get_settings_page_id() {
    static $settings_id = null; // "static" запоминает значение между вызовами функции

    if ( $settings_id === null ) {
        $settings_page = get_page_by_path('settings-site-page');
        $settings_id = $settings_page ? $settings_page->ID : 0;
    }

    return $settings_id;
}

/**
 * Собирает пункты меню из ACF-группы с нумерованными подгруппами в массив.
 * Ожидает такие имена: {группа}_item_{N}, {группа}_item_link_{N}, {группа}_item_link_text_{N}.
 * Пункты с пустой ссылкой или текстом пропускаются.
 * Вызов фунции в файле header.php
 */
function get_acf_nav_items( $group, $max ) {
	$data  = get_field( $group, get_settings_page_id() );
	$items = [];

	for ( $i = 1; $i <= $max; $i++ ) {
		$item = $data[ $group . '_item_' . $i ] ?? [];
		$url  = $item[ $group . '_item_link_' . $i ] ?? '';
		$text = $item[ $group . '_item_link_text_' . $i ] ?? '';

		if ( $url && $text ) {
			$items[] = [ 'url' => $url, 'text' => $text ];
		}
	}

	return $items;
}

/* === Plugin PODs. === */
/**
 * Достаёт обычный текст из значения поля Pods.
 *
 * pods_field() у нас возвращает значение не строкой, а массивом. Так бывает даже у простых текстовых полей. Нужна именно строка. Функция возвращает строку, строку из массива и если строку получить нельзя (null, false, объект), возвращает пустую строку.
 *
 * Важно: если в массиве несколько значений, вернётся только первое.
 * Безопасный вывод (esc_html и т.п.) функция НЕ делает, это нужно делать при выводе.
 *
 * Пример: echo esc_html( theme_first_value( pods_field( 'how_works_step_name' ) ) );
 */
function theme_first_value( $value ) {
	while ( is_array( $value ) ) {
		$value = reset( $value );
	}
	return is_scalar( $value ) ? (string) $value : '';
}
?>
