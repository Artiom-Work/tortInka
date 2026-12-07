<?php
/**
	* Template Name: Шаблон "Главная страница"
*/
?>
<?php get_header(); ?>

<main>
		<section class="hero" aria-labelledby="hero-title">
			<h1 class="visually-hidden">Торты на заказ в Гомеле</h1>

			<div class="parallax-bg parallax-bg--main"
				style="background: url(<?php echo esc_url( get_field('home_page_hero_bg_image_main' , get_settings_page_id())); ?>) no-repeat top center / cover;">
			</div>

			<div class="parallax-bg parallax-bg--secondary"
				style="background: url(<?php echo esc_url( get_field('home_page_hero_bg_image_paralax' , get_settings_page_id())); ?>) no-repeat top center / cover;">
			</div>

			<div class="container">
				<div class="hero__body">
					<h2 class="hero__title h1" id="hero-title">
						<?php the_field('home_page_hero_title' , get_settings_page_id()); ?>
					</h2>

					<div class="hero__subtitle">
						<p>
							<?php the_field('home_page_hero_subtitle' , get_settings_page_id()); ?>
						</p>
					</div>

					<button class="hero__button button" type="button" title="Заказать" data-open-modal="callBackModal">
						<?php the_field('home_page_hero_button_text' , get_settings_page_id()); ?>
					</button>
				</div>

				<figure class="hero__image">
					<?php $hero_img_id = get_field('home_page_hero_main_image', get_settings_page_id()); ?>

					<img src="<?php echo esc_url( wp_get_attachment_image_url( $hero_img_id, 'full' ) ); ?>"  width="345" height="300" alt="<?php echo esc_attr( get_post_meta( $hero_img_id, '_wp_attachment_image_alt', true ) ?: 'Изделие от Инны Чаплиной' ); ?>">
				</figure>
			</div>
		</section>

		<section class="favorites fade-in" aria-labelledby="favorites-title">
			<h2 class="favorites__title h3 fade-in" data-delay="200" id="favorites-title">
				<?php the_field('favorites_section_title' , get_settings_page_id()); ?>
			</h2>

   		<?php
				$popular_query = new WP_Query( array(
						'post_type'      => 'product',
						'posts_per_page' => -1,
						'orderby'        => 'rand',
						'order'          => 'ASC',
						'tax_query'      => array(
								array(
										'taxonomy' => 'product_cat',
										'field'    => 'slug',
										'terms'    => 'favorites',
								),
						),
				) );

				if ( $popular_query->have_posts() ) : ?>

					<div class="container fade-in" data-delay="400">
						<div class="favorites__slider">
							<ul class="swiper-wrapper">

								<?php while ( $popular_query->have_posts() ) : $popular_query->the_post(); 

									$product = wc_get_product( get_the_ID() );
									if ( ! $product ) continue;

									$thumb_id = get_post_thumbnail_id();
									$img_url  = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' ) : '';
									$img_alt  = $thumb_id ? ( get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) ?: get_the_title() ) : get_the_title();
								?>

								<li class="swiper-slide">
									<article class="favorites__card coffee-bg">
											<figure class="favorites__card-image-wrapper image-slot preloader-block">
												<a href="<?php the_permalink(); ?>">
													<?php if ( $img_url ) : ?>
														<img class="favorites__card-image" src="<?php echo esc_url( $img_url ); ?>" width="280" height="280" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy">
													<?php endif; ?>
												</a>
											</figure>

											<h3 class="favorites__card-heading h4">
													<a href="<?php the_permalink(); ?>">
															<?php the_title(); ?>
													</a>
											</h3>

											<?php if ( $product->get_short_description() ) : ?>
												<div class="favorites__card-summary">
													<p>
														<?php echo wp_kses_post( $product->get_short_description() ); ?>
													</p>
												</div>
											<?php endif; ?>

											<?php if ( $product->get_price() !== '' ) : ?>
												<span class="favorites__card-price">
													От <span><?php echo esc_html( $product->get_price() ); ?></span> Br
												</span>
											<?php endif; ?>

											<div>
												<button class="favorites__card-button button" type="button" title="Заказать" data-open-modal="callBackModal" data-product-name="<?php echo esc_attr( get_the_title() ); ?>">
														Пробовать
												</button>
											</div>
										</article>
									</li>

									<?php endwhile; wp_reset_postdata(); ?>
							</ul>
						</div>
					</div>

			<?php endif; ?>

		</section>

		<section class="how-works container fade-in" aria-labelledby="how-works-title" style="--howWorksListItemIcon: url('<?php echo esc_url( get_field('how_works_step_icon', get_settings_page_id()) ?: get_template_directory_uri() . '/assets/images/how-works/choco-drop.webp' ); ?>');">

			<?php
				$how_works_steps = new WP_Query( array(
						'post_type'      => 'how_works_step',
						'posts_per_page' => -1,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
				) );
			?>

			<div class="parallax-bg parallax-bg--main"
				style="background: url(<?php echo esc_url( get_field('how_works_bg_image_main' , get_settings_page_id())); ?>) no-repeat top center / cover;">
			</div>

			<div class="parallax-bg parallax-bg--secondary"
				style="background: url(<?php echo esc_url( get_field('how_works_bg_image_paralax' , get_settings_page_id())); ?>) no-repeat center  / contain;">
			</div>

			<h2 class="how-works__title fade-in" data-delay="900" id="how-works-title">
				<?php the_field('how_works_main_title' , get_settings_page_id()); ?>
			</h2>

			<ul class="how-works__list">
		    <?php if ( $how_works_steps->have_posts() ) : ?>
        
					<?php while ( $how_works_steps->have_posts() ) : $how_works_steps->the_post();
						$step_name = theme_first_value( pods_field( 'how_works_step_name' ) );
						$step_text = theme_first_value( pods_field( 'how_works_step_text' ) );
					?>
            <li>
              <article class="how-works__step">
        	      <h3 class="how-works__step-name fade-in" data-delay="200">
                  <?php echo esc_html( $step_name ); ?>
                </h3>

									<div class="how-works__step-text fade-in" data-delay="700">

									<?php echo wpautop( wp_kses_post( $step_text ) ); ?>

                	</div>
                </article>
            </li>
        	<?php endwhile; ?>
        
        	<?php wp_reset_postdata(); ?>

					<?php else : ?>
							<li>Шаги заказа пока не добавлены.</li>
				<?php endif; ?>
			</ul>
		</section>

		<section class="current-topic container fade-in" aria-labelledby="current-topic-title">
			<h2 class="visually-hidden">Тема дня на сайте tortInka</h2>

			<?php
				$latest_topic = new WP_Query( [
					'post_type'           => 'post',
					'posts_per_page'      => 1,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				] );

				if ( $latest_topic->have_posts() ) : $latest_topic->the_post();

					$posts_page_id = (int) get_option( 'page_for_posts' );
					$topics_url    = $posts_page_id ? get_permalink( $posts_page_id ) : get_permalink();
			?>

			<article class="current-topic__post">
				<header class="current-topic__header fade-in" data-delay="400">
					<h3 class="current-topic__title" id="current-topic-title">
						<?php the_field('current-topic__title' , get_settings_page_id()); ?>
					</h3>
				</header>
				
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="current-topic__image-wrapper image-slot preloader-block fade-in" data-delay="600">
						<?php the_post_thumbnail( 'large', [
							'class'   => 'current-topic__image',
							'loading' => 'lazy',
							'width'   => 450,
							'height'  => 450,
						] ); ?>
					</figure>
				<?php endif; ?>

				<div class="current-topic__text fade-in" data-delay="400">
					<em><?php the_content(); ?></em>

					<p class="current-topic__text-author fade-in" data-delay="700">
						<?php if ( has_excerpt() ) { echo esc_html( get_the_excerpt() ); } ?>
					</p>
				</div>

				<div class="current-topic__action contacts-link fade-in" data-delay="400">
					<a class="current-topic__link contacts-link" href="<?php echo esc_url( home_url( home_url( '/about-me/' ) . '#blog-title' ) ); ?>">
						<span>Читать все записи</span>

						<svg width="40" height="40" aria-hidden="true" focusable="false">
							<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#right-arrow"></use>
						</svg>
					</a>
				</div>
			</article>

			<?php
				wp_reset_postdata();
			endif;
			?>
		</section>

		<section class="contacts container fade-in <?php echo esc_attr( get_field( 'contacts_mail_bg_color', get_settings_page_id() ) ?: 'coffee-bg' ); ?>" aria-labelledby="contacts-title">
			<h2 class="visually-hidden">Контакты кондитера для заказа изделий на сайта tortInka</h2>

			<div class="parallax-bg parallax-bg--secondary"
				style="background: url(<?php echo esc_url( get_field('contacts_bg_image_paralax' , get_settings_page_id())); ?>) no-repeat center  / cover;">
			</div>

			<div class="contacts__wrapper">
				<div class="contacts__heading">
					<h3 class="contacts__title h2 fade-in" data-delay="400" id="contacts-title">
						<?php the_field('contacts_title' , get_settings_page_id()); ?>
					</h3>

					<div class="contacts__text fade-in" data-delay="800">
						<p>
							<?php the_field('contacts_subtitle' , get_settings_page_id()); ?>
						</p>
					</div>
				</div>

				<div class="contacts__body">
					<figure class="contacts__image-wrapper image-slot preloader-block fade-in" data-delay="400">
						<?php $contacts_photo_id = get_field('contacts_photo', get_settings_page_id()); ?>

						<img class="contacts__image" src="<?php echo esc_url( wp_get_attachment_image_url( $contacts_photo_id, 'full' ) ); ?>"  width="300" height="300" loading="lazy" alt="<?php echo esc_attr( get_post_meta( $contacts_photo_id, '_wp_attachment_image_alt', true ) ?: 'Фото Инны Чаплиной' ); ?>">
					</figure>

					<?php
						$contacts_social_list = get_field( 'contacts_social_list', get_settings_page_id() );

						if ( $contacts_social_list ) :

							$contacts_social_items = [];

							for ( $i = 1; $i <= 3; $i++ ) {

							$contacts_item = $contacts_social_list[ "contacts_social_item_{$i}" ] ?? '';

							if ( ! is_array( $contacts_item ) ) {
									continue;
							}

							$contacts_link  = $contacts_item[ "contacts_social_link_{$i}" ]  ?? '';
							$contacts_icon  = $contacts_item[ "contacts_social_icon_{$i}" ]  ?? '';
							$contacts_label = $contacts_item[ "contacts_social_label_{$i}" ] ?? '';

							if ( $contacts_link && $contacts_icon ) {
									$contacts_social_items[] = [
											'link'  => $contacts_link,
											'icon'  => $contacts_icon,
											'label' => $contacts_label,
									];
							}
						}

						if ( $contacts_social_items ) : ?>

							<ul class="contacts__soc1als fade-in" data-delay="800">
									<?php foreach ( $contacts_social_items as $contacts_item ) : ?>

											<?php
											$contacts_icon_url = is_array( $contacts_item['icon'] )
													? ( $contacts_item['icon']['url'] ?? '' )
													: $contacts_item['icon'];
											?>

											<li>
													<a href="<?php echo esc_attr( $contacts_item['link'] ); ?>"
														aria-label="<?php echo esc_attr( $contacts_item['label'] ?: 'Социальная сеть' ); ?>"
														target="_blank"
														rel="noopener noreferrer">
															<img src="<?php echo esc_url( $contacts_icon_url ); ?>"
																	width="36"
																	height="36"
																	alt=""
																	aria-hidden="true">
													</a>
											</li>

									<?php endforeach; ?>
							</ul>

						<?php endif; ?>
					<?php endif; ?>
				</div>

				<div class="contacts__action callback-order brand-bg fade-in" data-delay="400">
						<?php echo do_shortcode('[contact-form-7 id="23e9cf2" title="Форма обратной связи в блоке контактов" html_class="callback-order__form callback-order__form--contacts-block custom-form"]'); ?>
				</div>

				<ul class="contacts__list fade-in" data-delay="400">
					<li class="contacts-link contacts-link--phone">
						<?php $contacts_phone_number = get_field('contacts_phone_number', get_settings_page_id()); ?>

						<a href="<?php echo esc_attr($contacts_phone_number['contacts_phone_number_link'] ?? '#!'); ?>">
							<svg width="44" height="44">
								<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#phone-icon">
								</use>
							</svg>

							<span>
								<?php echo esc_html($contacts_phone_number['contacts_phone_number_text'] ?? ''); ?>
							</span>
						</a>
					</li>

					<li class="contacts-link contacts-link--animate">
						<?php $contacts_location = get_field('contacts_location', get_settings_page_id()); ?>

						<a href="<?php echo esc_url($footer_location['contacts_location_url'] ?? '#!'); ?>" target="_blank" rel="noopener noreferrer">
							<svg width="44" height="44">
								<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#location-point">
								</use>
							</svg>

							<span>
								<?php echo esc_html($contacts_location['contacts_location_text'] ?? ''); ?>
							</span>
						</a>
					</li>
				</ul>
			</div>
		</section>

		<section class="faq container fade-in" aria-labelledby="faq-title" style="--faqButtonIcon: url('<?php echo get_template_directory_uri(); ?>/assets/images/icons/round-hearts-icon.webp');">
			<h2 class="faq__title h2 fade-in" data-delay="400" id="faq-title">
				Частые Вопросы
			</h2>

			<div class="faq__accordion">
				<div class="accordion coffee-bg fade-in" data-delay="100">
					<figure class="accordion__image-wrapper image-slot">
						<img class="accordion__image" src="<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accordion-bg-main.webp" width="1000"
							height="165" alt="Изделия от Инны Чаплиной" loading="lazy">
					</figure>

					<div class="parallax-bg parallax-bg--secondary"
						style="background: url('<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accodion-paralax-bg.webp') no-repeat top  / cover;">
					</div>

					<details class="accordion__details" name="faq">
						<summary class="accordion__summary">
							<h3 class="accordion__title">
								<span role="term" aria-details="faq-1">Как понять, сколько будет стоить торт?</span>
							</h3>
						</summary>
					</details>

					<div class="accordion__content" id="faq-1" role="definition">
						<div class="accordion__content-inner">
							<div class="accordion__content-body">
								<p>
									Стоимость торта всегда указывается за&nbsp;1&nbsp;килограмм в&nbsp;готовом виде. Так проще
									ориентироваться, и&nbsp;вы&nbsp;сразу понимаете, на&nbsp;что рассчитывать.
								</p>

								<p>
									В&nbsp;цену входит всё, что делает ваш торт особенным: продукты, декор, упаковка&nbsp;и, конечно, моя
									работа. Иногда я&nbsp;добавляю что-то от&nbsp;души&nbsp;&mdash; маленькие бонусы, которые
									не&nbsp;включаю в&nbsp;счёт. Это просто мой способ порадовать вас.
								</p>

								<p>
									Цена может немного меняться, если на&nbsp;этапе согласования мы&nbsp;вместе решаем что-то поменять:
									добавить сложный декор, изменить начинку или выбрать другой дизайн. Это естественно&nbsp;&mdash;
									каждый торт рождается в&nbsp;диалоге.
								</p>

								<p>
									А&nbsp;если вы&nbsp;задумали не&nbsp;торт, а, скажем, капкейки, пряники или что-то другое&nbsp;&mdash;
									стоимость рассчитывается поштучно, в&nbsp;зависимости от&nbsp;сложности и&nbsp;времени, которое
									потребуется на&nbsp;их&nbsp;создание. Здесь всё индивидуально, как и&nbsp;должно быть.
								</p>

								<p>
									И&nbsp;самое главное&nbsp;&mdash; <strong>оплата только при получении.</strong> Никаких предоплат. Мне
									важно,
									чтобы вы&nbsp;чувствовали себя спокойно и&nbsp;уверенно.
								</p>
							</div>
						</div>
					</div>
				</div>

				<div class="accordion coffee-bg fade-in" data-delay="200">
					<figure class="accordion__image-wrapper image-slot">
						<img class="accordion__image" src="<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accordion-bg-main.webp" width="1000"
							height="165" alt="Изделя от Инны Чаплиной" loading="lazy">
					</figure>

					<div class="parallax-bg parallax-bg--secondary"
						style="background: url('<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accodion-paralax-bg.webp') no-repeat top  / cover;">
					</div>

					<details class="accordion__details" name="faq">
						<summary class="accordion__summary">
							<h3 class="accordion__title">
								<span role="term" aria-details="faq-2">Как получить уже готовый торт?</span>
							</h3>
						</summary>
					</details>

					<div class="accordion__content" id="faq-2" role="definition">
						<div class="accordion__content-inner">
							<div class="accordion__content-body">
								<p>
									Самый простой и&nbsp;душевный способ&nbsp;&mdash; встретиться у&nbsp;меня дома. Здесь торт рождается,
									здесь&nbsp;же я&nbsp;с&nbsp;радостью передам его вам в&nbsp;надёжной упаковке. Точный адрес и&nbsp;как
									лучше проехать я&nbsp;расскажу на&nbsp;этапе согласования, а&nbsp;в&nbsp;контактах есть ссылка
									на&nbsp;карту, чтобы вы&nbsp;заранее могли посмотреть маршрут.
								</p>

								<p>
									Если вам удобнее получить торт с&nbsp;доставкой&nbsp;&mdash; это тоже возможно. Всё обсуждаем
									индивидуально: и&nbsp;время, и&nbsp;место, и&nbsp;стоимость. Я&nbsp;всегда ищу самый комфортный для
									вас вариант, потому что ваше спокойствие для меня важно.
								</p>
							</div>
						</div>
					</div>
				</div>

				<div class="accordion coffee-bg fade-in" data-delay="300">
					<figure class="accordion__image-wrapper image-slot">
						<img class="accordion__image" src="<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accordion-bg-main.webp" width="1000"
							height="165" alt="Изделя от Инны Чаплиной" loading="lazy">
					</figure>

					<div class="parallax-bg parallax-bg--secondary"
						style="background: url('<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accodion-paralax-bg.webp') no-repeat top  / cover;">
					</div>

					<details class="accordion__details" name="faq">
						<summary class="accordion__summary">
							<h3 class="accordion__title">
								<span role="term" aria-details="faq-3">А&nbsp;можно побыстрее?</span>
							</h3>
						</summary>
					</details>

					<div class="accordion__content" id="faq-3" role="definition">
						<div class="accordion__content-inner">
							<div class="accordion__content-body">
								<p>
									Понимаю это желание&nbsp;&mdash; иногда хочется, чтобы сладкий момент наступил скорее.
									Но&nbsp;у&nbsp;каждого торта есть свой ритм: бисквитам нужно время, чтобы пропечься и&nbsp;остыть,
									кремам&nbsp;&mdash; чтобы застыть, а&nbsp;декору&nbsp;&mdash; занять своё место. Если ускорить
									этот процесс, может пострадать и&nbsp;вкус, и&nbsp;внешний вид. А&nbsp;мне важно, чтобы
									вы&nbsp;остались довольны.
								</p>

								<p>
									Я&nbsp;работаю одна, поэтому к&nbsp;каждому заказу отношусь с&nbsp;полной отдачей. Каждый
									торт&nbsp;&mdash; новая история, и&nbsp;иногда случаются маленькие сюрпризы (это уже моя забота, вам
									о&nbsp;них точно не&nbsp;нужно думать). Но&nbsp;я&nbsp;всегда закладываю небольшой запас времени,
									чтобы вы&nbsp;получили торт точно в&nbsp;срок&nbsp;&mdash; минута в&nbsp;минуту, как
									и&nbsp;договаривались.
								</p>

								<p>
									Время приготовления мы&nbsp;обсуждаем и&nbsp;фиксируем на&nbsp;этапе согласования. Если торт будет
									готов чуть раньше, я&nbsp;обязательно сообщу&nbsp;&mdash; так приятнее встречать его, зная, что
									он&nbsp;уже ждёт.
								</p>

								<p>
									А&nbsp;если вам нужен срочный заказ&nbsp;&mdash; просто скажите об&nbsp;этом при заказе.
									Я&nbsp;всегда скажу честно: смогу&nbsp;ли я&nbsp;успеть, чтобы вы&nbsp;могли принять решение
									спокойно.
								</p>
							</div>
						</div>
					</div>
				</div>

				<div class="accordion coffee-bg fade-in" data-delay="400">
					<figure class="accordion__image-wrapper image-slot">
						<img class="accordion__image" src="<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accordion-bg-main.webp" width="1000"
							height="165" alt="Изделя от Инны Чаплиной" loading="lazy">
					</figure>

					<div class="parallax-bg parallax-bg--secondary"
						style="background: url('<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accodion-paralax-bg.webp') no-repeat top  / cover;">
					</div>

					<details class="accordion__details" name="faq">
						<summary class="accordion__summary">
							<h3 class="accordion__title">
								<span role="term" aria-details="faq-4">Что делать, если вы&nbsp;из&nbsp;другого города?</span>
							</h3>
						</summary>
					</details>

					<div class="accordion__content" id="faq-4" role="definition">
						<div class="accordion__content-inner">
							<div class="accordion__content-body">
								<p>
									Основная доставка&nbsp;&mdash; по&nbsp;Гомелю. Это мой родной город, здесь я&nbsp;чувствую себя
									уверенно и&nbsp;всегда готова привезти торт лично. Мы&nbsp;договариваемся об&nbsp;удобном времени,
									и&nbsp;я&nbsp;с&nbsp;радостью передаю его вам в&nbsp;руки.
								</p>

								<p>
									Если вы&nbsp;живёте в&nbsp;Гомельской области&nbsp;&mdash; тоже можно обсудить. Всё зависит
									от&nbsp;моей загруженности и&nbsp;возможности выехать. Я&nbsp;всегда честно скажу, смогу&nbsp;ли
									доставить, когда вы&nbsp;обратитесь с&nbsp;заказом. Если нет&nbsp;&mdash; вы&nbsp;всегда можете
									приехать ко&nbsp;мне сами, я&nbsp;с&nbsp;радостью вас встречу.
								</p>
							</div>
						</div>
					</div>
				</div>

				<div class="accordion coffee-bg fade-in" data-delay="500">
					<figure class="accordion__image-wrapper image-slot">
						<img class="accordion__image" src="<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accordion-bg-main.webp" width="1000"
							height="165" alt="Изделя от Инны Чаплиной" loading="lazy">
					</figure>

					<div class="parallax-bg parallax-bg--secondary"
						style="background: url('<?php echo get_template_directory_uri(); ?>/assets/images/accordion/accodion-paralax-bg.webp') no-repeat top  / cover;">
					</div>

					<details class="accordion__details" name="faq" open>
						<summary class="accordion__summary">
							<h3 class="accordion__title">
								<span role="term" aria-details="faq-5">Можно что-нибудь кроме торта?</span>
							</h3>
						</summary>
					</details>

					<div class="accordion__content" id="faq-5" role="definition">
						<div class="accordion__content-inner">
							<div class="accordion__content-body">
								<p>
									Конечно! Моя кухня&nbsp;&mdash; это не&nbsp;только торты. Я&nbsp;с&nbsp;удовольствием готовлю:
								</p>

								<ul>
									<li>Пироги и&nbsp;пирожные;</li>
									<li>Зефир и&nbsp;пасхальную продукцию;</li>
									<li>Фигурные леденцы и&nbsp;печенье;</li>
									<li>Пряники и&nbsp;многое другое.</li>
								</ul>

								<p>
									А&nbsp;если вы&nbsp;задумали что-то особенное, чего нет в&nbsp;примерах на&nbsp;сайте&nbsp;&mdash;
									не&nbsp;расстраивайтесь! Расскажите мне о&nbsp;своей идее, и&nbsp;мы&nbsp;вместе подумаем, как
									её&nbsp;воплотить. Конечно, всё зависит от&nbsp;моей загруженности, но&nbsp;я&nbsp;всегда стараюсь
									найти возможность порадовать вас.
								</p>

								<p>
									<small>
										<i>Просто напишите или позвоните&nbsp;&mdash; и&nbsp;мы&nbsp;обсудим всё в&nbsp;деталях.
											Я&nbsp;люблю нестандартные задачи и&nbsp;всегда рада новым кулинарным приключениям!</i>
									</small>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<div class="welcome-block">
			<div class="welcome-block__wrapper">
				<img class="welcome-block__image" src="<?php echo esc_url( get_field('welcome_image' , get_settings_page_id())); ?>" width="360" height="460" alt=""
					aria-hidden="true">

				<div class="welcome-block__text">
					<?php 	
						$welcome_text = get_field('welcome_text', get_settings_page_id());
										
							if ( $welcome_text ) {
								$welcome_text = str_replace(['с '], ['с#'], $welcome_text);
								
								$chars = mb_str_split( $welcome_text );
								
								foreach ( $chars as $char ) {
									if ( $char === '#' ) {
										echo '<span>&nbsp;</span>';
									} else {
										echo '<span>' . esc_html( $char ) . '</span>';
									}
								}
							}
					?>
				</div>
			</div>
		</div>
</main>

<?php get_footer(); ?>