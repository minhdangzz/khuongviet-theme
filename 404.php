<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<header class="page-head">
	<div class="wrap">
		<h1><?php esc_html_e( 'Không tìm thấy trang', 'khuongviet' ); ?></h1>
		<div class="desc"><?php esc_html_e( 'Đường dẫn có thể đã thay đổi hoặc bài viết đã được gỡ. Mời bạn tìm lại hoặc trở về trang chủ.', 'khuongviet' ); ?></div>
		<div style="margin-top:16px;max-width:520px"><?php get_search_form(); ?></div>
		<p style="margin-top:16px"><a class="btn-main btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Về trang chủ', 'khuongviet' ); ?></a></p>
	</div>
</header>
<?php
get_footer();
