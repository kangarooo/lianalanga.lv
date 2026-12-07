<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div class="wrap footer-inner">
		<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'Liāna Langa' ); ?></span>
		<span class="footer-links">
			<?php
			if ( ! ll_nav_links( 'footer' ) ) {
				$pp = get_privacy_policy_url();
				if ( $pp ) { echo '<a href="' . esc_url( $pp ) . '">Privātuma politika</a>'; }
			}
			?>
		</span>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
