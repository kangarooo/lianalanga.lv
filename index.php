<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="saturs" class="site-main">
	<section class="section essays ll-archive">
		<div class="wrap">
			<div class="head-row"><div>
				<p class="kicker"><?php echo esc_html( ll_t( is_search() ? 'Meklēšana' : 'Publicistika' ) ); ?></p>
				<h1 class="archive-title" data-scramble><?php
					if ( is_search() ) { printf( esc_html( ll_t( 'Rezultāti: %s' ) ), esc_html( get_search_query() ) ); }
					elseif ( is_archive() ) { echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); }
					elseif ( is_home() && get_option( 'page_for_posts' ) ) { echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ); }
					else { echo 'Raksti'; }
				?></h1>
			</div><?php get_search_form(); ?></div>
			<?php if ( have_posts() ) : ?>
				<ul class="essay-grid">
					<?php while ( have_posts() ) : the_post(); ll_essay_card( ll_post_card( get_post() ) ); endwhile; ?>
				</ul>
				<div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '←', 'next_text' => '→' ) ); ?></div>
			<?php else : ?>
				<p class="lead-muted"><?php echo esc_html( ll_t( 'Nekas netika atrasts.' ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
