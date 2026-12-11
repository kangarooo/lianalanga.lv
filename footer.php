<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div class="wrap footer-inner">
		<?php
		$ll_from = (int) get_theme_mod( 'll_year_from', 2025 );
		$ll_now  = (int) wp_date( 'Y' );
		$ll_year = ( $ll_from && $ll_from < $ll_now ) ? $ll_from . '–' . $ll_now : (string) $ll_now;
		$ll_note = get_theme_mod( 'll_copyright', 'Visas tiesības aizsargātas.' );
		?>
		<span>© <?php echo esc_html( $ll_year ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'Liāna Langa' ); ?><?php echo $ll_note ? '. ' . esc_html( $ll_note ) : ''; ?></span>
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
