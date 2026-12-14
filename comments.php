<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( post_password_required() ) { return; }
?>
<section class="comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<?php kv_sec_head( sprintf( __( 'Bình luận (%d)', 'khuongviet' ), get_comments_number() ) ); ?>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 44 ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php
	comment_form( array(
		'title_reply'  => __( 'Gửi bình luận', 'khuongviet' ),
		'label_submit' => __( 'Gửi', 'khuongviet' ),
	) );
	?>
</section>
