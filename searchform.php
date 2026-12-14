<?php if ( ! defined( 'ABSPATH' ) ) { exit; } $kv_sid = wp_unique_id( 'kv-s-' ); ?>
<form role="search" method="get" class="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr" for="<?php echo esc_attr( $kv_sid ); ?>"><?php esc_html_e( 'Tìm kiếm', 'khuongviet' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $kv_sid ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Tìm bài viết…', 'khuongviet' ); ?>">
	<button type="submit" aria-label="<?php esc_attr_e( 'Tìm', 'khuongviet' ); ?>"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
</form>
