<!DOCTYPE html>
<html <?php Backdrop\Attr\display( 'html' ); ?>>
<head>
<?php wp_head(); ?>
</head>
<body <?php Backdrop\Attr\display( 'body' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'splendid-portfolio' ); ?></a>

<?php
/*
 * The page skeleton comes from Chassis: `.app` wraps the page, and `.app-header`, `.app-nav`,
 * `.app-content` and `.app-footer` are its parts. Their look is set in `chassis.json`.
 * The header itself follows the original theme: a social strip on top, a masthead with the
 * logo and the primary menu, and a header-image hero with the site title and tagline.
 */
?>
<div class="app">

	<div id="social" class="social-navigation">
		<div class="social-navigation__inner">
			<?php $engine->display( 'nav/menu', 'social', [ 'location' => 'social' ] ); ?>
		</div>
	</div>

	<header id="masthead" class="app-header">
		<div class="app-header__inner">
			<div class="app-header__logo">
				<?php $site_title = get_bloginfo( 'name' ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php if ( has_site_icon() ) : ?>
						<img class="app-header__icon" src="<?php echo esc_url( get_site_icon_url( 270 ) ); ?>" alt="<?php echo esc_attr( $site_title ); ?>">
					<?php else : ?>
						<h2 class="app-header__first-letter" aria-hidden="true"><?php echo esc_html( substr( $site_title, 0, 1 ) ); ?></h2>
					<?php endif; ?>
				</a>
			</div>

			<?php $engine->display( 'nav/menu', 'primary', [ 'location' => 'primary' ] ); ?>

		</div>
	</header>

	<div class="header-image">
		<div class="header-image__branding">
			<?php Backdrop\Theme\Site\display_site_title( [
				'tag'   => is_front_page() ? 'h1' : 'p',
				'class' => 'header-image__title',
			] ); ?>
			<?php Backdrop\Theme\Site\display_site_description( [
				'tag'   => 'p',
				'class' => 'header-image__description',
			] ); ?>
		</div>
	</div>
