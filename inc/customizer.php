<?php
/**
 * Giao diện → Tùy biến: các mục riêng của theme Khuông Việt
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Giá trị mặc định (theo nội dung trang khuongviet.com.vn) */
function kv_defaults() {
	return array(
		// Trang chủ – slug chuyên mục
		'kv_cat_hero'     => 'tin-tuc',
		'kv_cat_news'     => 'tin-tuc',
		'kv_cat_notice'   => 'thong-bao',
		'kv_cat_research' => 'nghien-cuu-trao-doi',
		'kv_cat_media'    => 'media',
		'kv_cats_trio1'   => 'chuyen-de, van-hoa, tu-van',
		'kv_cat_zen'      => 'thien-su-danh-lam',
		'kv_cats_trio2'   => 'giao-duc, lich-su-phat-giao, triet-hoc-phat-giao',
		'kv_tags'         => 'vien-truong, giao-duc, thong-bao, tu-van, hoc-vien-phat-giao',
		'kv_tags_title'   => 'Tin tức và sự kiện',
		'kv_pl_year'      => '',
		// Ấn phẩm
		'kv_pub_title'    => 'Ấn phẩm mới',
		'kv_pub1_img'     => KV_URI . '/assets/images/pubs/an-pham-1.jpg',
		'kv_pub1_url'     => 'https://online.fliphtml5.com/fftug/cyic/#p=1',
		'kv_pub1_name'    => 'Tạp chí Khuông Việt',
		'kv_pub2_img'     => KV_URI . '/assets/images/pubs/an-pham-2.jpg',
		'kv_pub2_url'     => 'https://online.fliphtml5.com/fftug/ayee/#p=1',
		'kv_pub2_name'    => 'Bản tin Viện Trần Nhân Tông',
		'kv_pub3_img'     => KV_URI . '/assets/images/pubs/an-pham-3.jpg',
		'kv_pub3_url'     => 'https://online.fliphtml5.com/fftug/zyet/#p=1',
		'kv_pub3_name'    => 'Tạp chí Nghiên cứu Phật học',
		// Chân trang
		'kv_ft_name'      => 'TẠP CHÍ ĐIỆN TỬ KHUÔNG VIỆT',
		'kv_ft_board'     => "Chủ tịch Hội đồng Biên tập: HT TS Thích Thanh Quyết\nTổng Biên tập: Quảng Tuệ Lương Gia Tĩnh\nPhó Tổng Biên tập: TT Thích Đạo Hiển",
		'kv_ft_license'   => "Giấy phép số: 522/GP-BTTTT do Bộ Thông Tin Và Truyền Thông cấp ngày 13/08/2021 (Giấy phép sửa đổi, bổ sung: 158/GP-BTTTT cấp ngày 25/3/2022)\nISSN: 1859-2511\nCơ quan chủ quản: Học viện Phật giáo Việt Nam tại Hà Nội",
		'kv_ft_address'   => "Tòa soạn: Học viện Phật giáo Việt Nam tại Hà Nội - Xã Phù Linh - Sóc Sơn - Hà Nội\nVăn phòng Hà Nội: 382 Tây Sơn - Đống Đa - Hà Nội",
		'kv_ft_email'     => 'tapchikhuongviet@gmail.com',
		'kv_ft_phone'     => '',
		'kv_ft_copy'      => 'Ghi rõ nguồn “Tạp chí điện tử Khuông Việt” khi phát hành lại thông tin từ website này.',
		'kv_fb'           => '',
		'kv_yt'           => '',
	);
}

/** Lấy giá trị tùy biến kèm mặc định */
function kv_mod( $key ) {
	$d = kv_defaults();
	return get_theme_mod( $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/** In văn bản nhiều dòng, in đậm phần trước dấu “:” */
function kv_lines( $text ) {
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) { continue; }
		$parts = explode( ':', $line, 2 );
		if ( 2 === count( $parts ) ) {
			echo '<p><b>' . esc_html( trim( $parts[0] ) ) . '</b>: ' . esc_html( trim( $parts[1] ) ) . '</p>';
		} else {
			echo '<p>' . esc_html( $line ) . '</p>';
		}
	}
}

add_action( 'customize_register', function ( $wp ) {
	$d = kv_defaults();

	$add = function ( $id, $label, $section, $type = 'text', $desc = '' ) use ( $wp, $d ) {
		$san = 'sanitize_text_field';
		if ( 'textarea' === $type ) { $san = 'sanitize_textarea_field'; }
		if ( 'url' === $type || 'image' === $type ) { $san = 'esc_url_raw'; }
		if ( 'email' === $type ) { $san = 'sanitize_email'; }
		$wp->add_setting( $id, array( 'default' => isset( $d[ $id ] ) ? $d[ $id ] : '', 'sanitize_callback' => $san, 'transport' => 'refresh' ) );
		if ( 'image' === $type ) {
			$wp->add_control( new WP_Customize_Image_Control( $wp, $id, array( 'label' => $label, 'section' => $section, 'description' => $desc ) ) );
		} else {
			$wp->add_control( $id, array( 'label' => $label, 'section' => $section, 'type' => $type, 'description' => $desc ) );
		}
	};

	$wp->add_panel( 'kv_panel', array( 'title' => 'Khuông Việt', 'priority' => 30 ) );

	/* Trang chủ */
	$wp->add_section( 'kv_home', array( 'title' => 'Trang chủ – chuyên mục', 'panel' => 'kv_panel', 'description' => 'Nhập “đường dẫn tĩnh” (slug) của chuyên mục, xem trong Bài viết → Chuyên mục. Để trống để ẩn khối.' ) );
	$add( 'kv_cat_hero', 'Tin nổi bật đầu trang (để trống = mọi bài mới nhất)', 'kv_home' );
	$add( 'kv_cat_news', 'Khối “Tin tức và sự kiện”', 'kv_home' );
	$add( 'kv_cat_notice', 'Khối “Thông báo” (cột phải)', 'kv_home' );
	$add( 'kv_cat_research', 'Khối nổi bật nền vàng (Nghiên cứu – Trao đổi)', 'kv_home' );
	$add( 'kv_cat_media', 'Khối video nền nâu (Media)', 'kv_home' );
	$add( 'kv_cats_trio1', 'Hàng 3 cột thứ nhất', 'kv_home', 'text', 'Ba slug, cách nhau bằng dấu phẩy.' );
	$add( 'kv_cat_zen', 'Khối cạnh Ấn phẩm (Thiền sư – Danh lam)', 'kv_home' );
	$add( 'kv_cats_trio2', 'Hàng 3 cột thứ hai', 'kv_home', 'text', 'Ba slug, cách nhau bằng dấu phẩy.' );
	$add( 'kv_tags_title', 'Tiêu đề dải chủ đề dưới menu', 'kv_home' );
	$add( 'kv_tags', 'Dải chủ đề dưới menu (slug chuyên mục)', 'kv_home', 'text', 'Cách nhau bằng dấu phẩy.' );
	$add( 'kv_pl_year', 'Năm Phật lịch hiển thị (để trống = tự tính)', 'kv_home' );

	/* Ấn phẩm */
	$wp->add_section( 'kv_pubs', array( 'title' => 'Ấn phẩm / Thư viện', 'panel' => 'kv_panel' ) );
	$add( 'kv_pub_title', 'Tiêu đề khối', 'kv_pubs' );
	for ( $i = 1; $i <= 3; $i++ ) {
		$add( "kv_pub{$i}_img", "Ấn phẩm {$i} – ảnh bìa", 'kv_pubs', 'image' );
		$add( "kv_pub{$i}_name", "Ấn phẩm {$i} – tên", 'kv_pubs' );
		$add( "kv_pub{$i}_url", "Ấn phẩm {$i} – liên kết đọc", 'kv_pubs', 'url' );
	}

	/* Chân trang */
	$wp->add_section( 'kv_footer', array( 'title' => 'Chân trang & liên hệ', 'panel' => 'kv_panel', 'description' => 'Mỗi dòng một mục. Phần trước dấu “:” sẽ được in đậm.' ) );
	$add( 'kv_ft_name', 'Tên tạp chí', 'kv_footer' );
	$add( 'kv_ft_board', 'Ban biên tập', 'kv_footer', 'textarea' );
	$add( 'kv_ft_license', 'Giấy phép & cơ quan chủ quản', 'kv_footer', 'textarea' );
	$add( 'kv_ft_address', 'Địa chỉ', 'kv_footer', 'textarea' );
	$add( 'kv_ft_email', 'Email', 'kv_footer', 'email' );
	$add( 'kv_ft_phone', 'Điện thoại', 'kv_footer' );
	$add( 'kv_fb', 'Fanpage Facebook (URL)', 'kv_footer', 'url' );
	$add( 'kv_yt', 'Kênh YouTube (URL)', 'kv_footer', 'url' );
	$add( 'kv_ft_copy', 'Dòng bản quyền cuối trang', 'kv_footer', 'textarea' );
} );
