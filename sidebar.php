<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<aside class="sidebar">
	<div class="sticky-side sidebar">
		<?php
		// Bài mới nhất
		$kv_latest = new WP_Query( array( 'posts_per_page' => 5, 'no_found_rows' => true, 'ignore_sticky_posts' => true, 'post__not_in' => is_singular() ? array( get_the_ID() ) : array() ) );
		if ( $kv_latest->have_posts() ) :
			?>
			<section class="widget">
				<h2 class="widget-title"><?php esc_html_e( 'Bài mới', 'khuongviet' ); ?></h2>
				<div class="list">
					<?php
					while ( $kv_latest->have_posts() ) {
						$kv_latest->the_post();
						kv_card( 'row', array( 'cat' => false ) );
					}
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
		<?php kv_notice_box( 5 ); ?>
		<?php if ( is_active_sidebar( 'sidebar-1' ) ) { dynamic_sidebar( 'sidebar-1' ); } ?>
	</div>
</aside>
