<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div class="wrap footer-inner">
		<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'Liāna Langa' ); ?></span>
		<nav class="footer-links" aria-label="Kājenes izvēlne">
			<?php
			if ( ! ll_nav_links( 'footer' ) ) {
				foreach ( ll_footer_menu_items() as $path => $label ) {
					echo '<a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . '</a>';
				}
			}
			?>
		</nav>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
