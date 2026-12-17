<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) :
	the_post();
	$kv_cat      = kv_primary_cat();
	$kv_research = kv_is_research();
	?>
	<div class="wrap article">
		<div class="main-side">
			<article <?php post_class(); ?>>
				<div class="head">
					<?php kv_breadcrumbs(); ?>
					<?php if ( $kv_cat ) : ?><a class="cat" href="<?php echo esc_url( get_category_link( $kv_cat ) ); ?>"><?php echo esc_html( $kv_cat->name ); ?></a><?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<div class="meta">
						<?php echo kv_date(); // phpcs:ignore ?>
						<?php if ( $kv_research ) : ?>
							<?php $kv_au = wp_list_pluck( kv_research()['authors'], 'name' ); ?>
							<?php if ( $kv_au ) : ?><span class="dot"><?php echo esc_html( implode( ', ', $kv_au ) ); ?></span><?php endif; ?>
						<?php else : ?>
							<span class="dot"><?php the_author(); ?></span>
							<span class="dot"><?php echo esc_html( sprintf( __( '%d phút đọc', 'khuongviet' ), kv_read_time() ) ); ?></span>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( $kv_research ) { kv_research_block(); } ?>

				<?php if ( has_excerpt() && ! $kv_research ) : ?>
					<p class="entry" style="font-weight:600;color:var(--maroon)"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<?php
				// Ảnh đại diện: chỉ hiện nếu nội dung chưa có ảnh đó ở đầu bài
				if ( ! $kv_research && has_post_thumbnail() && false === strpos( get_the_content(), wp_get_attachment_url( get_post_thumbnail_id() ) ) ) :
					?>
					<figure class="lead-img">
						<?php the_post_thumbnail( 'large' ); ?>
						<?php if ( get_the_post_thumbnail_caption() ) : ?><figcaption><?php the_post_thumbnail_caption(); ?></figcaption><?php endif; ?>
					</figure>
				<?php endif; ?>

				<?php // Bài nghiên cứu chưa có file PDF: nội dung đã nằm trong khung tài liệu ở trên ?>
				<?php if ( ! $kv_research || '' !== kv_research()['pdf'] ) : ?>
				<div class="entry">
					<?php
					the_content();
					wp_link_pages( array( 'before' => '<nav class="nav-links">', 'after' => '</nav>' ) );
					?>
				</div>
				<?php endif; ?>

				<div class="share">
					<span><?php esc_html_e( 'Chia sẻ:', 'khuongviet' ); ?></span>
					<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener">Facebook</a>
					<a href="<?php echo esc_url( 'https://zalo.me/share?url=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener">Zalo</a>
					<button type="button" id="kv-copy"><span><?php esc_html_e( 'Sao chép liên kết', 'khuongviet' ); ?></span></button>
				</div>

				<?php if ( ! $kv_research ) { the_tags( '<div class="post-tags">', '', '</div>' ); } ?>

				<?php
				// Bài liên quan cùng chuyên mục
				if ( $kv_cat ) :
					$kv_rel = new WP_Query( array( 'cat' => $kv_cat->term_id, 'posts_per_page' => 3, 'post__not_in' => array( get_the_ID() ), 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
					if ( $kv_rel->have_posts() ) :
						?>
						<section class="related">
							<?php kv_sec_head( __( 'Bài cùng chuyên mục', 'khuongviet' ) ); ?>
							<div class="grid g3">
								<?php
								while ( $kv_rel->have_posts() ) {
									$kv_rel->the_post();
									kv_card( 'grid', array( 'cat' => false ) );
								}
								wp_reset_postdata();
								?>
							</div>
						</section>
						<?php
					endif;
				endif;

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</article>
			<?php get_sidebar(); ?>
		</div>
	</div>
	<?php
endwhile;
get_footer();
