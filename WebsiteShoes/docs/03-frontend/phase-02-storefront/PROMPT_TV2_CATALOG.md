# Prompt TV2 — Catalog giày và phụ kiện

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách trang danh sách giày và phụ kiện.

[CONTEXT]
Dự án Laravel 12, Blade, Vite, Tailwind CSS v4. UI màn hình tham khảo tại docs/03-frontend/phase-01-setup/ui-user-reference.zip, gồm resources/views/products/index.blade.php, products/partials/_filter-shoes.blade.php, accessories/index.blade.php và CSS liên quan. Shell/token/component chuẩn lấy từ TV1 đã bàn giao: layouts.app, app.css, x-product-card, x-price-box, x-rating-stars và x-pagination. Đọc component-guide.md, FE_REFERENCE_AND_WORKFLOW.md, README phase 02 và ROUTE_DATA_CONTRACT.md.

[TASK]
1. Trang giày giữ small-container; hàng tiêu đề/sort theo mẫu; filter bar; lưới x-product-card; phân trang. Không tự thêm search box hoặc section nếu view mẫu không có.
2. Filter giày gồm sort giá tăng/giảm, chỉ giảm giá, giới tính, size. Dùng GET và giữ giá trị đang chọn khi submit/reset/paginate.
3. Trang phụ kiện dùng heading, filter, product grid và paginator cùng nhịp/thứ tự của accessories/index mẫu; filter đúng theo giá/sale/category phụ kiện, không hiện filter giới tính/size giày.
4. Product card bắt buộc dùng x-product-card của TV1; giữ ảnh, badge sale, tên, rating, giá và thứ tự nội dung. Không tự tạo card/CSS khác để tránh lệch lưới.
5. Có trạng thái kết quả rỗng, filter invalid, lỗi backend và pagination; giữ layout ổn định và thông báo từ server.
6. Đảm bảo chatbot theo mẫu được TV3 tích hợp không che filter/card hoặc phá responsive. Báo TV1 nếu component chuẩn thiếu prop/variant.
7. Ghi query keys, options, paginator và data shape cần Controller cấp vào ROUTE_DATA_CONTRACT.md.

[CONSTRAINT]
- TV1 thắng về font, màu, spacing, header/footer, grid, shared component. Dùng Be Vietnam Pro, #ff523b/#563434 và layout.app; không áp lại CSS base hoặc font khác từ ZIP.
- Chỉ sở hữu products/index, accessories/index, filter partials và JS/CSS riêng qua @push. Không sửa layouts/app.css/app.js hoặc trang product detail.
- Không hard-code sản phẩm/giá/tồn kho/rating/category. Không tính giá, lọc dataset hay xác nhận stock trong Blade/JS.
- Chỉ dùng named route đã xác nhận; thiếu route/data thì ghi blocker, không tạo URL/success giả. Không thêm framework/dependency.

[OUTPUT]
Bàn giao listing giày/phụ kiện, filters, cards, empty/error/loading/pagination states, contract và danh sách file. Cập nhật README phase 02 và progress-frontend.md; ghi evidence đối chiếu hai trang trong ZIP và handoff cho TV1/TV3.