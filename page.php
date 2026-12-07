<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="saturs" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php if ( ll_is_elementor_page() ) : ?>
			<?php the_content(); ?>
		<?php else : ?>
			<article <?php post_class( 'entry-wrap' ); ?>>
				<div class="wrap wrap--narrow">
					<header class="entry-head"><h1 class="entry-title" data-scramble><?php the_title(); ?></h1></header>
					<div class="entry"><?php the_content(); wp_link_pages(); ?></div>
				</div>
			</article>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
