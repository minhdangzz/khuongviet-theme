<?php
/** Mẫu dự phòng (trang Bài viết, lưu trữ…) */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<header class="page-head">
	<div class="wrap">
		<?php kv_breadcrumbs(); ?>
		<h1><?php echo is_home() && get_option( 'page_for_posts' ) ? esc_html( get_the_title( get_option( 'page_for_posts' ) ) ) : esc_html__( 'Bài viết mới', 'khuongviet' ); ?></h1>
	</div>
</header>
<div class="wrap sec">
	<div class="main-side">
		<div><?php get_template_part( 'template-parts/archive-loop' ); ?></div>
		<?php get_sidebar(); ?>
	</div>
</div>
<?php
get_footer();
