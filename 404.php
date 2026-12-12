<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="saturs" class="site-main">
	<section class="section">
		<div class="wrap">
			<p class="kicker">404</p>
			<h1 class="archive-title" data-scramble><?php echo esc_html( ll_t( 'Lapa nav atrasta' ) ); ?></h1>
			<p class="lead-muted"><?php echo esc_html( ll_t( 'Iespējams, tā ir pārvietota. Atgriezies sākumlapā vai meklē rakstu.' ) ); ?></p>
			<p><a class="btn btn-solid" href="<?php echo esc_url( home_url( '/' ) ); ?>" data-magnet><?php echo esc_html( ll_t( 'Uz sākumlapu' ) ); ?></a></p>
			<?php get_search_form(); ?>
		</div>
	</section>
</main>
<?php
get_footer();
