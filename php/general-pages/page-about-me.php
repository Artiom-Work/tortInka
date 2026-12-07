<?php
/**
	* Template Name: Шаблон "Страница обо мне"
*/
?>

<?php get_header(); ?>

<main>
	<section class="hero hero--about-page" aria-labelledby="hero-title">
		<h1 class="visually-hidden">Инна Чаплина. Обо мне на сайте tortInka</h1>

		<div class="parallax-bg parallax-bg--main"
				style="background: url('<?php echo esc_url( get_field('about_me_hero_bg_image_main' , get_settings_page_id())); ?>') no-repeat top center / cover;">
		</div>

		<div class="parallax-bg parallax-bg--secondary"
				style="background: url('<?php echo esc_url( get_field('about_me_hero_bg_image_paralax' , get_settings_page_id())); ?>') no-repeat top center / cover;">
		</div>

		<div class="container">
			<figure class="hero__image hero__image--about-page">
				<?php $hero_about_img_id = get_field('about_me_page_hero_main_image', get_settings_page_id()); ?>

				<img class="hero__image hero__image--about-page" src="<?php echo esc_url( wp_get_attachment_image_url( $hero_about_img_id, 'full' ) ); ?>" width="500"
						height="650" alt="<?php echo esc_attr( get_post_meta( $hero_about_img_id, '_wp_attachment_image_alt', true ) ?: 'Инна Чаплина' ); ?>">
			</figure>
			
			<div class="hero__body">
				<h2 class="hero__title hero__title--about-page h1" id="hero-title">
					<span class="hero__title-note">
						<?php the_field('about_me_page_hero_title_note' , get_settings_page_id()); ?>
					</span>

					<?php the_field('about_me_page_hero_title' , get_settings_page_id()); ?>
				</h2>

				<div class="hero__text hero__text--about-page">
					<p>
						<?php the_field('about_me_page_hero_text' , get_settings_page_id()); ?>
					</p>
				</div>

				<div class="hero__subtitle hero__subtitle--about-page">
					<p>
						<?php the_field('about_me_page_hero_special_text' , get_settings_page_id()); ?>
					</p>
				</div>
			</div>
		</div>
	</section>

	<section class="story container" aria-labelledby="story-title">
		<div class="parallax-bg parallax-bg--main"
				style="background: url('<?php echo get_template_directory_uri(); ?>/assets/images/about-me/about-me-story-bg-main.webp') no-repeat top center / cover;">
		</div>

		<div class="parallax-bg parallax-bg--secondary"
				style="background: url('<?php echo get_template_directory_uri(); ?>/assets/images/about-me/about-me-story-bg-paralax.webp') no-repeat center  / 115% 100%;">
		</div>

		<h2 class="visually-hidden">
				Инна Чаплина — домашний кондитер из Гомеля. История, любовь к детям, внимание к деталям и забота о каждом
				заказе. tirtInka - сделано с любовью.
		</h2>

		<ul class="story__list">
			<li>
				<article class="story__chapter">
					<h3 class="story__title fade-in" id="story-title" data-delay="400">
						<!-- При формировании циклом PODs записей обратить внимание что в первом li в заголовке должен быть id как якорь для возможности ссылаться на блок -->
							Профессия&nbsp;&mdash; кондитер
					</h3>

					<figure class="story__image image-slot preloader-block fade-in" data-delay="800">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-me/about-me-chapter-1.webp" width="324" height="450"
								alt="Инна в за работой" loading="lazy">
					</figure>

					<div class="story__text fade-in" data-delay="200">
							<p>
								Я&nbsp;люблю своё дело. Люблю работать с&nbsp;разными форматами&nbsp;&mdash; от&nbsp;капкейков
								до&nbsp;сложных десертов. Но&nbsp;самое главное&nbsp;&mdash; я&nbsp;люблю доводить каждое изделие
								до&nbsp;совершенства. Если что-то пошло не&nbsp;так&nbsp;&mdash; цвет не&nbsp;тот, крем лёг
								неровно,&nbsp;&mdash; я&nbsp;переделаю столько раз, сколько потребуется. Пока не&nbsp;скажу: &laquo;Вот
								это оно&raquo;.
							</p>

							<p>
								За&nbsp;моими тортами&nbsp;&mdash; годы обучения и&nbsp;практики, множество курсов и&nbsp;постоянное
								желание становиться лучше.&nbsp;2019 год&nbsp;&mdash; диплом, 3&ndash;4 категория и&nbsp;понимание:
								в&nbsp;этом деле невозможно остановиться.
							</p>

							<p>
								Для меня важно, чтобы вы&nbsp;чувствовали себя спокойно и&nbsp;уверенно, доверяя мне свой праздник.
								А&nbsp;значит, моя работа должна быть безупречной. Не&nbsp;потому что я&nbsp;&laquo;дипломированный
								специалист&raquo;. А&nbsp;потому что я&nbsp;уважаю своё дело, продукты и&nbsp;вас&nbsp;&mdash; тех, кто
								приходит ко&nbsp;мне за&nbsp;сладким чудом.
							</p>
					</div>
				</article>
			</li>

			<li>
				<article class="story__chapter">
					<h3 class="story__title fade-in" data-delay="400">
							От&nbsp;детской мечты к&nbsp;любимому делу
					</h3>

					<figure class="story__image image-slot preloader-block  fade-in" data-delay="800">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-me/about-me-chapter-2.webp" width="453" height="550"
								alt="Дядя дарит девочке книгу" loading="lazy">
					</figure>

					<div class="story__text fade-in" data-delay="200">
							<p>
								Всё началось с&nbsp;книги. Мне было 10&nbsp;лет, когда дядя подарил мне кулинарную книгу. Я&nbsp;помню
								её&nbsp;до&nbsp;сих пор: шершавые страницы, запах старой бумаги и&nbsp;картинки, которые я&nbsp;могла
								рассматривать часами. Я&nbsp;перечитывала рецепты как сказки, перерисовывала торты в&nbsp;тетрадку
								и&nbsp;мечтала: когда-нибудь я&nbsp;тоже так смогу.
							</p>

							<p>
								Но&nbsp;жизнь&nbsp;&mdash; она ведь не&nbsp;всегда идёт по&nbsp;плану. Кондитерское дело оставалось
								мечтой, но&nbsp;я&nbsp;не&nbsp;переставала
								готовить. Для семьи, для родных, для друзей&nbsp;&mdash; чтобы выразить свою любовь и&nbsp;тепло через
								творения, через
								вкус . Я&nbsp;пекла торты на&nbsp;дни рождения, украшала десерты к&nbsp;праздникам и&nbsp;дарила близким
								кусочек себя. Так я
								училась, пробовала, ошибалась и&nbsp;снова пробовала. А&nbsp;ещё я&nbsp;растила двоих детей,
								и&nbsp;каждый раз, когда они
								просили &laquo;что-нибудь вкусненькое&raquo;, я&nbsp;понимала: это моё.
							</p>

							<p>
								Моя мама всю жизнь проработала поваром. Она не&nbsp;учила меня кондитерскому искусству напрямую,
								но&nbsp;она научила меня другому: чистоте на&nbsp;кухне, правильному отношению к&nbsp;продуктам
								и&nbsp;главному&nbsp;&mdash; тому, что клиенту должно быть хорошо и&nbsp;вкусно. Она показывала это
								своим примером. И&nbsp;этот урок я&nbsp;пронесла через всю жизнь.
							</p>

							<p>
								Когда дети выросли и&nbsp;стали на&nbsp;ноги, у&nbsp;меня появилось время и&nbsp;силы полностью
								посвятить себя тому, что я
								так любила все эти годы. Я&nbsp;наконец-то могла заниматься этим каждый день, не&nbsp;откладывая
								на&nbsp;потом, а
								просто&nbsp;&mdash; делая. И&nbsp;теперь я&nbsp;точно знаю: всё, что было&nbsp;до,&nbsp;&mdash;
								не&nbsp;зря. Это и&nbsp;привело меня к&nbsp;тому, кто я&nbsp;есть
								сегодня, и&nbsp;к&nbsp;тем, кто доверяет мне свои праздники. Спасибо, что вы&nbsp;со&nbsp;мной.
							</p>
					</div>
				</article>
			</li>

			<li>
				<article class="story__chapter">
					<h3 class="story__title fade-in" data-delay="400">
							Глаза, в&nbsp;которых свет...
					</h3>

					<figure class="story__image image-slot preloader-block  fade-in" data-delay="800">
							<img class="story__image" src="<?php echo get_template_directory_uri(); ?>/assets/images/about-me/about-me-chapter-3.webp" width="330" height="330"
								alt="Я со своей дочкой" loading="lazy">
					</figure>

					<div class="story__text fade-in" data-delay="200">
							<p>
								Я&nbsp;мама двоих детей. Один уже взрослый, надёжная сила и&nbsp;опора для меня и&nbsp;не&nbsp;только.
								Дочь уже в&nbsp;старших классах,
								и&nbsp;я&nbsp;вижу, как она становится самостоятельной. Это большая гордость&nbsp;&mdash; наблюдать, как
								твои дети растут.
							</p>

							<p>
								И, наверное, именно поэтому я&nbsp;особенно трепетно отношусь к&nbsp;детским заказам. Я&nbsp;понимаю,
								насколько важен каждый праздник для ребёнка. Каждый торт&nbsp;&mdash; это не&nbsp;просто десерт, это
								часть их&nbsp;воспоминаний, их&nbsp;детства. Поэтому я&nbsp;вкладываю в&nbsp;них всю свою нежность, всё
								тепло и&nbsp;заботу. И&nbsp;самая большая награда для меня&nbsp;&mdash; видеть счастливые глаза ребёнка,
								который смотрит на&nbsp;свой торт, и&nbsp;этот взгляд говорит больше любых слов.
							</p>
					</div>
				</article>
			</li>

			<li>
				<article class="story__chapter">
					<h3 class="story__title fade-in" data-delay="400">
							Внимание к&nbsp;деталям
					</h3>

					<figure class="story__image image-slot preloader-block fade-in" data-delay="800">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-me/about-me-chapter-4.webp" width="500" height="400"
								alt="Процесс декорирования торта" loading="lazy">
					</figure>

					<div class="story__text fade-in" data-delay="200">
							<p>
								Когда я&nbsp;берусь за&nbsp;заказ, я&nbsp;продумываю всё заранее: вкусы, текстуры, цвета, декор.
								И&nbsp;не&nbsp;потому что я&nbsp;перфекционистка (хотя это тоже), а&nbsp;потому что каждая мелочь влияет
								на&nbsp;результат. Неправильная температура шоколада, чуть жиже крем, неточный оттенок&nbsp;&mdash;
								и&nbsp;торт уже не&nbsp;тот.
							</p>

							<p>
								Поэтому я&nbsp;всегда тестирую новые рецепты, перепроверяю пропорции, подбираю ингредиенты, которые
								дадут нужный вкус и&nbsp;консистенцию. Я&nbsp;не&nbsp;люблю сюрпризов, которые могут испортить праздник.
								Особенно, если заказ для ребёнка.
							</p>

							<p>
								Внимание к&nbsp;деталям для меня&nbsp;&mdash; это способ сказать: &laquo;Я&nbsp;ценю ваше доверие.
								Я&nbsp;помню, что за&nbsp;каждым заказом стоит праздник, улыбка, ожидание. И&nbsp;я&nbsp;сделаю всё,
								чтобы оправдать его&raquo;.
							</p>
					</div>
				</article>
			</li>

			<li>
				<article class="story__chapter">
						<h3 class="story__title fade-in" data-delay="400">
							С&nbsp;заботой о&nbsp;вас
						</h3>

						<figure class="story__image image-slot preloader-block fade-in" data-delay="800">
							<img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-me/about-me-chapter-5.webp" width="278" height="400"
								alt="Готовый торт у Инны в руках" loading="lazy">
						</figure>

						<div class="story__text fade-in" data-delay="200">
							<p>
								Для меня важно, чтобы каждый торт был не&nbsp;только красивым, но&nbsp;и&nbsp;вкусным, свежим
								и&nbsp;безопасным. Поэтому я&nbsp;всегда использую только свежие продукты, проверенные рецепты
								и&nbsp;внимательно слежу за&nbsp;сроками и&nbsp;условиями хранения. Я&nbsp;знаю, что вы&nbsp;доверяете
								мне самое дорогое&nbsp;&mdash; свои праздники и&nbsp;близких людей, и&nbsp;я&nbsp;не&nbsp;подведу.
							</p>

							<p>
								Для меня каждый заказ&nbsp;&mdash; это не&nbsp;просто работа. Это возможность подарить частичку тепла,
								порадовать и&nbsp;сделать день особенным. Я&nbsp;помню, что за&nbsp;каждым тортом стоят эмоции, ожидание
								и&nbsp;улыбки. И&nbsp;я&nbsp;делаю всё, чтобы они были искренними.
							</p>

							<p>
								Спасибо, что выбираете меня. Спасибо, что доверяете мне свои праздники. Я&nbsp;всегда рядом&nbsp;&mdash;
								чтобы сделать ваш мир чуточку слаще.
							</p>
						</div>
				</article>
			</li>
		</ul>
	</section>

	<section class="blog container" aria-labelledby="blog-title">
		<?php
			$blog_query = new WP_Query( [
				'post_type'           => 'post',
				'posts_per_page'      => -1,
				'ignore_sticky_posts' => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'no_found_rows'       => true,
			] );
		?>

		<h2 class="blog__title h2" id="blog-title">
			<span class="fade-in" data-delay="400">
				 <?php echo esc_html( get_field( 'blog_heading', get_settings_page_id() ) ); ?>
			</span>
		</h2>

		<?php if ( $blog_query->have_posts() ) : ?>
			<ul class="blog__list" data-js-blog-list>
				<?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>

					<li <?php echo $blog_query->current_post >= 3 ? ' class="hidden"' : ''; ?>>
						<section class="current-topic fade-in" data-delay="400">
							<h3 class="visually-hidden">
								<span>Запись из блога Инны Чаплиной на сайте tortInka от </span>

								<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>">
									<?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?>
								</time>
							</h3>

							<article class="current-topic__post">
								<header class="current-topic__header fade-in" data-delay="400">
									<h4 class="current-topic__title">
										<span class="visually-hidden">Запись из блога Инны Чаплиной на сайте tortInka от</span>

										<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>">
											<?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?>
										</time>

										<?php if ( get_the_title() ) : ?>
											<span class="tooltip">
												<button class="tooltip__trigger" type="button" aria-describedby="topic-tooltip-<?php the_ID(); ?>">
													<svg width="18" height="18" aria-hidden="true" focusable="false">
														<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#info-icon"></use>
													</svg>

													<span class="visually-hidden">Заголовок записи</span>
												</button>

												<span class="tooltip__content" role="tooltip" id="topic-tooltip-<?php the_ID(); ?>">
													<?php echo esc_html( get_the_title() ); ?>
												</span>
											</span>
										<?php endif; ?>
									</h4>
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
									<?php the_content(); ?>

									<?php $topic_signature = has_excerpt() ? get_the_excerpt() : 'Таинственный незнакомец...'; ?>

									<p class="current-topic__text-author fade-in" data-delay="700">
										<?php echo esc_html( $topic_signature ); ?>
									</p>
								</div>

								<?php if ( comments_open() ) : ?>
									<div class="current-topic__action fade-in" data-delay="400">
										<button class="button coffee-bg" type="button" title="Оставить комментарий"
											data-open-modal="commentModal" data-post-id="<?php the_ID(); ?>">
											Оставить комментарий
										</button>
									</div>
								<?php endif; ?>

								<?php
								$post_comments = get_comments( [
									'post_id' => get_the_ID(),
									'status'  => 'approve',
									'order'   => 'ASC',
								] );
								?>

								<?php if ( $post_comments ) : ?>
									<section class="current-topic__reviews fade-in" data-delay="400">
										<h5 class="visually-hidden">Комментарии к записи</h5>

										<ul class="reviews-list">
											<?php foreach ( $post_comments as $c ) : ?>
												<li class="reviews-list__item fade-in" data-delay="400">
													<figure>
														<blockquote class="reviews-list__text">
															<p>
																<?php echo nl2br( esc_html( $c->comment_content ) ); ?>
															</p>
														</blockquote>

														<figcaption class="reviews-list__author">
															<cite>
																<?php echo esc_html( $c->comment_author ); ?>
															</cite>&nbsp;&mdash;&nbsp;
															<time datetime="<?php echo esc_attr( get_comment_date( 'Y-m-d', $c ) ); ?>" class="reviews-list__date">
																<?php echo esc_html( get_comment_date( 'd.m.Y', $c ) ); ?>
															</time>
														</figcaption>
													</figure>
												</li>
											<?php endforeach; ?>
										</ul>
									</section>
								<?php endif; ?>
							</article>
						</section>
					</li>

				<?php endwhile; ?>
			</ul>

			<?php if ( $blog_query->post_count > 3 ) : ?>
				<button class="blog__add-button" type="button" data-js-blog-more data-step="3">
					<span>Читать больше записей</span>

					<svg width="40" height="40" aria-hidden="true" focusable="false">
						<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#down-arrow"></use>
					</svg>
				</button>
			<?php endif; ?>

			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p>Записей пока нет.</p>
		<?php endif; ?>
	</section>
	
</main>

<?php get_footer(); ?>