<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#6b1f14">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Bỏ qua, đến nội dung', 'khuongviet' ); ?></a>

<div class="topbar">
	<div class="wrap">
		<span class="date"><?php echo esc_html( date_i18n( 'l, d/m/Y' ) ); ?> · <b><?php echo esc_html( sprintf( __( 'Phật lịch %s', 'khuongviet' ), kv_buddhist_year() ) ); ?></b></span>
		<?php
		if ( has_nav_menu( 'top' ) ) {
			wp_nav_menu( array( 'theme_location' => 'top', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) );
		} else {
			echo '<ul>';
			if ( kv_mod( 'kv_fb' ) ) { echo '<li><a href="' . esc_url( kv_mod( 'kv_fb' ) ) . '" target="_blank" rel="noopener">Facebook</a></li>'; }
			if ( kv_mod( 'kv_yt' ) ) { echo '<li><a href="' . esc_url( kv_mod( 'kv_yt' ) ) . '" target="_blank" rel="noopener">YouTube</a></li>'; }
			echo '<li><a href="' . esc_url( get_bloginfo( 'rss2_url' ) ) . '">RSS</a></li>';
			if ( kv_mod( 'kv_ft_email' ) ) { echo '<li><a href="mailto:' . esc_attr( kv_mod( 'kv_ft_email' ) ) . '">' . esc_html( kv_mod( 'kv_ft_email' ) ) . '</a></li>'; }
			echo '</ul>';
		}
		?>
	</div>
</div>

<header class="masthead">
	<div class="wrap">
		<?php kv_logo(); ?>
		<?php if ( is_front_page() ) : ?><h1 class="sr"><?php bloginfo( 'name' ); ?></h1><?php endif; ?>
		<div class="head-tools">
			<?php get_search_form(); ?>
			<?php if ( kv_mod( 'kv_pub1_url' ) ) : ?>
				<a class="btn btn-gold" href="<?php echo esc_url( is_front_page() ? '#an-pham' : home_url( '/#an-pham' ) ); ?>"><?php echo esc_html( kv_mod( 'kv_pub_title' ) ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</header>

<nav class="nav" aria-label="<?php esc_attr_e( 'Menu chính', 'khuongviet' ); ?>">
	<div class="wrap">
		<button class="burger" id="kv-burger" aria-controls="kv-drawer" aria-expanded="false"><span></span><b class="sr"><?php esc_html_e( 'Mở menu', 'khuongviet' ); ?></b></button>
		<span class="mobile-title"><?php esc_html_e( 'Chuyên mục', 'khuongviet' ); ?></span>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'menu',
			'depth'          => 2,
			'fallback_cb'    => 'kv_fallback_menu',
		) );
		?>
	</div>
</nav>

<div class="drawer" id="kv-drawer" aria-hidden="true">
	<div class="shade"></div>
	<div class="panel" role="dialog" aria-label="<?php esc_attr_e( 'Menu', 'khuongviet' ); ?>">
		<button class="close" aria-label="<?php esc_attr_e( 'Đóng menu', 'khuongviet' ); ?>">×</button>
		<?php get_search_form(); ?>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'menu',
			'depth'          => 2,
			'fallback_cb'    => 'kv_fallback_menu',
		) );
		?>
	</div>
</div>

<?php
$kv_tags = kv_slugs( kv_mod( 'kv_tags' ) );
if ( $kv_tags && ( is_front_page() || is_home() ) ) :
	$links = '';
	foreach ( $kv_tags as $s ) {
		$c = get_category_by_slug( $s );
		if ( $c ) { $links .= '<a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '</a>'; }
	}
	if ( $links ) :
		?>
<div class="tags"><div class="wrap"><strong><?php echo esc_html( kv_mod( 'kv_tags_title' ) ); ?></strong><?php echo $links; // phpcs:ignore ?></div></div>
		<?php
	endif;
endif;
?>
<main id="main">
