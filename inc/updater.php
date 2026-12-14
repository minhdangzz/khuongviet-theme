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

define( 'KV_UPDATE_JSON', 'https://github.com/minhdangzz/khuongviet-theme/releases/latest/download/update.json' );

/** Lấy thông tin bản mới (lưu tạm 6 giờ, lỗi mạng thì thử lại sau 1 giờ). */
function kv_update_info() {
	$info = get_site_transient( 'kv_update_info' );
	if ( false !== $info ) {
		return $info;
	}
	$info = array();
	$res  = wp_remote_get( KV_UPDATE_JSON, array( 'timeout' => 10 ) );
	if ( ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res ) ) {
		$data = json_decode( wp_remote_retrieve_body( $res ), true );
		if ( is_array( $data ) && ! empty( $data['version'] ) && ! empty( $data['package'] ) ) {
			$info = $data;
		}
	}
	set_site_transient( 'kv_update_info', $info, empty( $info ) ? HOUR_IN_SECONDS : 6 * HOUR_IN_SECONDS );
	return $info;
}

function kv_check_theme_update( $transient ) {
	if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
		return $transient;
	}
	$slug = get_template();
	$info = kv_update_info();
	if ( empty( $info ) ) {
		return $transient;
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
	} else {
		unset( $transient->response[ $slug ] );
		$transient->no_update[ $slug ] = $item;
	}
	return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'kv_check_theme_update' );

/** Bấm "Kiểm tra lại" trong trang Cập nhật thì bỏ bộ nhớ tạm để hỏi GitHub ngay. */
function kv_force_update_check() {
	if ( isset( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		delete_site_transient( 'kv_update_info' );
	}
}
add_action( 'load-update-core.php', 'kv_force_update_check', 1 );

/** Sau khi cập nhật xong thì xóa bộ nhớ tạm. */
function kv_clear_update_cache() {
	delete_site_transient( 'kv_update_info' );
}
add_action( 'upgrader_process_complete', 'kv_clear_update_cache' );
