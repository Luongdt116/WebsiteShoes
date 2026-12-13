# Prompt TV5 — Dashboard và Admin catalog

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách dashboard, sản phẩm/tồn kho, danh mục, size chart và người dùng Admin.

[CONTEXT]
Dự án Laravel 12, Blade, Vite, Tailwind CSS v4. Màn hình tham khảo trong docs/03-frontend/phase-01-setup/ui-admin-reference.zip: admin/dashboard, products, categories, size-charts, users và partials/CSS. Chuẩn shell thực tế do TV1 bàn giao tại layouts.admin/admin-guest và component-guide.md; TV4 phụ trách admin/orders và admin/reviews. Đọc FE_REFERENCE_AND_WORKFLOW.md, ROUTE_DATA_CONTRACT.md và README phase 05.

[TASK]
1. Dashboard dùng layouts.admin: 4 stat cards; grid2 gồm chart số đơn theo trạng thái và bảng best sellers; dưới là bảng recent orders. Giá, số lượng và status là data server.
2. Products index: page title, toolbar/search/filter, table/list có thumbnail, SKU/name/category/prices/stock/status và actions; pagination, empty/error. Create/edit là trang riêng theo source; form có thông tin cơ bản, category/gender/price/description, image uploader nhiều ảnh và variant rows theo size/SKU/stock. Stock page riêng có bảng size và quantity.
3. Categories: bảng và thao tác create/edit/delete theo route; giữ modal/form pattern đúng view mẫu. Size charts: list/select nhóm, editor nhiều dòng size_label/reference_value/min/max/sort, thêm/xóa dòng và preview bảng hướng dẫn. Không đổi key nếu đã có dữ liệu liên quan.
4. Users: search/list/pagination, email/name/role/locked state; lock/unlock chỉ hiện khi backend cho phép và có feedback.
5. Dùng đúng class/layout Admin TV1: .sidebar/.topbar/.content/.card/.stat/.stats/.grid2/.bar/.wrap/.btn/.badge/.chart/.modal/.mc, responsive <=800px và helpers openM/closeM/toast/money. Chỉ thêm CSS riêng nhỏ qua @push nếu mẫu cần.
6. Xác nhận với TV1 về badge component. Hiện x-badge tạo ui-badge nhưng admin shell đang style .badge; dùng markup/class Admin hiện có cho tới khi contract được sửa. Không dùng x-modal storefront trong Admin.
7. Gửi TV1 yêu cầu shared component còn thiếu, TV4 contract dashboard/orders, và ghi route/method/middleware/input/output/validation từng form.

[CONSTRAINT]
- Admin TV1 là chuẩn cuối: Be Vietnam Pro, brand #ff523b, dark #563434, nền #f5f6fa, sidebar 230px, topbar/card/table styles và responsive behavior. Không dùng Poppins/theme hoặc admin shell khác của ZIP.
- Không sửa layout/admin inline CSS/helper, shared app.css/app.js, routes/backend/models/services/migrations/.env/data.
- Không tự tính revenue/stock/slug/quyền/status. Không fake success, không tạo URL/endpoint giả.
- Form create/edit theo đúng màn hình mẫu; không tự chuyển page sang modal hoặc ngược lại.
- Responsive/accessibility, csrf, validation, empty/error/success state theo backend.

[OUTPUT]
Bàn giao dashboard/products/categories/stock/size-charts/users views và JS riêng; contract, file paths, component requests, blockers và handoff TV1/TV4. Cập nhật README phase 05 và progress-frontend.md; ghi bằng chứng đối chiếu UI Admin.