<?php
/**
 * Khuông Việt Sen Vàng – functions
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'KV_VER', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'KV_DIR', get_template_directory() );
define( 'KV_URI', get_template_directory_uri() );

require KV_DIR . '/inc/template-tags.php';
require KV_DIR . '/inc/customizer.php';
require KV_DIR . '/inc/updater.php';
require KV_DIR . '/inc/research.php';

/* ---------- Thiết lập theme ---------- */
add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'khuongviet', KV_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 115,
		'width'       => 522,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( kv_fonts_url(), 'assets/css/editor.css' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	register_nav_menus( array(
		'primary' => __( 'Menu chính', 'khuongviet' ),
		'top'     => __( 'Menu thanh trên cùng', 'khuongviet' ),
		'footer'  => __( 'Menu chân trang', 'khuongviet' ),
	) );

	add_image_size( 'kv-hero', 1200, 750, true );
	add_image_size( 'kv-card', 640, 427, true );
	add_image_size( 'kv-thumb', 300, 200, true );
} );

add_action( 'after_setup_theme', function () {
	$GLOBALS['content_width'] = 760;
}, 0 );

/* ---------- Font chữ (có đủ dấu tiếng Việt) ---------- */
function kv_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@400;700&display=swap&subset=vietnamese';
}

/* ---------- CSS & JS ---------- */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'kv-fonts', kv_fonts_url(), array(), null );
	wp_enqueue_style( 'kv-main', KV_URI . '/assets/css/main.css', array(), KV_VER );
	wp_enqueue_style( 'kv-style', get_stylesheet_uri(), array( 'kv-main' ), KV_VER );
	wp_enqueue_script( 'kv-main', KV_URI . '/assets/js/main.js', array(), KV_VER, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

add_filter( 'wp_resource_hints', function ( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* ---------- Vùng widget ---------- */
add_action( 'widgets_init', function () {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	register_sidebar( array_merge( $common, array(
		'name'        => __( 'Cột phải bài viết', 'khuongviet' ),
		'id'          => 'sidebar-1',
		'description' => __( 'Hiển thị ở cột phải trang bài viết, chuyên mục, tìm kiếm (dưới khối Thông báo).', 'khuongviet' ),
	) ) );
	register_sidebar( array_merge( $common, array(
		'name'        => __( 'Trang chủ – cột phải Tin tức', 'khuongviet' ),
		'id'          => 'home-side',
		'description' => __( 'Hiển thị dưới khối Thông báo trên trang chủ (ví dụ: banner, video, fanpage).', 'khuongviet' ),
	) ) );
} );

/* ---------- Tóm tắt bài ---------- */
add_filter( 'excerpt_length', function () { return 32; }, 99 );
add_filter( 'excerpt_more', function () { return '…'; } );

/* ---------- Thân thiện hơn ---------- */
add_filter( 'body_class', function ( $c ) {
	if ( is_front_page() ) { $c[] = 'kv-home'; }
	return $c;
} );

// Danh mục bài: đặt số bài mỗi trang hợp lý nếu chưa chỉnh
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && ( $q->is_archive() || $q->is_search() ) && ! $q->get( 'posts_per_page' ) ) {
		$q->set( 'posts_per_page', 12 );
	}
} );
