	<footer id="colophon" class="app-footer">
		<div class="app-footer__inner container">
			<?php Backdrop\View\display( 'sidebar', 'footer', [ 'location' => 'footer' ] ); ?>
			<div class="app-footer__social">
				<?php Backdrop\View\display( 'nav/menu', 'social', [ 'location' => 'social' ] ); ?>
			</div>
			<?php SplendidPortfolio\Template\Footer::displayCredit(); ?>
		</div>
	</footer>

</div><!-- .app -->

<?php wp_footer(); ?>
</body>
</html>
