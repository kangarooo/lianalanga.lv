<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="saturs" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php if ( ll_is_elementor_page() ) : the_content(); else : ?>
		<article <?php post_class( 'entry-wrap' ); ?>>
			<div class="wrap wrap--narrow">
				<header class="entry-head">
					<p class="kicker">
						<?php $cats = get_the_category(); if ( $cats ) { echo esc_html( $cats[0]->name ) . ' · '; } ?>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</p>
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?><figure class="entry-media"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
				<div class="entry"><?php the_content(); wp_link_pages(); ?></div>
				<nav class="entry-nav">
					<span><?php previous_post_link( '%link', '← %title' ); ?></span>
					<span><?php next_post_link( '%link', '%title →' ); ?></span>
				</nav>
				<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
			</div>
		</article>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
