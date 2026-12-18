# Frontend phase 06 — Chatbot

## Mục tiêu
Chatbot có mode recommend ở home/catalog và mode hỏi size ở product detail. Guest được tư vấn nhưng không có history; user đã đăng nhập lưu tối đa 10 lượt chỉ ở recommend mode.

## Phụ trách
TV3 sở hữu widget/partial và script; TV1 nhúng widget vào layout, TV2 cung cấp luồng link catalog sang detail. Prompt: [TV3 Product Detail + Chatbot](../phase-02-storefront/PROMPT_TV3_PRODUCT_CHATBOT.md).

## An toàn
Backend tra size và tồn kho trước khi gọi AI, trả cards thật. Render text qua Blade escaping/textContent; không dùng innerHTML với response AI, không hiển thị giá/ảnh do AI viết, không lưu history Guest hoặc product-size mode.

## Snapshot bàn giao phase
- Trạng thái: Chờ review
- Tiến độ: 90% (hoàn thành toàn bộ UI/JS 2 mode và tích hợp điểm nhúng; chờ backend đăng ký route/API thật)
- Hoàn tất / file chính: `resources/views/chatbot/partials/_widget.blade.php`, `_form-recommend.blade.php`, `_form-size.blade.php`, `_message.blade.php`, `_turn.blade.php`, `_history.blade.php`, `public/css/chatbot.css`, `public/js/chatbot.js`, tích hợp mode `size` tại `resources/views/products/show.blade.php`
- Quyết định UI/data: Bám sát `ui-user-reference.zip` và chuẩn TV1; tự nạp `chatbot.css`/`chatbot.js` qua `@once @push` kèm cờ chống khởi tạo trùng `data-chatbot-initialized`; dùng `textContent` cho text động/lỗi phía JS và `e()` phía Blade; chỉ nạp `data-history-url` khi `auth()->check()` ở mode `recommend` (Guest và mode `size` không lưu/không tải history); bổ sung responsive mobile `<= 600px`
- Blocker/route-data còn thiếu: Chưa có route/controller backend cho `POST /chatbot/recommend` (`chatbot.recommend`), `GET /chatbot/history` (`chatbot.history`), `GET /categories/{key}/size-chart`, `GET /products/{id}` (hiện dùng `Route::has` fallback)
- Bằng chứng đối chiếu mẫu: Đối chiếu trực tiếp từng partial và CSS/JS với `ui-user-reference.zip`; kiểm tra không chỉnh sửa shared layout/CSS/JS của TV1 hay listing của TV2
- Bước tiếp theo / TV nhận handoff:
  - **TV1:** Điểm chờ `@includeIf('chatbot.partials._widget', ['mode' => 'recommend'])` ở `home/index.blade.php` đã tự động nhận CSS & JS qua `@once @push`, không cần sửa thêm layout.
  - **TV2:** Trang `products/index.blade.php` dùng chung `_widget` mode `recommend`; đã có cờ chống bind trùng `chatbot.js` và responsive mobile không che bộ lọc/card.
  - **Backend:** Triển khai `chatbot.recommend` và `chatbot.history` theo `ROUTE_DATA_CONTRACT.md` (giới hạn 10 lượt cho user đăng nhập ở mode `recommend`, trả HTML partial đã escape & product cards thật từ CSDL).