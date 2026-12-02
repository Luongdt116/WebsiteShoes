# Prompt TV4 — Admin dashboard và catalog

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách dashboard và admin sản phẩm, tồn kho, danh mục, bảng size.

[CONTEXT]
Dự án: D:\WORK\NAM4\1Laravel\WebsiteShoes\WebsiteShoes, Laravel 12/PHP 8.2+, MySQL qua XAMPP, Blade + Vite + Tailwind CSS v4. Ý tưởng v4 yêu cầu form Admin là trang riêng, không modal. Tồn kho theo product_variants; category có group_type/size_chart_key; product có thể soft delete. Route tham khảo nằm trong ROUTE_DATA_CONTRACT.md. TV1 sở hữu admin layout/components/tokens.

[TASK]
1. Làm dashboard: doanh thu đơn completed, tổng đơn, pending, low stock, đơn theo trạng thái, bestseller, recent orders; chỉ render dữ liệu backend.
2. Làm product list (tên/SKU search, category/status filter, pagination/empty), create/edit và stock theo size.
3. Làm category list/create/edit, group_type/size_chart_key; làm size chart list/create/edit, dòng size và preview dùng modal/table component chung.
4. Dùng admin shell và thông báo từ TV1; ghi yêu cầu component còn thiếu.
5. Ghi contract route/method/input/response/validation/action cho từng trang.

[CONSTRAINT]
- Server quyết định quyền, actions, doanh thu, slug, tồn kho và validation.
- Không dùng modal cho form create/edit.
- Không hard-delete sản phẩm/category; không xóa category đang có product; không đổi chart_key sau tạo; không tự làm nguồn kiểm tra khoảng overlap.
- Không sửa backend, migration, route registry, .env hoặc dữ liệu; không chạy migrate:fresh.
- Chỉ sở hữu resources/views/admin/dashboard/**, admin/products/**, admin/categories/**, admin/size-charts/** và JS riêng. Không sửa shared layout/components/app.css/app.js.
- Dùng @csrf/@method và route đã xác nhận; không link giả/success giả; không SPA/framework mới.
- Responsive, accessible, empty/error/success; không đổi dependency.

[OUTPUT]
Bàn giao dashboard, products/create/edit/stock, categories, size charts; route/middleware/field/response contract; blocker upload ảnh/dashboard; file cần TV1 tích hợp; cập nhật PROGRESS.md.
