<?php
/** Danh sách bài cho chuyên mục, thẻ, tác giả, tìm kiếm */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( have_posts() ) :
	$kv_first = ! is_paged() && ! is_search();
	echo '<div class="archive-list">';
	while ( have_posts() ) {
		the_post();
		if ( $kv_first ) {
			echo '<div style="padding-bottom:22px">';
			kv_card( 'over', array( 'tag' => 'h2', 'excerpt' => true, 'cat' => false ) );
			echo '</div>';
			$kv_first = false;
			continue;
		}
		kv_card( 'row', array( 'excerpt' => true, 'size' => 'kv-card', 'cat' => is_search() || ! is_category() ) );
	}
	echo '</div>';
	the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '‹', 'next_text' => '›', 'screen_reader_text' => __( 'Trang', 'khuongviet' ) ) );
else :
	?>
	<div class="entry">
		<p><?php esc_html_e( 'Chưa có bài viết phù hợp. Bạn thử tìm với từ khóa khác:', 'khuongviet' ); ?></p>
		<?php get_search_form(); ?>
	</div>
	<?php
endif;
