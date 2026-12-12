<?php
if ( ! defined( 'ABSPATH' ) || post_password_required() ) { return; }
?>
<section class="comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="sub"><?php echo esc_html( sprintf( ll_t( 'Komentāri (%d)' ), get_comments_number() ) ); ?></h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form( array( 'class_submit' => 'btn btn-solid' ) ); ?>
</section>
