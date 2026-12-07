<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="saturs" class="site-main">
	<?php
	if ( 'page' === get_option( 'show_on_front' ) && have_posts() ) {
		the_post();
		if ( ll_is_elementor_page() || '' !== trim( get_the_content() ) ) {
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
