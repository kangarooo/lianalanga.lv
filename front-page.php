<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="saturs" class="site-main">
	<?php
	if ( 'page' === get_option( 'show_on_front' ) && have_posts() ) {
		the_post();
		/*
		 * Elementor's editor needs the_content() on the page. Use it whenever the page is
		 * built with Elementor, is open in the Elementor editor/preview, or has its own content.
		 * Only an empty, non-Elementor page falls back to the theme's default sections.
		 */
		if ( ll_is_elementor_page() || ll_is_elementor_preview() || '' !== trim( get_the_content() ) ) {
			the_content();
		} else {
			ll_render_front_defaults();
		}
	} else {
		ll_render_front_defaults();
	}
	?>
</main>
<?php
get_footer();
