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
 * The header itself follows the original theme: a masthead with the site title
 * and tagline on one line and the primary menu, like Prismatic. The social
 * icons live in the footer.
 */
?>
<div class="app">

	<header id="masthead" class="app-header">
		<div class="app-header__inner">
			<div class="app-header__branding">
				<?php Backdrop\Theme\Site\display_site_title( [
					'tag'   => is_front_page() ? 'h1' : 'p',
					'class' => 'app-header__title',
				] ); ?>
				<?php Backdrop\Theme\Site\display_site_description( [
					'tag'   => 'p',
					'class' => 'app-header__tagline',
				] ); ?>
			</div>

			<?php $engine->display( 'nav/menu', 'primary', [ 'location' => 'primary' ] ); ?>

		</div>
	</header>
