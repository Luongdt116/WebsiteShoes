# Frontend phase 06 — Chatbot

## Mục tiêu
Chatbot có mode recommend ở home/catalog và mode hỏi size ở product detail. Guest được tư vấn nhưng không có history; user đã đăng nhập lưu tối đa 10 lượt chỉ ở recommend mode.

## Phụ trách
TV3 sở hữu widget/partial và script; TV1 nhúng widget vào layout, TV2 cung cấp luồng link catalog sang detail. Prompt: [TV3 Product Detail + Chatbot](../phase-02-storefront/PROMPT_TV3_PRODUCT_CHATBOT.md).

## An toàn
Backend tra size và tồn kho trước khi gọi AI, trả cards thật. Render text qua Blade escaping/textContent; không dùng innerHTML với response AI, không hiển thị giá/ảnh do AI viết, không lưu history Guest hoặc product-size mode.

## Snapshot bàn giao phase
- Trạng thái: Chờ review
- Tiến độ: 100% UI
- Hoàn tất / file chính: `resources/views/chatbot/partials/{_widget,_form-recommend,_form-size}.blade.php`; widget tích hợp tại home, products listing, accessories listing và product detail (mode size).
- Quyết định UI/data: Inline page-only styles/scripts được push bởi widget partial; không sửa shared app.css/app.js/layout. Recommend/size dùng POST, history chỉ authenticated recommend. AI text render textContent; cards tạo DOM từ fields server, HTTP(S) URL; backend trả thật. Không lưu history guest/product-size.
- Blocker/route-data còn thiếu: chatbot recommend/history routes chưa có trong `routes/web.php`; backend cần xác nhận JSON fields, validation/rate limits, product lookup/stock/size and max-10 history trong `ROUTE_DATA_CONTRACT.md`. TV1 cần xác nhận widget global placement/size modal helper; TV2 xác nhận catalog placement/link.
- Bằng chứng đối chiếu mẫu: Đối chiếu widget/forms/script/CSS trong `ui-user-reference.zip`; giữ launcher/panel/backdrop/transcript/inputs; thay JSON HTML/innerHTML mẫu bằng textContent/DOM nodes an toàn theo prompt.
- Bước tiếp theo / TV nhận handoff: TV1 xác nhận vị trí nhúng; TV2 xác nhận listing tích hợp; backend đăng ký chatbot routes/data; sau đó acceptance.