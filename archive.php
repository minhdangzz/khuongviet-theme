<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<header class="page-head">
	<div class="wrap">
		<?php kv_breadcrumbs(); ?>
		<h1><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php the_archive_description( '<div class="desc">', '</div>' ); ?>
		<?php
		// Chuyên mục con
		if ( is_category() ) {
			$kv_kids = get_categories( array( 'parent' => get_queried_object_id(), 'hide_empty' => true ) );
			if ( $kv_kids ) {
				echo '<div class="post-tags" style="margin-top:14px">';
				foreach ( $kv_kids as $c ) {
					echo '<a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '</a>';
				}
				echo '</div>';
			}
		}
		?>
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
