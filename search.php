<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
global $wp_query;
?>
<header class="page-head">
	<div class="wrap">
		<?php kv_breadcrumbs(); ?>
		<h1><?php echo esc_html( sprintf( __( 'Kết quả cho “%s”', 'khuongviet' ), get_search_query() ) ); ?></h1>
		<div class="desc"><?php echo esc_html( sprintf( __( 'Tìm thấy %d bài viết', 'khuongviet' ), (int) $wp_query->found_posts ) ); ?></div>
		<div style="margin-top:16px;max-width:520px"><?php get_search_form(); ?></div>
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
