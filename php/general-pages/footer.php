
	<footer class="footer fade-in">
		<?php
			$footer_bg_main      = get_field( 'footer_bg_image_1', get_settings_page_id() );
			$footer_bg_secondary = get_field( 'footer_bg_image_2', get_settings_page_id() );

			if ( ! $footer_bg_main ) {
					$footer_bg_main = get_template_directory_uri() . '/assets/images/footer/footer-bg.webp';
			}

			if ( ! $footer_bg_secondary ) {
					$footer_bg_secondary = get_template_directory_uri() . '/assets/images/footer/footer-bg-2.webp';
			}
		?>

		<div class="parallax-bg parallax-bg--main"
			style="background: url('<?php echo esc_url( $footer_bg_main ); ?>') no-repeat top center / cover;">
		</div>

		<div class="parallax-bg parallax-bg--secondary"
			style="background: url('<?php echo esc_url( $footer_bg_secondary ); ?>') no-repeat top center / cover;">
		</div>

		<div class="container">
			<a class="footer__logo logo fade-in" data-delay="200" href="<?php echo esc_url( home_url() ); ?>">
				<img class="logo__image" src="<?php echo esc_url( get_field('footer_logo_img' , get_settings_page_id())); ?>" width="127" height="100" alt="Логотип tortInka">
			</a>

			<div class="footer__slogan h3 fade-in" data-delay="300">
				<p>
					<?php the_field('footer_heading' , get_settings_page_id()); ?>
				</p>
			</div>

			<ul class="footer__connect-list">
				<li class="contacts-link contacts-link--animate fade-in" data-delay="200">
					<?php 
						$footer_location = get_field('footer_location', get_settings_page_id());
					?>

					<a href="<?php echo esc_url($footer_location['footer_location_url'] ?? '#!'); ?>" target="_blank" rel="noopener noreferrer">
						<svg width="44" height="44">
							<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#location-point">
							</use>
						</svg>

						<address>
							<?php echo esc_html($footer_location['footer_location_text'] ?? ''); ?>
						</address>
					</a>
				</li>

				<li class="contacts-link contacts-link--phone fade-in" data-delay="400">
					<?php 
						$footer_phone_number = get_field('footer_phone_number', get_settings_page_id());
					?>

					<a href="<?php echo esc_attr($footer_phone_number['footer_phone_number_link'] ?? '#!'); ?>">
						<svg width="44" height="44">
							<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#phone-icon">
							</use>
						</svg>

						<span>
							<?php echo esc_html($footer_phone_number['footer_phone_number_text'] ?? ''); ?>
						</span>
					</a>
				</li>

				<li class="contacts-link fade-in" data-delay="600">
					<?php 
						$footer_work_time = get_field('footer_work_time', get_settings_page_id());
					?>

					<svg width="44" height="44">
						<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#work-time">
						</use>
					</svg>

					<p>
						Принимаю заказы с&nbsp;<time datetime="09:00">
							<?php echo esc_html($footer_work_time['footer_work_time_start'] ?? ''); ?>
						</time>&nbsp;до&nbsp;<time datetime="21:00">
							<?php echo esc_html($footer_work_time['footer_work_time_end'] ?? ''); ?>
						</time>
					</p>
				</li>
			</ul>

			<div class="contacts-link contacts-link--document fade-in" data-delay="600">
				<?php 
						$footer_certificate = get_field('footer_certificate', get_settings_page_id());
				?>

				<a href="<?php echo esc_url( $footer_certificate['footer_certificate_image'] ?? '#!' ); ?>" target="_blank">
					<svg width="44" height="44">
						<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#document">
						</use>
					</svg>

					<span>
						<?php echo esc_html($footer_certificate['footer_certificate_link_text'] ?? ''); ?>
					</span>
				</a>
			</div>

			<div class="contacts-link contacts-link--privacy-policy fade-in" data-delay="600">
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">
					<svg width="44" height="44">
						<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#shield-user">
						</use>
					</svg>

					<span>Политика конфиденциальности</span>
				</a>
			</div>

			<div class="footer__copyright">
			  <p>
					<?php the_field('footer_copyright' , get_settings_page_id()); ?> <span class="accent-font third-accent-color words-no-wrap"><?php the_field('footer_copyright_slogan' , get_settings_page_id()); ?></span>
				</p> 
			</div>

		</div>
	</footer>

	<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
		<defs>
			<linearGradient id="logo-sheen-gradient" x1="0" y1="0" x2="1" y2="0">
				<stop offset="0" stop-color="#fff" stop-opacity="0" />
				<stop offset="0.5" stop-color="#fff" stop-opacity="0.9" />
				<stop offset="1" stop-color="#fff" stop-opacity="0" />
			</linearGradient>

			<linearGradient id="logo-trace-gradient" x1="0" y1="0" x2="0" y2="1">
				<stop offset="0" stop-color="#fff" stop-opacity="0" />
				<stop offset="0.5" stop-color="#fff" stop-opacity="1" />
				<stop offset="1" stop-color="#fff" stop-opacity="0" />
			</linearGradient>
		</defs>
	</svg>

	<dialog class="base-modal" id="succSubmitModal">
		<form class="base-modal__close-overlay-wrapper" method="dialog">
			<button class="base-modal__close-overlay" type="submit">
				<span class="visually-hidden">Область закрытия модального окна уведомления об успешной отправке данных на сайте tortInka</span>
			</button>
		</form>

		<div class="base-modal__inner">
			<section class="base-modal__content confirm-submit" aria-labelledby="succ-submit-title">
				<h3 class="visually-hidden">Успешная отправка данных на сайте tortInka</h3>

				<div>
					<h4 class="confirm-submit__title h1" id="succ-submit-title">
						<?php the_field('success_modal_heading' , get_settings_page_id()); ?>
					</h4>

					<div class="confirm-submit__text">
						<p>
							<?php the_field('success_modal_text' , get_settings_page_id()); ?>
						</p>
					</div>

					<a class="button" href="<?php echo esc_url( home_url() ); ?>">
						<?php the_field('success_modal_button_text' , get_settings_page_id()); ?>
					</a>
				</div>

				<figure class="confirm-submit__image-wrapper image-slot preloader-block">
					<img class="confirm-submit__image" src="<?php echo esc_url( get_field('success_modal_image' , get_settings_page_id())); ?>" width="450" height="400"
						alt="Спасибо за ваш заказ" loading="lazy"> 
				</figure>
			</section>
		</div>
	</dialog>

	<dialog class="base-modal" id="commentSuccessModal">
		<form class="base-modal__close-overlay-wrapper" method="dialog">
			<button class="base-modal__close-overlay" type="submit">
				<span class="visually-hidden">Область закрытия модального окна уведомления об отправке комментария на сайте tortInka</span>
			</button>
		</form>

		<div class="base-modal__inner">
			<section class="base-modal__content confirm-submit" aria-labelledby="comment-success-title">
				<h3 class="visually-hidden">Комментарий успешноотправлен на сайт tortInka</h3>

				<div>
					<h4 class="confirm-submit__title h1" id="comment-success-title">
						<?php echo esc_html( get_field( 'comment_success_modal_heading', get_settings_page_id() ) ); ?>
					</h4>

					<div class="confirm-submit__text">
						<p>
							<?php echo esc_html( get_field( 'comment_success_modal_text', get_settings_page_id() ) ); ?>
						</p>
					</div>

					<form method="dialog">
						<button class="button" type="submit">
							<?php echo esc_html( get_field( 'comment_success_modal_button_text', get_settings_page_id() ) ); ?>
						</button>
					</form>
				</div>

				<?php $comment_modal_img = get_field( 'comment_success_modal_image', get_settings_page_id() ) ?: get_field( 'success_modal_image', get_settings_page_id() ); ?>

				<figure class="confirm-submit__image-wrapper image-slot preloader-block">
					<img class="confirm-submit__image" src="<?php echo esc_url( $comment_modal_img ); ?>" width="450" height="400"
						alt="Спасибо за ваш комментарий" loading="lazy">
				</figure>
			</section>
		</div>
	</dialog>

	<dialog class="base-modal" id="errorSubmitModal">
		<form class="base-modal__close-overlay-wrapper" method="dialog">
			<button class="base-modal__close-overlay" type="submit">
				<span class="visually-hidden">Область закрытия модального окна с сообщением об ошибке отправки данных на сайте tortInka</span>
			</button>
		</form>

		<div class="base-modal__inner">
			<section class="base-modal__content confirm-submit" aria-labelledby="confirm-submit-title">
				<h3 class="visually-hidden">Сообщение пользователю об ошибке отправки данных на сайте tortInka</h3>

				<div>
					<h4 class="confirm-submit__title confirm-submit__title--fail h1" id="confirm-submit-title">
						<?php the_field('fail_modal_heading' , get_settings_page_id()); ?>
					</h4>

					<div class="confirm-submit__text">
						<p>
							<?php the_field('fail_modal_text' , get_settings_page_id()); ?>
						</p>
					</div>

					<a class="button" href="<?php echo esc_url( home_url() ); ?>">
						<?php the_field('fail_modal_button_text' , get_settings_page_id()); ?>
					</a>
				</div>

				<figure class="confirm-submit__image-wrapper image-slot preloader-block">
					<img class="confirm-submit__image" src="<?php echo esc_url( get_field('fail_modal_image' , get_settings_page_id())); ?>" width="450" height="400"
						alt="Извините, что-то пошло не так" loading="lazy">
				</figure>
			</section>
		</div>
	</dialog>

	<dialog class="base-modal" id="callBackModal">
		<form class="base-modal__close-overlay-wrapper" method="dialog">
			<button class="base-modal__close-overlay" type="submit">
				<span class="visually-hidden">Область закрытия модального окна для заказа на сайте tortInka</span>
			</button>
		</form>

		<div class="base-modal__inner">
			<section class="base-modal__content callback-order">
				<form class="base-modal__close-button-wrapper" method="dialog">
					<button class="base-modal__close-button" type="submit">
						<span class="visually-hidden">
							Кнопка для закрывания заявки на обратный звонок
						</span>

						<svg class="base-modal__close-button-icon" width="44" height="44">
							<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#close-circle-icon">
							</use>
						</svg>
					</button>
				</form>

				<h3 class="visually-hidden">
					Заказ кондитерского изделия на сайте tortInka
				</h3>

				<div class="callback-order__image-wrapper image-slot preloader-block">
					<img class="callback-order__image" src="<?php echo esc_url( get_field('calback_modal_bg_image' , get_settings_page_id())); ?>" width="550" height="750"
						alt="" aria-hidden="true">
				</div>

				<div class="callback-order__action">
					<?php echo do_shortcode('[contact-form-7 id="3706107" title="Форма обратной связи в модальном окне" html_class="callback-order__form custom-form"]'); ?>
				</div>
			</section>
		</div>
	</dialog>

	<dialog class="base-modal" id="commentModal">
		<form class="base-modal__close-overlay-wrapper" method="dialog">
			<button class="base-modal__close-overlay" type="submit">
				<span class="visually-hidden">
					Область закрытия модального окна для добавления комментария к записи блога Инны Чаплиной
				</span>
			</button>
		</form>

		<div class="base-modal__inner">
			<section class="base-modal__content callback-order">
				<form class="base-modal__close-button-wrapper" method="dialog">
					<button class="base-modal__close-button" type="submit">
						<span class="visually-hidden">
							Кнопка для закрывания окна для комментария
						</span>

						<svg class="base-modal__close-button-icon" width="44" height="44">
							<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#close-circle-icon">
							</use>
						</svg>
					</button>
				</form>

				<h3 class="visually-hidden">Комментарий к записи блога Инны Чаплиной</h3>

				<div class="callback-order__image-wrapper image-slot preloader-block">
					<img class="callback-order__image" src="<?php echo esc_url( get_field('comment_modal_bg_image' , get_settings_page_id())); ?>" width="550" height="750"
						alt="" aria-hidden="true">
				</div>

				<div class="callback-order__action">
					<form class="callback-order__form custom-form" data-comment-form>
						<input type="hidden" name="comment_post_ID" value="">
						<input type="hidden" name="comment_parent" value="0">

						<span>
							<label for="userName">
								<?php echo esc_html( get_field( 'comment_from_author_label', get_settings_page_id() ) ); ?>
							</label>
							<input id="userName" name="author" placeholder="Олег Иванов" autocomplete="name" required>
						</span>

						<span>
							<label for="userEmail">
								<?php echo esc_html( get_field( 'comment_from_email_label', get_settings_page_id() ) ); ?>
							</label>
							<input id="userEmail" type="email" name="email" placeholder="email@gmail.com" autocomplete="email" required>
						</span>

						<span>
							<label for="userComment">
								<?php echo esc_html( get_field( 'comment_from_comment_label', get_settings_page_id() ) ); ?>
							</label>
							<textarea id="userComment" name="comment" placeholder="Текст комментария" required></textarea>
						</span>

						<span class="visually-hidden" aria-hidden="true">
							<label>Не заполняйте это поле <input name="hp_website" tabindex="-1" autocomplete="off"></label>
						</span>

						<span>
							<label>
								<input type="checkbox" name="privacy_consent" value="1" required>
								<span>Согласен(на) с <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" target="_blank" rel="noopener">политикой</a> конфиденциальности</span>
							</label>
						</span>

						<button class="custom-form__button button preloader-block preloader-block--xs" type="submit" title="Оставить комментарий">
							<?php echo esc_html( get_field( 'comment_from_button_text', get_settings_page_id() ) ); ?>
						</button>
					</form>
				</div>
			</section>
		</div>
	</dialog>

<?php wp_footer(); ?>

</body>

</html>