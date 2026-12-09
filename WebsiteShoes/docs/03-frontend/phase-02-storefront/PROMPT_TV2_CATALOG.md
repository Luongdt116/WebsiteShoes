# Prompt TV2 — Danh sách và bộ lọc sản phẩm

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách khám phá sản phẩm trên storefront: trang danh sách giày và phụ kiện.

[CONTEXT]
Dự án Laravel 12/PHP 8.2+, MySQL qua XAMPP, Blade + Vite + Tailwind CSS v4 ở D:\WORK\NAM4\1Laravel\WebsiteShoes\WebsiteShoes. Nhánh hiện tại chưa có route/view domain. Thiết kế yêu cầu trang giày và phụ kiện dùng bộ lọc riêng. TV1 sở hữu layout, CSS tokens và product-card component; TV3 sở hữu product detail, reviews và chatbot. Hợp đồng route/data ở docs/03-frontend/phase-01-setup/ROUTE_DATA_CONTRACT.md.

Tham chiếu bắt buộc: đọc docs/03-frontend/FE_REFERENCE_AND_WORKFLOW.md và đối chiếu màn hình trong ZIP mẫu trước khi làm.

[TASK]
- Chi tiết UI: listing giày/phụ kiện phải giữ đúng heading, intro, vị trí filter, toolbar/sort, grid, card và pagination theo hai view mẫu. Filter giày gồm price sort, sale-only, gender, size; phụ kiện gồm price sort, sale-only, accessory category. GET submit phải giữ query khi paginate; reset trả về trạng thái mặc định. Card ảnh/badge/tên/giá/rating/link đúng thứ tự mẫu. Có empty, invalid-filter và loading/error state mà không làm xô lệch bố cục.
1. Làm trang danh sách giày và phụ kiện theo layout và component chung.
2. Giày có lọc giá tăng/giảm, chỉ hàng giảm giá, giới tính và size. Phụ kiện có lọc giá/giảm giá và loại phụ kiện. Dùng form GET/query string để filter giữ nguyên khi phân trang.
3. Hiển thị kết quả, trạng thái filter đang chọn, reset, paginator, empty state, lỗi/loading phù hợp với server-rendered UI.
4. Hiển thị sản phẩm bằng shared product card; không tự dựng card riêng nếu props chung đã có. Link tới trang chi tiết bằng named route đã xác nhận.
5. Ghi rõ query parameter, data shape, paginator và filter options cần Controller cung cấp; báo TV1 nếu thiếu component.

[CONSTRAINT]
- Giữ giao diện giống mẫu và chỉ tối ưu tải theo FE_REFERENCE_AND_WORKFLOW.md; mọi tối ưu phải bảo toàn hình ảnh, bố cục và tương tác.
- Không làm product detail, review form, chatbot, cart hoặc admin; đó là phạm vi thành viên khác.
- Không hard-code product, price, stock, rating, category hoặc filter options như dữ liệu thật.
- Không lọc/tính giá/kiểm tra kho trong JS hoặc Blade; server trả đúng dataset.
- Chỉ sở hữu resources/views/products/index và accessories/index cùng partial/filter/script riêng. Không sửa layout/shared CSS/JS entry/route registry/backend/.env.
- Route thiếu thì ghi contract; không tự tạo URL, endpoint hoặc thành công giả.
- Không dùng React/Vue/Inertia/SPA, không đổi dependencies hay chạy migrate:fresh.
- Giữ responsive, accessibility, focus, labels và query khi phân trang.

[OUTPUT]
- Sau mỗi phase được giao, cập nhật README phase và progress-frontend.md theo shared workflow: ghi file bàn giao, trạng thái/%, quyết định UI, blocker, evidence và handoff. Nếu prompt sở hữu nhiều phase, chốt trạng thái từng phase riêng.
Bàn giao hai trang listing, filter partials và script riêng nếu cần; route/query/data contract; trạng thái empty/error/loading; dependency TV1/TV3; cập nhật tiến độ.
