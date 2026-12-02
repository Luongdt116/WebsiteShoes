# Prompt TV2 — Danh mục và duyệt sản phẩm

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách khám phá sản phẩm từ danh sách đến chi tiết.

[CONTEXT]
Dự án: D:\WORK\NAM4\1Laravel\WebsiteShoes\WebsiteShoes, Laravel 12/PHP 8.2+, MySQL qua XAMPP, Blade + Vite + Tailwind CSS v4. Dự án chưa có routes/views nghiệp vụ. Ý tưởng v4 tách catalog giày và phụ kiện; schema quản lý kho theo product_variants. Route dự kiến ở FE_PHASE_01/ROUTE_DATA_CONTRACT.md. TV1 sở hữu layout/tokens/components chung; dùng contract đã bàn giao.

[TASK]
1. Làm danh sách giày/phụ kiện. Giày lọc giá/giảm giá, giới tính, size; phụ kiện lọc giá/giảm giá và category. Giữ filter trên URL khi phân trang; có loading, empty results và reset.
2. Dùng product card chung, hiển thị giá gốc/sale, badge, rating, ảnh.
3. Làm product detail chung: gallery đổi ảnh chính, SKU, giá, mô tả, rating, related, chọn variant/size, quantity và tồn kho. Sản phẩm không cần size thì ẩn size selector và dùng variant mặc định theo backend.
4. Dùng modal shell chung để nạp bảng size; chỉ hiện nút nếu category có chart_key; có loading/error.
5. Hiển thị review mới nhất, lọc sao và nạp thêm theo contract. Form review dùng reviews.store; Guest nhận phản hồi login-required, Customer thấy validation server; chỉ approved hiển thị.
6. Ghi biến Blade, query filters, image/variant shape, review response và blockers backend.

[CONSTRAINT]
- Không tính giá sale, stock, rating hoặc quyền mua trong JS/Blade.
- Không giả lập add-to-cart/review thành công. Form dùng route đã xác nhận, @csrf và @method khi cần.
- Không tạo route/controller/migration/model hay truy vấn DB trong Blade. Route thiếu ghi blocker.
- Chỉ sở hữu resources/views/products/**, resources/views/accessories/** và JS riêng. Không sửa layout, app.css/app.js hoặc component chung; yêu cầu TV1 tích hợp.
- Không dùng SPA/framework frontend hoặc dữ liệu hard-code giả thành thật.
- Không xóa dữ liệu, chạy migrate:fresh, sửa .env hoặc dependencies.
- Responsive, keyboard/focus, labels, alt và empty/error states.

[OUTPUT]
Bàn giao list giày/phụ kiện, detail, partials filters/gallery/size/reviews; script riêng nếu cần; route/method/field/response contract; states, backend blockers và cập nhật PROGRESS.md.
