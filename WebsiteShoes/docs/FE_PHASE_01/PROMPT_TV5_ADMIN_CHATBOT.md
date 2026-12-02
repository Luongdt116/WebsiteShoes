# Prompt TV5 — Admin vận hành và Chatbot

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách admin orders/reviews/users và giao diện chatbot tư vấn giày.

[CONTEXT]
Dự án: D:\WORK\NAM4\1Laravel\WebsiteShoes\WebsiteShoes, Laravel 12/PHP 8.2+, MySQL qua XAMPP, Blade + Vite + Tailwind CSS v4. Ý tưởng v4 có chatbot mode tư vấn trên home/catalog và mode hỏi size tại product detail; server tra size/kho trước khi AI đề xuất. Guest dùng không có history; user đăng nhập lưu tối đa 10 lượt ở mode recommend. ROUTE_DATA_CONTRACT.md là route proposal; dự án hiện chưa có các route. TV1 sở hữu layout/admin shell/entry points; TV2 sở hữu product detail.

[TASK]
1. Làm admin order list/detail: filter status, search, pagination, snapshot, payment, lịch sử và actions theo contract. Admin hủy pending/shipping; server quyết định chuyển trạng thái.
2. Làm admin reviews list/filter stars/status, approve/reject; làm admin users search/list, lock/unlock theo response server.
3. Làm chatbot widget/partials độc lập để TV1 nhúng. Mode recommend nhận nhu cầu, chân dài, khoảng giá; mode product-size nhận chân dài và greeting theo sản phẩm.
4. Hiển thị 2–3 product cards backend trả, lỗi ngoài chart/không có hàng/AI lỗi, loading/retry. History chỉ user đăng nhập ở recommend mode, tối đa 10 lượt.
5. Gửi TV1 cách include widget và các data attributes/URLs; ghi request/response contract cho hai mode và history.

[CONSTRAINT]
- Không tự quy đổi size, kiểm tra kho, chọn sản phẩm bằng AI, tính giá, xác nhận payment, đổi order/review/user state hoặc fake success.
- Không dùng innerHTML cho response AI; dùng textContent/Blade escaping. Link sản phẩm chỉ dùng URL nội bộ backend cấp; không lấy giá/ảnh từ AI.
- Không lưu history Guest hoặc mode hỏi size; không dựng trạng thái giả.
- Chỉ Blade/progressive enhancement. Sở hữu resources/views/admin/orders/**, admin/reviews/**, admin/users/**, resources/views/chatbot/** và JS riêng. TV1 quản lý layout/assets entry; TV2 quản product detail.
- Không sửa route registry/backend/migration/.env/data; không migrate:fresh/xóa dữ liệu.
- Dùng @csrf/@method, route đã xác nhận; route thiếu phải ghi contract.
- Responsive, accessible, empty/loading/error/success; không đổi dependencies.

[OUTPUT]
Bàn giao admin orders/reviews/users và chatbot partial/widget/script; route/actions/data contract; hướng dẫn TV1 nhúng widget; bảo vệ nội dung hiển thị; backend blockers và cập nhật PROGRESS.md.
