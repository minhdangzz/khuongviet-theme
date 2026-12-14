<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<header class="page-head">
		<div class="wrap">
			<?php kv_breadcrumbs(); ?>
			<h1><?php the_title(); ?></h1>
		</div>
	</header>
	<div class="wrap article">
		<div class="main-side">
			<article <?php post_class(); ?>>
				<?php if ( has_post_thumbnail() ) : ?><figure class="lead-img"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?>
				<div class="entry"><?php the_content(); wp_link_pages(); ?></div>
				<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
			</article>
			<?php get_sidebar(); ?>
		</div>
	</div>
	<?php
endwhile;
get_footer();
