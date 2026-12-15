<?php
/**
 * Hàm hiển thị dùng chung
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Logo: dùng logo trong Tùy biến, nếu chưa đặt thì dùng logo gốc đi kèm theme. */
function kv_logo( $class = 'brand' ) {
	echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home" aria-label="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		echo wp_get_attachment_image( $id, 'full', false, array( 'class' => 'custom-logo', 'alt' => get_bloginfo( 'name' ) ) );
	} else {
		echo '<img src="' . esc_url( KV_URI . '/assets/images/logo.png' ) . '" width="522" height="115" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
	}
	echo '</a>';
}

/** Năm Phật lịch (đổi sau Đại lễ Phật đản, khoảng tháng 5 dương lịch). Có thể ghi đè trong Tùy biến. */
function kv_buddhist_year() {
	$custom = trim( (string) get_theme_mod( 'kv_pl_year', '' ) );
	if ( '' !== $custom ) { return $custom; }
	$y = (int) current_time( 'Y' );
	$m = (int) current_time( 'n' );
	return (string) ( $m >= 6 ? $y + 544 : $y + 543 );
}

/** Chuyên mục chính của bài */
function kv_primary_cat( $post_id = null ) {
	$cats = get_the_category( $post_id );
	if ( empty( $cats ) ) { return null; }
	foreach ( $cats as $c ) {
		if ( 'uncategorized' !== $c->slug && 'khong-phan-loai' !== $c->slug ) { return $c; }
	}
	return $cats[0];
}

/** Ảnh đại diện; nếu bài không có, lấy ảnh đầu tiên trong nội dung; nếu vẫn không có thì hiện hình hoa sen. */
function kv_thumb( $size = 'kv-card', $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$alt     = the_title_attribute( array( 'echo' => false, 'post' => $post_id ) );
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array( 'alt' => $alt, 'loading' => 'lazy' ) );
	}
	$content = get_post_field( 'post_content', $post_id );
	if ( $content && preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $m ) ) {
		return '<img src="' . esc_url( $m[1] ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
	}
	return '<span class="noimg"><img src="' . esc_url( KV_URI . '/assets/images/lotus.svg' ) . '" alt=""></span>';
}

/** Có phải bài video (chuyên mục Media hoặc định dạng video / có nhúng YouTube) */
function kv_is_video( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$media   = get_theme_mod( 'kv_cat_media', 'media' );
	if ( $media && has_category( $media, $post_id ) ) { return true; }
	if ( 'video' === get_post_format( $post_id ) ) { return true; }
	return (bool) preg_match( '/youtube\.com|youtu\.be|<video/i', (string) get_post_field( 'post_content', $post_id ) );
}

/** Ngày đăng */
function kv_date( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return '<time datetime="' . esc_attr( get_the_date( 'c', $post_id ) ) . '">' . esc_html( get_the_date( 'd/m/Y', $post_id ) ) . '</time>';
}

/** Thời gian đọc */
function kv_read_time( $post_id = null ) {
	$text  = trim( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() ) ) );
	$words = '' === $text ? 0 : count( preg_split( '/\s+/u', $text ) );
	return max( 1, (int) ceil( $words / 230 ) );
}

/** Danh sách ID bài đã hiện trên trang chủ để không lặp lại */
function kv_seen( $ids = null ) {
	static $seen = array();
	if ( null !== $ids ) { $seen = array_merge( $seen, (array) $ids ); }
	return $seen;
}

/** Truy vấn bài theo slug chuyên mục */
function kv_query( $cat_slug, $n = 4, $exclude_seen = true ) {
	$args = array(
		'posts_per_page'      => $n,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $cat_slug ) {
		$cat = get_category_by_slug( $cat_slug );
		if ( ! $cat ) { return null; }
		$args['cat'] = $cat->term_id;
	}
	if ( $exclude_seen && kv_seen() ) {
		$args['post__not_in'] = kv_seen();
	}
	$q = new WP_Query( $args );
	kv_seen( wp_list_pluck( $q->posts, 'ID' ) );
	return $q;
}

/** Đầu mục khối: tiêu đề + “Xem tất cả” */
function kv_sec_head( $title, $cat_slug = '', $tag = 'h2' ) {
	$link = '';
	if ( $cat_slug ) {
		$cat = get_category_by_slug( $cat_slug );
		if ( $cat ) {
			$link = get_category_link( $cat );
			if ( ! $title ) { $title = $cat->name; }
		}
	}
	echo '<div class="sec-head"><' . $tag . '>' . ( $link ? '<a href="' . esc_url( $link ) . '">' . esc_html( $title ) . '</a>' : esc_html( $title ) ) . '</' . $tag . '>';
	if ( $link ) {
		echo '<a class="more" href="' . esc_url( $link ) . '">' . esc_html__( 'Xem tất cả', 'khuongviet' ) . '</a>';
	}
	echo '</div>';
}

/** Thẻ bài viết. $style: grid | row | over | text */
function kv_card( $style = 'grid', $args = array() ) {
	$args = wp_parse_args( $args, array(
		'size'    => 'grid' === $style ? 'kv-card' : ( 'over' === $style ? 'kv-hero' : 'kv-thumb' ),
		'excerpt' => false,
		'cat'     => true,
		'tag'     => 'h3',
	) );
	$cat   = $args['cat'] ? kv_primary_cat() : null;
	$link  = get_permalink();
	$title = get_the_title();
	$play  = kv_is_video() ? '<span class="play" aria-hidden="true"></span>' : '';
	$thumb = '<a class="thumb" href="' . esc_url( $link ) . '" tabindex="-1" aria-hidden="true">' . kv_thumb( $args['size'] ) . $play . '</a>';
	$catl  = $cat ? '<a class="cat" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>' : '';
	$head  = '<' . $args['tag'] . '><a href="' . esc_url( $link ) . '">' . esc_html( $title ) . '</a></' . $args['tag'] . '>';
	$meta  = '<div class="meta">' . kv_date() . '</div>';
	$exc   = $args['excerpt'] ? '<p class="excerpt">' . esc_html( wp_strip_all_tags( get_the_excerpt() ) ) . '</p>' : '';

	switch ( $style ) {
		case 'over':
			echo '<article class="card over">' . $thumb . '<div class="body">' . $catl . $head . $exc . $meta . '</div></article>';
			break;
		case 'row':
			echo '<article class="card row">' . $thumb . '<div>' . $catl . $head . $exc . $meta . '</div></article>';
			break;
		case 'text':
			echo '<article class="card">' . $catl . $head . $meta . '</article>';
			break;
		default:
			echo '<article class="card">' . $thumb . $catl . $head . $exc . $meta . '</article>';
	}
}

/** Đường dẫn vị trí (breadcrumb) */
function kv_breadcrumbs() {
	$sep = '<span class="sep" aria-hidden="true">/</span>';
	$out = '<nav class="crumbs" aria-label="' . esc_attr__( 'Vị trí', 'khuongviet' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Trang chủ', 'khuongviet' ) . '</a>';
	if ( is_singular( 'post' ) ) {
		$cat = kv_primary_cat();
		if ( $cat ) {
			foreach ( array_reverse( get_ancestors( $cat->term_id, 'category' ) ) as $a ) {
				$out .= $sep . '<a href="' . esc_url( get_category_link( $a ) ) . '">' . esc_html( get_cat_name( $a ) ) . '</a>';
			}
			$out .= $sep . '<a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
		}
	} elseif ( is_category() ) {
		$cat = get_queried_object();
		foreach ( array_reverse( get_ancestors( $cat->term_id, 'category' ) ) as $a ) {
			$out .= $sep . '<a href="' . esc_url( get_category_link( $a ) ) . '">' . esc_html( get_cat_name( $a ) ) . '</a>';
		}
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $a ) {
			$out .= $sep . '<a href="' . esc_url( get_permalink( $a ) ) . '">' . esc_html( get_the_title( $a ) ) . '</a>';
		}
	}
	$out .= '</nav>';
	echo $out; // phpcs:ignore -- đã escape từng phần
}

/**
 * Các mục của menu chính: tên hiện trên menu => các slug chuyên mục (dùng slug đầu tiên có trên trang).
 * Nếu chưa có chuyên mục nào, theme tự tạo chuyên mục mới theo tên và slug đầu tiên.
 */
function kv_menu_items() {
	return array(
		'Nghiên cứu trao đổi' => array( 'nghien-cuu-trao-doi' ),
		'Thiền sư danh lam'   => array( 'thien-su-danh-lam' ),
		'Phật học đời sống'   => array( 'phat-hoc-doi-song' ),
		'Văn hóa nghệ thuật'  => array( 'van-hoa-nghe-thuat', 'van-hoa' ),
		'Thuốc nam vườn nhà'  => array( 'thuoc-nam-vuon-nha' ),
		'Tin tức'             => array( 'tin-tuc' ),
		'Đào tạo'             => array( 'dao-tao', 'giao-duc' ),
		'Tư vấn'              => array( 'tu-van' ),
	);
}

/** Chuyên mục ứng với một mục menu */
function kv_menu_cat( $slugs ) {
	foreach ( $slugs as $s ) {
		$c = get_category_by_slug( $s );
		if ( $c ) { return $c; }
	}
	return null;
}

/** Tạo các chuyên mục còn thiếu cho menu (chạy một lần trong trang quản trị) */
function kv_ensure_menu_cats() {
	if ( get_option( 'kv_menu_cats' ) === 'v1' || ! current_user_can( 'manage_categories' ) ) { return; }
	foreach ( kv_menu_items() as $label => $slugs ) {
		if ( ! kv_menu_cat( $slugs ) ) {
			wp_insert_term( $label, 'category', array( 'slug' => $slugs[0] ) );
		}
	}
	update_option( 'kv_menu_cats', 'v1' );
}
add_action( 'admin_init', 'kv_ensure_menu_cats' );

/** Menu dự phòng khi chưa tạo menu riêng trong Giao diện → Menu */
function kv_fallback_menu() {
	echo '<ul class="menu"><li class="menu-item menu-item-home' . ( is_front_page() ? ' current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Trang chủ', 'khuongviet' ) . '</a></li>';
	$shown = 0;
	foreach ( kv_menu_items() as $label => $slugs ) {
		$c = kv_menu_cat( $slugs );
		if ( ! $c ) { continue; }
		$shown++;
		$cur = is_category( $c->term_id ) ? ' current-menu-item' : '';
		echo '<li class="menu-item' . $cur . '"><a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	if ( ! $shown ) {
		foreach ( get_categories( array( 'parent' => 0, 'number' => 9, 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true ) ) as $c ) {
			echo '<li class="menu-item"><a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '</a></li>';
		}
	}
	echo '</ul>';
}

/** Khối Thông báo dạng danh sách đánh số */
function kv_notice_box( $n = 6 ) {
	$slug = get_theme_mod( 'kv_cat_notice', 'thong-bao' );
	$cat  = $slug ? get_category_by_slug( $slug ) : null;
	if ( ! $cat ) { return; }
	$q = new WP_Query( array( 'cat' => $cat->term_id, 'posts_per_page' => $n, 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
	if ( ! $q->have_posts() ) { return; }
	echo '<section class="notice"><h2>' . esc_html( $cat->name ) . '</h2><ol>';
	while ( $q->have_posts() ) {
		$q->the_post();
		echo '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a><div class="meta">' . kv_date() . '</div></li>';
	}
	wp_reset_postdata();
	echo '</ol><a class="all" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html__( 'Xem tất cả thông báo', 'khuongviet' ) . ' →</a></section>';
}

/** Chuỗi slug ngăn cách bằng dấu phẩy → mảng */
function kv_slugs( $str ) {
	return array_filter( array_map( 'trim', explode( ',', (string) $str ) ) );
}

/** Hàng 3 cột chuyên mục trên trang chủ */
function kv_home_trio( $slugs_str ) {
	$cols = '';
	foreach ( array_slice( kv_slugs( $slugs_str ), 0, 3 ) as $slug ) {
		$q = kv_query( $slug, 4 );
		if ( ! $q || ! $q->have_posts() ) { continue; }
		ob_start();
		echo '<div class="col-cat">';
		kv_sec_head( '', $slug );
		$q->the_post();
		kv_card( 'grid', array( 'cat' => false ) );
		echo '<div class="list">';
		while ( $q->have_posts() ) {
			$q->the_post();
			kv_card( 'row', array( 'cat' => false ) );
		}
		echo '</div></div>';
		wp_reset_postdata();
		$cols .= ob_get_clean();
	}
	if ( $cols ) {
		echo '<section class="wrap sec"><div class="grid g3">' . $cols . '</div></section>'; // phpcs:ignore
	}
}
