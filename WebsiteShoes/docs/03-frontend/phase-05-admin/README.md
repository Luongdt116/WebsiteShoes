# Frontend phase 05 — Admin

## Mục tiêu
Dashboard, quản lý sản phẩm/danh mục/tồn kho/bảng size/người dùng và luồng đơn/review.

## Phân công
- TV5: dashboard, admin catalog, product variants/stock, categories, size charts và user list/lock.
- TV4: admin orders và review moderation.
- TV1: admin layout, sidebar/topbar, form components dùng chung.

## Ràng buộc
Mỗi form tạo/sửa ở trang riêng; action chỉ hiển thị khi server cho phép. Revenue, quyền, slug, stock, lock và state transitions không tính trong Blade/JS.

## Snapshot bàn giao phase
- Trạng thái: Đang làm
- Tiến độ: 40%
- Hoàn tất / file chính: `resources/views/admin/dashboard.blade.php`; `resources/views/admin/products/{index,create,edit,form,stock}.blade.php`; `resources/views/admin/categories/{index,create,edit,form}.blade.php`
- Quyết định UI/data: Dashboard dùng layouts.admin và helper money; Products có list/filter/pagination, trang tạo/sửa riêng, upload nhiều ảnh và variant rows; stock là trang riêng. Categories có list và form create/edit riêng theo pattern tham khảo; delete chỉ hiện khi route có thật. Dữ liệu hiển thị lấy từ server, form bị khóa khi route chưa đăng ký. Đối chiếu cấu trúc với ZIP Admin; shell TV1 thắng về theme/class.
- Blocker/route-data còn thiếu: `routes/web.php` chỉ có `/`; chưa có routes/controllers/data Admin. Backend cần xác nhận route names, middleware `auth/not.locked/role:admin`, input/output và validation ghi trong `ROUTE_DATA_CONTRACT.md`. Badge component Admin TV1 cần đồng bộ (hiện tiếp tục dùng `.badge`).
- Bằng chứng đối chiếu mẫu: Đã xem source trong `ui-admin-reference.zip` cho dashboard, Products (`admin/products/index`, `create`, `edit`, `stock`, partial form/uploader/variant) và Categories (`admin/categories/index`, `edit`); cấu trúc bám mẫu, shell/font/class theo TV1.
- Bước tiếp theo / TV nhận handoff: TV1 xác nhận badge Admin và khả năng shared input/form component; TV4 xác nhận dashboard/orders fields & state labels; backend đăng ký route/data cho Products. Tiếp theo TV5 làm size charts.