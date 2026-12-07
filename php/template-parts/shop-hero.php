		<section class="hero hero-shop" aria-labelledby="hero-title">
			<h1 class="visually-hidden">Товары на сайте tortInka.Торты в Гомеле</h1>

			<div class="parallax-bg parallax-bg--main"
				style="background: url('<?php echo esc_url( get_field('shop_hero_bg_image_main' , get_settings_page_id())); ?>') no-repeat top center / cover;">
			</div>

			<div class="parallax-bg parallax-bg--secondary"
				style="background: url('<?php echo esc_url( get_field('shop_hero_bg_image_paralax' , get_settings_page_id())); ?>') no-repeat top center / cover;">
			</div>

			<div class="container">
				<div class="hero__body">
					<h2 class="hero__title hero__title--shop-page h1" id="hero-title">
						<!-- Добро пожаловать в&nbsp;музей вкусов -->
						 <?php the_field('shop_page_hero_title' , get_settings_page_id()); ?>
					</h2>

					<div class="hero__text hero__text--shop-page">
						<p>
							<!-- Здесь вы&nbsp;можете найти свой идеальный торт и&nbsp;почувствовать тепло ручной работы -->
						 <?php the_field('shop_page_hero_text' , get_settings_page_id()); ?>
						</p>
					</div>
				</div>
			</div>
		</section>