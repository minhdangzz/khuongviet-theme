<?php
/**
 * Trang tài liệu khổ A4 dựng từ nội dung bài (xem như file PDF, in hoặc lưu PDF được).
 * Gọi qua đường dẫn bài + ?kv_doc=1 (embed=1: hiện trong khung nhỏ; print=1: mở hộp thoại lưu PDF).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

the_post();
$kv_embed = ! empty( $_GET['embed'] ); // phpcs:ignore
$kv_print = ! empty( $_GET['print'] ); // phpcs:ignore
$kv_r     = kv_research();
$kv_cat   = kv_primary_cat();
$kv_tags  = get_the_tags();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo esc_html( get_the_title() . ' – ' . get_bloginfo( 'name' ) ); ?></title>
<meta name="robots" content="noindex, follow">
<link rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>">
<?php if ( $kv_embed ) : ?><base target="_blank"><?php endif; ?>
<link rel="stylesheet" href="<?php echo esc_url( kv_fonts_url() ); ?>">
<style>
*{box-sizing:border-box}
html{background:#525659}
body{margin:0;font:15px/1.75 "Merriweather",Georgia,serif;color:#1d1510;-webkit-font-smoothing:antialiased}
.bar{position:sticky;top:0;z-index:5;display:flex;gap:10px;align-items:center;justify-content:space-between;padding:10px 16px;background:#323639;color:#fff;font:600 14px/1.3 "Inter",system-ui,sans-serif}
.bar .t{overflow:hidden;white-space:nowrap;text-overflow:ellipsis;opacity:.85}
.bar a,.bar button{flex:none;display:inline-flex;align-items:center;gap:6px;border:0;border-radius:6px;padding:8px 14px;font:inherit;cursor:pointer;text-decoration:none;color:#fff;background:#4a4f53}
.bar .dl{background:#6b1f14}
.sheet{width:210mm;max-width:100%;min-height:297mm;margin:24px auto;background:#fff;padding:22mm 20mm;box-shadow:0 4px 18px rgba(0,0,0,.35)}
.top{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;border-bottom:1.5px solid #6b1f14;padding-bottom:8px;margin-bottom:26px;font:12px/1.4 "Inter",system-ui,sans-serif;color:#555}
.top img{height:34px;width:auto}
.top div{text-align:right}
h1{font-size:22px;line-height:1.35;text-align:center;margin:0 0 16px;font-weight:700;color:#1d1510;text-transform:uppercase}
.authors{text-align:center;margin-bottom:22px;font-size:14px}
.authors b{display:block}
.authors span{display:block;font:13px/1.5 "Inter",system-ui,sans-serif;color:#555}
.abs{border-top:1px solid #ddd;border-bottom:1px solid #ddd;padding:12px 0;margin-bottom:22px;font-size:13.5px}
.abs p{margin:0 0 6px}
.content p{margin:0 0 12px;text-align:justify}
.content h2,.content h3,.content h4{font-size:16px;margin:20px 0 10px}
.content img,.content video{max-width:100%!important;height:auto!important}
.content figure,.content .wp-caption,.content [style*="width"]{max-width:100%!important;margin:14px auto}
.content figcaption,.content .wp-caption-text{font:12.5px/1.5 "Inter",system-ui,sans-serif;color:#555;text-align:center}
.content iframe{display:none}
.content [style*="font-size"],.content font{font-size:inherit!important}
.content [style*="font-family"],.content font{font-family:inherit!important}
.content table{border-collapse:collapse;width:100%;font-size:13px}
.content td,.content th{border:1px solid #ccc;padding:4px 6px}
.content a{color:#1d1510}
.foot{margin-top:28px;padding-top:8px;border-top:1px solid #ddd;font:12px/1.5 "Inter",system-ui,sans-serif;color:#666;word-break:break-all}
<?php if ( $kv_embed ) : ?>
html{overflow-x:hidden}
.sheet{margin:8px auto}
<?php endif; ?>
@page{size:A4;margin:18mm 16mm}
@media print{
  html{background:#fff}
  .bar{display:none}
  .sheet{width:auto;min-height:0;margin:0;padding:0;box-shadow:none}
}
<?php if ( ! $kv_embed ) : ?>
@media (max-width:820px){ .sheet{padding:28px 22px;min-height:0;margin:0} }
<?php endif; ?>
</style>
</head>
<body>
<?php if ( ! $kv_embed ) : ?>
<div class="bar">
	<a href="<?php echo esc_url( get_permalink() ); ?>">← <?php esc_html_e( 'Về bài viết', 'khuongviet' ); ?></a>
	<span class="t"><?php the_title(); ?></span>
	<button type="button" class="dl" onclick="window.print()"><?php esc_html_e( 'Tải PDF / In', 'khuongviet' ); ?></button>
</div>
<?php endif; ?>
<article class="sheet">
	<div class="top">
		<img src="<?php echo esc_url( KV_URI . '/assets/images/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		<div><?php echo esc_html( $kv_cat ? $kv_cat->name : '' ); ?><br><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></div>
	</div>
	<h1><?php the_title(); ?></h1>
	<?php if ( $kv_r['authors'] ) : ?>
		<div class="authors">
			<?php foreach ( $kv_r['authors'] as $a ) : ?>
				<b><?php echo esc_html( $a['name'] ); ?></b><?php if ( $a['org'] ) : ?><span><?php echo esc_html( $a['org'] ); ?></span><?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php if ( '' !== $kv_r['abstract'] || $kv_r['doi'] ) : ?>
		<div class="abs">
			<?php if ( '' !== $kv_r['abstract'] ) : ?><p><b><?php esc_html_e( 'Tóm tắt:', 'khuongviet' ); ?></b> <?php echo esc_html( $kv_r['abstract'] ); ?></p><?php endif; ?>
			<?php if ( $kv_tags ) : ?><p><b><?php esc_html_e( 'Từ khóa:', 'khuongviet' ); ?></b> <?php echo esc_html( implode( ', ', wp_list_pluck( $kv_tags, 'name' ) ) ); ?></p><?php endif; ?>
			<?php if ( $kv_r['doi'] ) : ?><p><b>DOI:</b> https://doi.org/<?php echo esc_html( $kv_r['doi'] ); ?></p><?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="content"><?php the_content(); ?></div>
	<div class="foot"><?php echo esc_html( get_bloginfo( 'name' ) ); ?> · <?php echo esc_html( get_permalink() ); ?></div>
</article>
<script>
(function () {
	<?php if ( $kv_embed ) : ?>
	// Thu nhỏ cả trang A4 cho vừa khung xem
	function fit() { document.documentElement.style.zoom = Math.min(1, window.innerWidth / 820); }
	fit(); window.addEventListener('resize', fit);
	<?php endif; ?>
	<?php if ( $kv_print ) : ?>
	var go = function () { setTimeout(function () { window.print(); }, 300); };
	if (document.fonts && document.fonts.ready) { document.fonts.ready.then(go); } else { window.addEventListener('load', go); }
	<?php endif; ?>
})();
</script>
</body>
</html>
