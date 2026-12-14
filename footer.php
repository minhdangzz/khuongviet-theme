<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
</main>

<footer class="footer">
	<div class="wrap top">
		<div>
			<span class="plate"><?php kv_logo( 'brand' ); ?></span>
			<h3><?php echo esc_html( kv_mod( 'kv_ft_name' ) ); ?></h3>
			<?php kv_lines( kv_mod( 'kv_ft_board' ) ); ?>
		</div>
		<div>
			<h3><?php esc_html_e( 'Thông tin tòa soạn', 'khuongviet' ); ?></h3>
			<?php kv_lines( kv_mod( 'kv_ft_license' ) ); ?>
			<?php kv_lines( kv_mod( 'kv_ft_address' ) ); ?>
			<?php if ( kv_mod( 'kv_ft_email' ) ) : ?>
				<p><b>Email</b>: <a href="mailto:<?php echo esc_attr( kv_mod( 'kv_ft_email' ) ); ?>"><?php echo esc_html( kv_mod( 'kv_ft_email' ) ); ?></a></p>
			<?php endif; ?>
			<?php if ( kv_mod( 'kv_ft_phone' ) ) : ?>
				<p><b><?php esc_html_e( 'Điện thoại', 'khuongviet' ); ?></b>: <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', kv_mod( 'kv_ft_phone' ) ) ); ?>"><?php echo esc_html( kv_mod( 'kv_ft_phone' ) ); ?></a></p>
			<?php endif; ?>
		</div>
		<div>
			<h3><?php esc_html_e( 'Chuyên mục', 'khuongviet' ); ?></h3>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) );
			} else {
				wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'fallback_cb' => 'kv_fallback_menu' ) );
			}
			?>
		</div>
	</div>
	<div class="bottom">
		<div class="wrap">
			<span>© <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></span>
			<span><?php echo esc_html( kv_mod( 'kv_ft_copy' ) ); ?></span>
		</div>
	</div>
</footer>
<button class="to-top" id="kv-top" aria-label="<?php esc_attr_e( 'Lên đầu trang', 'khuongviet' ); ?>">↑</button>
<?php wp_footer(); ?>
</body>
</html>
