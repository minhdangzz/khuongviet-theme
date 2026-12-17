# Theme “Khuông Việt Sen Vàng” – hướng dẫn cài đặt và sử dụng

## 1. Cài đặt

1. Vào trang quản trị WordPress → **Giao diện → Giao diện → Thêm mới → Tải giao diện lên**.
2. Chọn file `khuongviet-theme.zip` → **Cài đặt** → **Kích hoạt**.

Trang khuongviet.com.vn hiện cũng đang chạy WordPress. Nếu cài theme lên chính site đó, toàn bộ bài viết, chuyên mục và ảnh cũ vẫn giữ nguyên, chỉ đổi giao diện. Nên thử trước trên bản sao (staging) của site.

## 2. Logo

Theme đã kèm sẵn logo gốc “KHUÔNG VIỆT”, kích hoạt xong là logo hiện ngay. Nếu muốn đổi logo: **Giao diện → Tùy biến → Nhận dạng site → Logo**.

## 3. Menu

Vào **Giao diện → Menu**, tạo menu rồi gán vào vị trí **Menu chính**. Mục “Trang chủ” sẽ tự hiện thành biểu tượng ngôi nhà. Menu có thể có một cấp con (menu thả xuống).
Khi chưa tạo menu, theme tự liệt kê các chuyên mục: Nghiên cứu – Trao đổi, Thiền sư – Danh lam, Chuyên đề, Giáo dục, Học viện, Tin tức, Thông báo, Tư vấn, Media.

Ngoài ra còn 2 vị trí menu khác: **Menu thanh trên cùng** (dải nâu đậm trên cùng) và **Menu chân trang**.

## 4. Trang chủ

Trang chủ tự lấy bài theo chuyên mục. Để chỉnh, vào **Giao diện → Tùy biến → Khuông Việt → Trang chủ – chuyên mục**, rồi nhập slug (đường dẫn tĩnh) của chuyên mục. Slug xem ở **Bài viết → Chuyên mục**.

| Khối | Slug mặc định |
|---|---|
| Tin nổi bật (1 bài lớn + 4 bài) | `tin-tuc` |
| Tin tức và sự kiện | `tin-tuc` |
| Thông báo (cột phải) | `thong-bao` |
| Nền vàng nhạt | `nghien-cuu-trao-doi` |
| Nền nâu, có nút phát video | `media` |
| Hàng 3 cột thứ nhất | `chuyen-de, van-hoa, tu-van` |
| Cạnh khối Ấn phẩm | `thien-su-danh-lam` |
| Hàng 3 cột thứ hai | `giao-duc, lich-su-phat-giao, triet-hoc-phat-giao` |

Lưu ý:

- **Đưa một bài lên vị trí lớn nhất:** mở bài viết, chọn **Ghim lên đầu trang chủ** (Sticky).
- **Ẩn một khối:** để trống ô slug của khối đó.
- **Không lặp bài:** một bài đã hiện ở khối trên sẽ không hiện lại ở khối dưới.

## 5. Đăng bài

- **Ảnh đại diện:** nên đặt cho mọi bài, tỷ lệ ngang 3:2 hoặc 16:9, rộng từ 1200px. Nếu bài không có ảnh đại diện, theme tự lấy ảnh đầu tiên trong nội dung. Nếu bài không có ảnh nào, theme hiện hình hoa sen.
- **Tóm tắt (Excerpt):** nếu điền, đoạn này hiện thành đoạn mở đầu in đậm màu nâu ở trang bài viết.
- **Bài video:** đăng vào chuyên mục Media, hoặc nhúng link YouTube vào nội dung. Thẻ bài sẽ tự có nút phát.
- **Trang không có cột phải:** khi soạn bài hoặc trang, chọn mẫu **Toàn chiều rộng**.

## 6. Ấn phẩm / Thư viện

Vào **Tùy biến → Khuông Việt → Ấn phẩm / Thư viện**. Đổi được ảnh bìa, tên và link đọc (fliphtml5…) của 3 ấn phẩm. Nút “Ấn phẩm mới” ở đầu trang sẽ cuộn xuống khối này.

## 7. Chân trang

Vào **Tùy biến → Khuông Việt → Chân trang & liên hệ** để sửa:

- Ban biên tập, giấy phép, địa chỉ, email, điện thoại
- Link Facebook, YouTube
- Dòng bản quyền

Mỗi thông tin viết trên một dòng, theo dạng `Tên mục: nội dung`. Phần trước dấu “:” sẽ được in đậm.

## 8. Widget

Vào **Giao diện → Widget** để thêm banner, video, fanpage… vào 2 vùng:

- **Cột phải bài viết:** hiện dưới khối Thông báo ở trang bài viết, chuyên mục và tìm kiếm.
- **Trang chủ – cột phải Tin tức**

## 9. Thông số kỹ thuật

- Cần WordPress 6.0 trở lên và PHP 7.4 trở lên. Không cần plugin bắt buộc.
- Font chữ: Noto Serif cho tiêu đề và nội dung bài, Be Vietnam Pro cho giao diện. Cả hai đều hiển thị đủ dấu tiếng Việt.
- Bảng màu: nâu y `#6b1f14`, nâu đậm `#3f120b`, đỏ gạch của logo `#a8432a`, vàng nghệ `#e39b1b`, hồng sen `#c9566a`, nền vàng nhạt `#fbf3e4`. Muốn đổi màu, sửa các biến ở đầu file `assets/css/main.css`.
- Theme tương thích trình soạn thảo khối (Gutenberg). Trình soạn thảo hiển thị cùng kiểu chữ với trang bài viết.
- Ảnh tự cắt theo 3 cỡ: `kv-hero` 1200×750, `kv-card` 640×427, `kv-thumb` 300×200. Khi cài lên site đã có sẵn ảnh, hãy chạy plugin **Regenerate Thumbnails** một lần để các ảnh cũ cũng được cắt đúng cỡ.

## Đăng bài nghiên cứu có file PDF

1. Viết bài mới, tick chuyên mục **Nghiên cứu - Trao đổi**.
2. Kéo xuống khung **Thông tin bài nghiên cứu** bên dưới ô soạn bài:
   - **Tác giả:** mỗi người một dòng, viết `Họ tên | Đơn vị công tác`.
   - **DOI:** nếu có.
   - **Tóm tắt:** dán đoạn tóm tắt.
   - **File PDF:** bấm **Chọn / tải lên PDF**, chọn file, bấm **Dùng file này**.
3. **Từ khóa:** gõ vào ô **Thẻ** ở cột phải, mỗi từ khóa cách nhau dấu phẩy.
4. Nội dung chính trong ô soạn bài có thể để trống hoặc dán toàn văn. Nếu có, nó hiện bên dưới khối tóm tắt.

Mọi bài trong chuyên mục **Nghiên cứu - Trao đổi** (kể cả bài cũ) đều tự hiện theo bố cục trang tạp chí khoa học:
- Nếu bài **có file PDF** tải lên: khung bên phải hiện file đó.
- Nếu bài **chưa có file PDF**: theme tự dàn nội dung bài thành trang tài liệu khổ A4 trong khung bên phải. Nút **Tải PDF** mở hộp thoại in; người đọc chọn **Lưu dưới dạng PDF** để lưu file.
- Nếu ô Tóm tắt để trống, theme lấy đoạn "Tóm tắt: ..." trong bài, hoặc vài câu đầu bài.
