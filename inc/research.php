<?php
/**
 * Bài nghiên cứu: tác giả, đơn vị, DOI, tóm tắt, file PDF.
 * Bài nào có tóm tắt hoặc file PDF sẽ hiện theo bố cục trang tạp chí khoa học.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Lấy thông tin nghiên cứu của bài */
function kv_research( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$authors = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $post_id, '_kv_authors', true ) ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) { continue; }
		$parts     = array_map( 'trim', explode( '|', $line, 2 ) );
		$authors[] = array( 'name' => $parts[0], 'org' => isset( $parts[1] ) ? $parts[1] : '' );
	}
	$doi = trim( (string) get_post_meta( $post_id, '_kv_doi', true ) );
	$doi = preg_replace( '#^(https?://)?(dx\.)?doi\.org/|^doi:\s*#i', '', $doi );
	return array(
		'authors'  => $authors,
		'doi'      => $doi,
		'abstract' => trim( (string) get_post_meta( $post_id, '_kv_abstract', true ) ),
		'pdf'      => trim( (string) get_post_meta( $post_id, '_kv_pdf', true ) ),
	);
}

/** Bài có dùng bố cục nghiên cứu không */
function kv_is_research( $post_id = null ) {
	$r = kv_research( $post_id );
	return '' !== $r['abstract'] || '' !== $r['pdf'];
}

/* ---------------- Khung nhập trong trang soạn bài ---------------- */

add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'kv-research', __( 'Thông tin bài nghiên cứu (tác giả, DOI, tóm tắt, file PDF)', 'khuongviet' ), 'kv_research_box', 'post', 'normal', 'high' );
} );

function kv_research_box( $post ) {
	wp_nonce_field( 'kv_research_save', 'kv_research_nonce' );
	$v = function ( $k ) use ( $post ) { return (string) get_post_meta( $post->ID, $k, true ); };
	?>
	<style>
		.kv-rf p{margin:0 0 16px}.kv-rf label{display:block;font-weight:600;margin-bottom:4px}
		.kv-rf textarea,.kv-rf input[type=text],.kv-rf input[type=url]{width:100%}
		.kv-rf .hint{color:#666;font-size:12px;margin-top:3px}.kv-rf .pdfrow{display:flex;gap:8px}
	</style>
	<div class="kv-rf">
		<p class="hint" style="font-size:13px"><?php esc_html_e( 'Chỉ cần điền khi đăng bài nghiên cứu, tạp chí. Bài nào có Tóm tắt hoặc file PDF sẽ tự hiện theo bố cục trang tạp chí khoa học. Từ khóa lấy từ ô "Thẻ" của bài.', 'khuongviet' ); ?></p>
		<p>
			<label for="kv_authors"><?php esc_html_e( 'Tác giả', 'khuongviet' ); ?></label>
			<textarea id="kv_authors" name="kv_authors" rows="3" placeholder="Thích Minh Quang | Ban Trị sự Giáo hội Phật giáo Việt Nam tỉnh Ninh Bình"><?php echo esc_textarea( $v( '_kv_authors' ) ); ?></textarea>
			<span class="hint"><?php esc_html_e( 'Mỗi tác giả một dòng. Viết: Họ tên | Đơn vị công tác (dấu | là phím Shift + \\). Không có đơn vị thì chỉ ghi họ tên.', 'khuongviet' ); ?></span>
		</p>
		<p>
			<label for="kv_doi">DOI</label>
			<input type="text" id="kv_doi" name="kv_doi" value="<?php echo esc_attr( $v( '_kv_doi' ) ); ?>" placeholder="10.67208/jars.Vie.4a(9)2026.015">
			<span class="hint"><?php esc_html_e( 'Không bắt buộc. Dán mã DOI hoặc cả đường dẫn https://doi.org/...', 'khuongviet' ); ?></span>
		</p>
		<p>
			<label for="kv_abstract"><?php esc_html_e( 'Tóm tắt', 'khuongviet' ); ?></label>
			<textarea id="kv_abstract" name="kv_abstract" rows="6"><?php echo esc_textarea( $v( '_kv_abstract' ) ); ?></textarea>
		</p>
		<p>
			<label for="kv_pdf"><?php esc_html_e( 'File PDF toàn văn', 'khuongviet' ); ?></label>
			<span class="pdfrow">
				<input type="url" id="kv_pdf" name="kv_pdf" value="<?php echo esc_attr( $v( '_kv_pdf' ) ); ?>" placeholder="https://...pdf">
				<button type="button" class="button" id="kv_pdf_pick"><?php esc_html_e( 'Chọn / tải lên PDF', 'khuongviet' ); ?></button>
			</span>
			<span class="hint"><?php esc_html_e( 'Bấm nút để tải file PDF lên Thư viện rồi bấm "Dùng file này".', 'khuongviet' ); ?></span>
		</p>
	</div>
	<script>
	( function () {
		var btn = document.getElementById( 'kv_pdf_pick' ), frame;
		if ( ! btn ) { return; }
		btn.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			if ( ! window.wp || ! wp.media ) { return; }
			if ( ! frame ) {
				frame = wp.media( { title: 'Chọn file PDF', button: { text: 'Dùng file này' }, library: { type: 'application/pdf' }, multiple: false } );
				frame.on( 'select', function () {
					document.getElementById( 'kv_pdf' ).value = frame.state().get( 'selection' ).first().get( 'url' );
				} );
			}
			frame.open();
		} );
	} )();
	</script>
	<?php
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'post.php' === $hook || 'post-new.php' === $hook ) { wp_enqueue_media(); }
} );

add_action( 'save_post_post', function ( $post_id ) {
	if ( ! isset( $_POST['kv_research_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['kv_research_nonce'] ) ), 'kv_research_save' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$fields = array(
		'_kv_authors'  => isset( $_POST['kv_authors'] ) ? sanitize_textarea_field( wp_unslash( $_POST['kv_authors'] ) ) : '',
		'_kv_doi'      => isset( $_POST['kv_doi'] ) ? sanitize_text_field( wp_unslash( $_POST['kv_doi'] ) ) : '',
		'_kv_abstract' => isset( $_POST['kv_abstract'] ) ? sanitize_textarea_field( wp_unslash( $_POST['kv_abstract'] ) ) : '',
		'_kv_pdf'      => isset( $_POST['kv_pdf'] ) ? esc_url_raw( wp_unslash( $_POST['kv_pdf'] ) ) : '',
	);
	foreach ( $fields as $k => $val ) {
		if ( '' === trim( $val ) ) { delete_post_meta( $post_id, $k ); } else { update_post_meta( $post_id, $k, $val ); }
	}
} );

/* ---------------- Hiển thị ---------------- */

/** Khối nghiên cứu trên trang bài viết */
function kv_research_block() {
	$r    = kv_research();
	$tags = get_the_tags();
	echo '<section class="paper"><div class="paper-main">';

	if ( $r['authors'] ) {
		echo '<div class="paper-authors">';
		foreach ( $r['authors'] as $a ) {
			echo '<div class="au"><strong>' . esc_html( $a['name'] ) . '</strong>';
			if ( $a['org'] ) { echo '<span>' . esc_html( $a['org'] ) . '</span>'; }
			echo '<em>' . esc_html__( 'Tác giả', 'khuongviet' ) . '</em></div>';
		}
		echo '</div>';
	}

	if ( $r['doi'] ) {
		$u = 'https://doi.org/' . $r['doi'];
		echo '<p class="paper-doi"><b>DOI:</b> <span class="doi-text">' . esc_html( $u ) . '</span> <button type="button" class="doi-copy" data-copy="' . esc_attr( $u ) . '">' . esc_html__( 'Sao chép', 'khuongviet' ) . '</button></p>';
	}

	if ( $tags ) {
		echo '<div class="paper-kw"><b>' . esc_html__( 'Từ khóa:', 'khuongviet' ) . '</b><div>';
		foreach ( $tags as $t ) {
			echo '<a href="' . esc_url( get_tag_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
		}
		echo '</div></div>';
	}

	if ( $r['abstract'] ) {
		echo '<div class="paper-abstract"><h2>' . esc_html__( 'Tóm tắt', 'khuongviet' ) . '</h2>' . wpautop( esc_html( $r['abstract'] ) ) . '</div>'; // phpcs:ignore
	}

	echo '</div><aside class="paper-side">';
	if ( $r['pdf'] ) {
		echo '<div class="paper-pdf">'
			. '<iframe src="' . esc_url( $r['pdf'] ) . '#toolbar=0&amp;navpanes=0&amp;view=FitH" title="' . esc_attr( get_the_title() ) . '" loading="lazy"></iframe></div>';
		echo '<div class="paper-btns"><a class="btn-pdf" href="' . esc_url( $r['pdf'] ) . '" target="_blank" rel="noopener">'
			. '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h5"/></svg>'
			. esc_html__( 'Đọc toàn văn', 'khuongviet' ) . '</a>'
			. '<a class="btn-dl" href="' . esc_url( $r['pdf'] ) . '" download>' . esc_html__( 'Tải về', 'khuongviet' ) . '</a></div>';
	}
	echo '<div class="paper-date"><span>' . esc_html__( 'Đã xuất bản', 'khuongviet' ) . '</span>' . kv_date() . '</div>'; // phpcs:ignore
	echo '</aside></section>';
}

/** Thẻ thông tin cho Google Scholar */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'post' ) ) { return; }
	$id = get_queried_object_id();
	if ( ! kv_is_research( $id ) ) { return; }
	$r   = kv_research( $id );
	$out = array( 'citation_title' => get_the_title( $id ), 'citation_journal_title' => get_bloginfo( 'name' ), 'citation_publication_date' => get_the_date( 'Y/m/d', $id ) );
	foreach ( $out as $k => $v ) { echo '<meta name="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . "\">\n"; }
	foreach ( $r['authors'] as $a ) {
		echo '<meta name="citation_author" content="' . esc_attr( $a['name'] ) . "\">\n";
		if ( $a['org'] ) { echo '<meta name="citation_author_institution" content="' . esc_attr( $a['org'] ) . "\">\n"; }
	}
	if ( $r['doi'] ) { echo '<meta name="citation_doi" content="' . esc_attr( $r['doi'] ) . "\">\n"; }
	if ( $r['pdf'] ) { echo '<meta name="citation_pdf_url" content="' . esc_url( $r['pdf'] ) . "\">\n"; }
	if ( $r['abstract'] ) { echo '<meta name="citation_abstract" content="' . esc_attr( $r['abstract'] ) . "\">\n"; }
	$tags = get_the_tags( $id );
	if ( $tags ) { echo '<meta name="citation_keywords" content="' . esc_attr( implode( '; ', wp_list_pluck( $tags, 'name' ) ) ) . "\">\n"; }
} );
