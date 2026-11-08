<?php
	$desktop_items = get_acf_nav_items( 'desktop_nav', 6 );
	if ( count( $desktop_items ) % 2 !== 0 ) {
		array_pop( $desktop_items ); 
	}

	$mobile_items = get_acf_nav_items( 'mobile_nav', 24 );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<link rel="icon" type="image/svg+xml" href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/favicon.svg">
	<meta property="og:title" content="tort1nka | Торты на заказ в Гомеле" />
	<meta property="og:description" content="🍰 Рукотворные шедевры для ваших праздников. Инна Чаплина — кондитер с душой в Гомеле. Свежие продукты, индивидуальный подход, любовь в каждой детали. Попробуйте счастье на вкус! ❤️">
	<meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/logo-og.png" />
	<meta property="og:url" content="<?php echo get_permalink(); ?>" />
	<meta property="og:type" content="website" />
	<meta property="og:image:width" content="1200" />
	<meta property="og:image:height" content="630" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<header class="header">
		<div class="container">
			<a class="header__logo logo" href="<?php echo esc_url( home_url() ); ?>">
				<img class="logo__image" src="<?php echo esc_url( get_field('header_logo_img' , get_settings_page_id() ) ); ?>" width="95" height="75" alt="Логотип tortInka">
			</a>

			<nav class="header__nav nav hidden-tablet">
				<ul class="nav__list">
						<?php foreach ( $desktop_items as $item ) : ?>
							<li>
								<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a>
							</li>
						<?php endforeach; ?>
				</ul>
			</nav>

			<div class="mobile-menu visible-tablet">
				<input id="menu-switch" type="checkbox">
				<label class="mobile-menu__burger" for="menu-switch">
					<svg class="mobile-menu__burger-open" width="36" height="36">
						<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#cake-button">
						</use>
					</svg>

					<svg class="mobile-menu__burger-close" width="44" height="44">
						<use xlink:href="<?php echo get_template_directory_uri(); ?>/assets/images/icons/sprite-icons.svg#close-circle-icon">
						</use>
					</svg>
				</label>

				<div class="mobile-menu__wrapper" onclick="document.getElementById('menu-switch').checked = false;">
					<nav class="mobile-menu__box"
						style="background:linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.8)), url(<?php echo esc_url( get_field('mobile_menu_bg_image' , get_settings_page_id() ) ); ?>) no-repeat right bottom / 250px 300px;">
						<ul class="nav__list">
							<?php foreach ( $mobile_items as $item ) : ?>
								<li>
									<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				</div>
			</div>

			<?php
				$social_list = get_field( 'header_social_list', get_settings_page_id() );

				if ( $social_list ) :

    			$social_items = [];

    			for ( $i = 1; $i <= 4; $i++ ) {

					$item = $social_list[ "header_social_item_{$i}" ] ?? '';

					if ( ! is_array( $item ) ) {
							continue;
					}

					$link  = $item[ "header_social_link_{$i}" ]  ?? '';
					$icon  = $item[ "header_social_icon_{$i}" ]  ?? '';
					$label = $item[ "header_social_label_{$i}" ] ?? '';

					if ( $link && $icon ) {
							$social_items[] = [
									'link'  => $link,
									'icon'  => $icon,
									'label' => $label,
							];
					}
    		}

    		if ( $social_items ) : ?>

					<ul class="header__soc1als visible-tablet">
							<?php foreach ( $social_items as $item ) : ?>

									<?php
									$icon_url = is_array( $item['icon'] )
											? ( $item['icon']['url'] ?? '' )
											: $item['icon'];
									?>

									<li>
											<a href="<?php echo esc_attr( $item['link'] ); ?>"
												aria-label="<?php echo esc_attr( $item['label'] ?: 'Социальная сеть' ); ?>"
												target="_blank"
												rel="noopener noreferrer">
													<img src="<?php echo esc_url( $icon_url ); ?>"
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
	</header>