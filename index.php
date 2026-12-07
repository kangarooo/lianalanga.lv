<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="saturs" class="site-main">
	<section class="section essays ll-archive">
		<div class="wrap">
			<div class="head-row"><div>
				<p class="kicker"><?php echo is_search() ? 'Meklēšana' : 'Publicistika'; ?></p>
				<h1 class="archive-title" data-scramble><?php
					if ( is_search() ) { printf( 'Rezultāti: %s', esc_html( get_search_query() ) ); }
					elseif ( is_archive() ) { echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); }
					elseif ( is_home() && get_option( 'page_for_posts' ) ) { echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ); }
					else { echo 'Raksti'; }
				?></h1>
			</div><?php get_search_form(); ?></div>
			<?php if ( have_posts() ) : ?>
				<ul class="essay-grid">
					<?php while ( have_posts() ) : the_post(); $cats = get_the_category(); ?>
						<li><a class="essay spot" href="<?php the_permalink(); ?>">
							<span class="src"><?php echo esc_html( $cats ? $cats[0]->name : get_the_date( 'Y' ) ); ?></span>
							<span class="t"><?php echo esc_html( preg_replace( '/^Liāna Langa:\s*/u', '', get_the_title() ) ); ?></span>
							<span class="go">Lasīt rakstu</span>
						</a></li>
					<?php endwhile; ?>
				</ul>
				<div class="pagination"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '←', 'next_text' => '→' ) ); ?></div>
			<?php else : ?>
				<p class="lead-muted">Nekas netika atrasts.</p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
