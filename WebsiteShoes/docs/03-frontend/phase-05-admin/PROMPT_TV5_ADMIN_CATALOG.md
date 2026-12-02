# Prompt TV5 — Dashboard và quản trị catalog

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách dashboard và admin catalog, tồn kho, danh mục, bảng size và quản lý người dùng.

[CONTEXT]
Dự án Laravel 12/PHP 8.2+, MySQL qua XAMPP, Blade + Vite + Tailwind CSS v4. Ý tưởng v4 yêu cầu forms Admin ở trang riêng; product có soft delete; stock theo product_variants; category trỏ size_chart_key. Route/data proposal ở docs/03-frontend/phase-01-setup/ROUTE_DATA_CONTRACT.md. TV1 sở hữu admin layout/components/tokens; TV4 sở hữu admin orders/reviews.

[TASK]
1. Làm dashboard hiển thị revenue completed, số đơn, pending, low-stock, order counts theo status, best sellers và recent orders từ data backend.
2. Làm admin products list/search/filter/pagination, create/edit, hình ảnh/variants và trang update stock theo size.
3. Làm categories list/create/edit với group_type, size_chart_key; làm size chart groups list/create/edit và preview dùng component chung.
4. Làm users list/search và lock/unlock actions chỉ khi backend trả trạng thái/action cho phép.
5. Gửi TV1 yêu cầu component/layout còn thiếu và TV4 contract nếu dashboard cần order fields; ghi route/method/middleware/input/output/validation cho từng trang.

[CONSTRAINT]
- Không tự tính revenue/stock/slug, quyết định quyền hoặc chuyển state; chỉ render dữ liệu/actions server cấp.
- Không dùng modal cho form tạo/sửa. Không hard-delete product; không xóa category/chart đang được dùng; không đổi chart_key sau khi tạo. Validation overlap do server cung cấp.
- Không sửa controller/model/service/request/migration/routes/.env hoặc dữ liệu; không migrate:fresh.
- Chỉ sở hữu resources/views/admin/dashboard/**, admin/products/**, admin/categories/**, admin/size-charts/**, admin/users/** và JS riêng. Không sửa admin orders/reviews (TV4), shared layout/assets (TV1).
- Dùng named routes đã xác nhận, @csrf/@method; không fake success, không tạo endpoint giả.
- Không dùng React/Vue/Inertia/SPA, không thay dependencies. Giữ responsive/accessibility và empty/error/success states.

[OUTPUT]
Bàn giao dashboard, admin product/category/stock/size chart/users screens; route/data contract, dependencies cho ảnh và thống kê; blocker backend; file cần TV1 tích hợp; cập nhật progress.
