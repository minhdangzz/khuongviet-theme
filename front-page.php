<?php
/**
 * Trang chủ dạng tạp chí. Các chuyên mục chỉnh trong Giao diện → Tùy biến → Khuông Việt.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

// Nếu đặt “Trang chủ hiển thị: một trang tĩnh” mà muốn dùng nội dung trang đó, chọn mẫu trang khác.
get_header();

/* ---------- 1. Tin nổi bật ---------- */
$hero_slug = kv_mod( 'kv_cat_hero' );
$sticky    = get_option( 'sticky_posts' );
$hero_args = array( 'posts_per_page' => 5, 'no_found_rows' => true, 'ignore_sticky_posts' => true );
if ( $sticky ) {
	// Bài “ghim” (Đăng → Ghim bài) luôn lên vị trí lớn nhất.
	$hero_args['post__in'] = array_slice( array_reverse( $sticky ), 0, 1 );
	$pin                   = new WP_Query( $hero_args );
	kv_seen( wp_list_pluck( $pin->posts, 'ID' ) );
	$rest       = kv_query( $hero_slug, 4 );
	if ( ! $rest ) { $rest = kv_query( '', 4 ); }
	$hero_posts = array_merge( $pin->posts, $rest ? $rest->posts : array() );
} else {
	$q = kv_query( $hero_slug, 5 );
	if ( ! $q || ! $q->have_posts() ) { $q = kv_query( '', 5 ); }
	$hero_posts = $q->posts;
}

if ( $hero_posts ) :
	global $post;
	?>
	<section class="wrap hero" aria-label="<?php esc_attr_e( 'Tin nổi bật', 'khuongviet' ); ?>">
		<?php
		$post = array_shift( $hero_posts ); // phpcs:ignore
		setup_postdata( $post );
		kv_card( 'over', array( 'tag' => 'h2', 'excerpt' => true ) );
		?>
		<div class="side">
			<?php
			foreach ( $hero_posts as $post ) { // phpcs:ignore
				setup_postdata( $post );
				kv_card( 'row', array( 'cat' => false ) );
			}
			wp_reset_postdata();
			?>
		</div>
	</section>
<?php endif; ?>

<?php
/* ---------- 2. Tin tức và sự kiện + Thông báo ---------- */
$news = kv_query( kv_mod( 'kv_cat_news' ), 6 );
if ( $news && $news->have_posts() ) :
	?>
	<section class="wrap sec">
		<div class="main-side">
			<div>
				<?php kv_sec_head( __( 'Tin tức và sự kiện', 'khuongviet' ), kv_mod( 'kv_cat_news' ) ); ?>
				<div class="grid g3">
					<?php
					while ( $news->have_posts() ) {
						$news->the_post();
						kv_card( 'grid', array( 'cat' => false ) );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
			<aside class="sidebar">
				<?php kv_notice_box( 7 ); ?>
				<?php if ( is_active_sidebar( 'home-side' ) ) { dynamic_sidebar( 'home-side' ); } ?>
			</aside>
		</div>
	</section>
<?php endif; ?>

<?php
/* ---------- 3. Nghiên cứu – Trao đổi (nền vàng nhạt) ---------- */
$rs_slug = kv_mod( 'kv_cat_research' );
$rs      = kv_query( $rs_slug, 5 );
if ( $rs && $rs->have_posts() ) :
	?>
	<section class="band band-tint">
		<div class="wrap">
			<?php kv_sec_head( '', $rs_slug ); ?>
			<div class="feature">
				<div class="lead">
					<?php
					$rs->the_post();
					kv_card( 'grid', array( 'excerpt' => true, 'cat' => false, 'size' => 'kv-hero' ) );
					?>
				</div>
				<div class="list">
					<?php
					while ( $rs->have_posts() ) {
						$rs->the_post();
						kv_card( 'row', array( 'cat' => false ) );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
/* ---------- 4. Media (nền nâu) ---------- */
$md_slug = kv_mod( 'kv_cat_media' );
$md      = kv_query( $md_slug, 4 );
if ( $md && $md->have_posts() ) :
	?>
	<section class="band band-dark">
		<div class="wrap">
			<?php kv_sec_head( '', $md_slug ); ?>
			<div class="grid g4">
				<?php
				while ( $md->have_posts() ) {
					$md->the_post();
					kv_card( 'grid', array( 'cat' => false ) );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
/* ---------- 5. Hàng 3 cột (Chuyên đề · Văn hóa · Tư vấn) ---------- */
kv_home_trio( kv_mod( 'kv_cats_trio1' ) );
?>

<?php
/* ---------- 6. Ấn phẩm + Thiền sư – Danh lam ---------- */
$pubs = array();
for ( $i = 1; $i <= 3; $i++ ) {
	if ( kv_mod( "kv_pub{$i}_img" ) ) {
		$pubs[] = array( kv_mod( "kv_pub{$i}_img" ), kv_mod( "kv_pub{$i}_url" ), kv_mod( "kv_pub{$i}_name" ) );
	}
}
$zen_slug = kv_mod( 'kv_cat_zen' );
$zen      = kv_query( $zen_slug, 5 );
if ( $pubs || ( $zen && $zen->have_posts() ) ) :
	?>
	<section class="band band-tint" id="an-pham">
		<div class="wrap feature">
			<?php if ( $pubs ) : ?>
				<div>
					<?php kv_sec_head( kv_mod( 'kv_pub_title' ) ); ?>
					<div class="pubs">
						<?php foreach ( $pubs as $p ) : ?>
							<a class="pub" href="<?php echo esc_url( $p[1] ? $p[1] : '#' ); ?>" target="_blank" rel="noopener">
								<span class="cover"><img src="<?php echo esc_url( $p[0] ); ?>" alt="<?php echo esc_attr( $p[2] ); ?>" loading="lazy"></span>
								<span><?php echo esc_html( $p[2] ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
			<?php if ( $zen && $zen->have_posts() ) : ?>
				<div>
					<?php kv_sec_head( '', $zen_slug ); ?>
					<div class="list">
						<?php
						while ( $zen->have_posts() ) {
							$zen->the_post();
							kv_card( 'row', array( 'cat' => false ) );
						}
						wp_reset_postdata();
						?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<?php
/* ---------- 7. Hàng 3 cột (Giáo dục · Lịch sử · Triết học) ---------- */
kv_home_trio( kv_mod( 'kv_cats_trio2' ) );

get_footer();
