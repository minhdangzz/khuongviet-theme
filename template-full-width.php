<?php
/**
 * Template Name: Toàn chiều rộng (không cột phải)
 * Template Post Type: page, post
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head"><div class="wrap"><?php kv_breadcrumbs(); ?><h1><?php the_title(); ?></h1></div></header>
	<div class="wrap article"><article <?php post_class(); ?>><div class="entry" style="max-width:none"><?php the_content(); ?></div></article></div>
	<?php
endwhile;
get_footer();
