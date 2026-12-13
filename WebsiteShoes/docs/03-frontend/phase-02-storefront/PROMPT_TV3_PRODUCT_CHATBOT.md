# Prompt TV3 — Chi tiết sản phẩm, bảng size, review và chatbot

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách product detail, size chart, review công khai và widget Chatbot.

[CONTEXT]
Dự án Laravel 12, Blade, Vite, Tailwind CSS v4. UI tham khảo trong docs/03-frontend/phase-01-setup/ui-user-reference.zip: resources/views/products/show.blade.php, products/partials, chatbot/partials và CSS tương ứng. TV1 đã bàn giao chuẩn chung Be Vietnam Pro, brand #ff523b, layouts.app, component product-card/price/rating/modal và điểm nhúng chatbot ở home. Đọc component-guide.md, FE_REFERENCE_AND_WORKFLOW.md, route/data contract, README phase 02 và 06.

[TASK]
1. Product detail dùng bố cục small-container/single-product của mẫu: gallery + thumbnails một bên; vùng thông tin bên kia gồm tên/SKU, rating, giá, mô tả, biến thể/size, stock, quantity và CTA. Phía dưới lần lượt là reviews và related products.
2. Gallery: ảnh lớn và thumbnail đổi ảnh chính; giữ tỷ lệ/crop và trạng thái selected. Thông tin size/stock/price lấy server. Quantity/CTA submit bằng form/route đã xác nhận; lỗi variant hết hàng hiện tại vùng thông tin.
3. Size guide chỉ hiện khi category có size_chart_key; dùng partial sizeGuideModal đã có trong layouts.app, mở bằng openSizeGuide(url), có loading/error và đóng bằng nút/overlay/keyboard. Không dựng modal khác và không quy đổi size ở frontend.
4. Reviews: summary sao, lọc theo rating, danh sách/phân trang, form rating/comment; chỉ review approved hiển thị. Validation, login-required, eligibility và pending/success/error theo server.
5. Chatbot tái tạo đúng widget trong ZIP: fixed launcher ở góc, backdrop, panel, header/actions, transcript, form, recommend mode ở home/catalog và product-size mode ở detail, cards/history. Hỗ trợ open/close, gửi, loading, không có kết quả, lỗi AI/size chart, user guest và history tối đa 10 lượt cho user đăng nhập ở recommend mode.
6. Giữ an toàn response AI: render text escaped/textContent, không innerHTML cho nội dung model; chỉ dùng product cards, URL, ảnh/giá do backend cấp. Đăng ký JS/CSS riêng qua @push.
7. Nhận contract component/layout từ TV1; báo sớm nếu modal/chatbot API không khớp, cập nhật request/response fields và link listing-detail cho TV2.

[CONSTRAINT]
- TV1 là chuẩn dùng chung: kế thừa layouts.app, Be Vietnam Pro, màu, grid, button, x-price-box/x-rating-stars/x-product-card. Không mang Poppins/Bootstrap hoặc global CSS/JS riêng từ ZIP.
- Chỉ sở hữu products/show + partials, chatbot/** và module riêng; không sửa shared layout/app.css/app.js/routes/backend/schema/.env.
- Không tự chọn size/sản phẩm, kiểm tra kho, tính giá hoặc xác nhận review eligibility.
- Không lưu chatbot history Guest/product-size; không fake dữ liệu/success; route thiếu thì ghi blocker.
- Responsive, accessible, focus/keyboard, labels/alt và trạng thái rỗng/lỗi/loading.

[OUTPUT]
Bàn giao product detail/gallery/size/review/chatbot; route/response contract; file chính và hướng dẫn TV1 nhúng. Cập nhật README phase 02, README phase 06, progress-frontend.md theo từng phase riêng với blocker, evidence và handoff TV1/TV2.