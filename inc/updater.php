<?php
/**
 * Tự cập nhật theme từ GitHub (không cần plugin).
 * Đọc file update.json đính kèm bản phát hành mới nhất trên GitHub; nếu version mới hơn bản đang cài,
 * WordPress sẽ hiện nút "Update" trong Bảng tin → Cập nhật.
 *
 * @package khuongviet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Nơi đọc thông tin bản mới: GitHub trước, jsDelivr dự phòng khi hosting không vào được GitHub. */
function kv_update_sources() {
	return array(
		'https://github.com/minhdangzz/khuongviet-theme/releases/latest/download/update.json',
		'https://raw.githubusercontent.com/minhdangzz/khuongviet-theme/main/update.json',
		'https://cdn.jsdelivr.net/gh/minhdangzz/khuongviet-theme@latest/update.json',
	);
}

/** Lấy thông tin bản mới (lưu tạm 6 giờ, lỗi mạng thì thử lại sau 1 giờ). */
function kv_update_info() {
	$info = get_site_transient( 'kv_update_info' );
	if ( false !== $info ) {
		return $info;
	}
	$info   = array();
	$errors = array();
	foreach ( kv_update_sources() as $url ) {
		$res = wp_remote_get( $url, array( 'timeout' => 8 ) );
		if ( is_wp_error( $res ) ) {
			$errors[] = wp_parse_url( $url, PHP_URL_HOST ) . ': ' . $res->get_error_message();
			continue;
		}
		$code = (int) wp_remote_retrieve_response_code( $res );
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( 200 === $code && is_array( $data ) && ! empty( $data['version'] ) && ! empty( $data['package'] ) ) {
			$info = $data;
			break;
		}
		$errors[] = wp_parse_url( $url, PHP_URL_HOST ) . ': HTTP ' . $code;
	}
	update_option(
		'kv_update_status',
		array(
			'time'   => time(),
			'remote' => isset( $info['version'] ) ? $info['version'] : '',
			'errors' => $errors,
		),
		false
	);
	set_site_transient( 'kv_update_info', $info, empty( $info ) ? HOUR_IN_SECONDS : 6 * HOUR_IN_SECONDS );
	return $info;
}

/** Dòng trạng thái trong trang Cập nhật và Giao diện, để biết theme có hỏi được GitHub không. */
function kv_update_notice() {
	if ( ! current_user_can( 'update_themes' ) || ! function_exists( 'get_current_screen' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'update-core', 'themes' ), true ) ) {
		return;
	}
	$current = wp_get_theme( get_template() )->get( 'Version' );
	$st      = get_option( 'kv_update_status' );
	if ( empty( $st['time'] ) ) {
		$msg = 'chưa kiểm tra lần nào – bấm "Check again" trong Bảng tin → Cập nhật.';
	} elseif ( '' !== $st['remote'] ) {
		$msg = 'bản mới nhất trên GitHub: ' . $st['remote'] . ' (kiểm tra lúc ' . wp_date( 'H:i d/m/Y', $st['time'] ) . ').';
	} else {
		$msg = 'KHÔNG đọc được thông tin từ GitHub (lúc ' . wp_date( 'H:i d/m/Y', $st['time'] ) . '): ' . implode( ' | ', (array) $st['errors'] );
	}
	printf(
		'<div class="notice notice-info"><p><strong>%s</strong> %s</p></div>',
		esc_html( 'Khuông Việt Sen Vàng ' . $current . ':' ),
		esc_html( $msg )
	);
}
add_action( 'admin_notices', 'kv_update_notice' );

/** Gắn bản mới (nếu có) vào danh sách cập nhật theme của WordPress. */
function kv_apply_theme_update( $transient ) {
	$slug = get_template();
	$info = kv_update_info();
	if ( empty( $info ) ) {
		return $transient;
	}
	if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
		$transient->response = array();
	}
	if ( ! isset( $transient->no_update ) || ! is_array( $transient->no_update ) ) {
		$transient->no_update = array();
	}
	$current = wp_get_theme( $slug )->get( 'Version' );
	$item    = array(
		'theme'       => $slug,
		'new_version' => $info['version'],
		'url'         => 'https://github.com/minhdangzz/khuongviet-theme',
		'package'     => $info['package'],
	);
	if ( version_compare( $info['version'], $current, '>' ) ) {
		$transient->response[ $slug ] = $item;
		unset( $transient->no_update[ $slug ] );
	} else {
		unset( $transient->response[ $slug ] );
		$transient->no_update[ $slug ] = $item;
	}
	return $transient;
}

/** Khi WordPress lưu kết quả kiểm tra cập nhật. */
function kv_filter_saved_updates( $transient ) {
	return is_object( $transient ) ? kv_apply_theme_update( $transient ) : $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'kv_filter_saved_updates' );

/**
 * Khi WordPress đọc danh sách cập nhật. Chạy cả khi hosting tắt bước kiểm tra
 * cập nhật mặc định, hoặc tự thay danh sách bằng dữ liệu của họ.
 */
function kv_filter_read_updates( $transient ) {
	if ( ! is_object( $transient ) ) {
		$transient = new stdClass();
	}
	return kv_apply_theme_update( $transient );
}
add_filter( 'site_transient_update_themes', 'kv_filter_read_updates', 99 );

function kv_filter_preread_updates( $pre ) {
	return is_object( $pre ) ? kv_apply_theme_update( $pre ) : $pre;
}
add_filter( 'pre_site_transient_update_themes', 'kv_filter_preread_updates', 999 );

/** Mở trang Cập nhật: bấm "Check again" thì hỏi lại GitHub ngay; lần đầu cũng hỏi luôn. */
function kv_force_update_check() {
	if ( isset( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		delete_site_transient( 'kv_update_info' );
	}
	kv_update_info();
}
add_action( 'load-update-core.php', 'kv_force_update_check', 1 );
add_action( 'load-themes.php', 'kv_update_info', 1 );

/** Sau khi cập nhật xong thì xóa bộ nhớ tạm. */
function kv_clear_update_cache() {
	delete_site_transient( 'kv_update_info' );
}
add_action( 'upgrader_process_complete', 'kv_clear_update_cache' );
