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
- Trạng thái: Chờ review
- Tiến độ: 100% UI
- Hoàn tất / file chính: `resources/views/admin/auth/login.blade.php` dùng `layouts.admin-guest`; `resources/views/admin/dashboard.blade.php`; `resources/views/admin/products/{index,create,edit,form,stock}.blade.php`; `resources/views/admin/categories/{index,create,edit,form}.blade.php`; `resources/views/admin/size-charts/{index,create,edit}.blade.php` + `partials/_editor.blade.php`; `resources/views/admin/users/index.blade.php`; `resources/views/admin/orders/{index,show}.blade.php`; `resources/views/admin/reviews/index.blade.php` (bổ sung theo yêu cầu tiếp tục Orders/Reviews)
- Quyết định UI/data: Dashboard dùng layouts.admin và helper money; Products có list/filter/pagination, trang tạo/sửa riêng, upload nhiều ảnh và variant rows; stock là trang riêng. Categories có list và form create/edit riêng theo pattern tham khảo; delete chỉ hiện khi route có thật. Size charts có group list/select, edit/create riêng, các trường size_label/reference_value/min/max/sort và preview client-side; chart key khóa khi sửa. Users có search/status filter/pagination, hiển thị name/email/role/locked state; lock/unlock chỉ hiện khi routes tương ứng tồn tại và flash feedback lấy từ server. Dữ liệu hiển thị lấy từ server, form bị khóa khi route chưa đăng ký. Đối chiếu cấu trúc với ZIP Admin; shell TV1 thắng về theme/class.
- Blocker/route-data còn thiếu: `routes/web.php` chỉ có `/`; chưa có routes/controllers/data Admin. Backend cần xác nhận login route và route names, middleware `guest/auth/not.locked/role:admin`, input/output và validation ghi trong `ROUTE_DATA_CONTRACT.md`. Badge component Admin TV1 cần đồng bộ (hiện tiếp tục dùng `.badge`).
- Bằng chứng đối chiếu mẫu: Đã xem source trong `ui-admin-reference.zip` cho login, dashboard, Products (`admin/products/index`, `create`, `edit`, `stock`, partial form/uploader/variant) Categories (`admin/categories/index`, `edit`) và Size charts (`admin/size-charts/index`, `create`, `edit`, form/row partial); cấu trúc bám mẫu, shell/font/class theo TV1.
- Bước tiếp theo / TV nhận handoff: TV1 xác nhận badge Admin và khả năng shared input/form component; TV4 xác nhận dashboard/orders fields & state labels; backend đăng ký route/data cho Products/Categories/Size charts. TV1: xác nhận badge Admin và shared form/table component còn thiếu. TV4: chốt contract field/status dashboard và orders để dashboard dùng thống nhất. Backend: đăng ký route/data và validation cho các màn Admin. TV5 đã bàn giao các màn hình trong phạm vi; Admin Orders list/detail và review moderation list đã có UI; toàn bộ thao tác trạng thái chờ route/backend thật. Phân công TV4 ban đầu vẫn giữ, phần Orders/Reviews được bổ sung theo yêu cầu làm tiếp tuần tự.
