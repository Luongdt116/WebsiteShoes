# Frontend phase 04 — Orders và Reviews

## WebsiteShoes scope
Tên thư mục giữ theo docs mẫu. Schema v3 và ý tưởng v4 của WebsiteShoes không có ReturnRequest/returns; không tạo màn đổi trả/hoàn tiền nếu nhóm chưa bổ sung đặc tả và schema.

## Phân công
- TV4: order list/cancel trong account, admin order list/detail/actions và admin review moderation.
- TV3: reviews public/form trên product detail; chỉ approved hiển thị, eligibility và pending state do backend trả.
- TV5 bàn giao dashboard order metrics cho TV4 theo data contract khi cần.

## Quy tắc
Order hiển thị snapshot tên/size/giá. Không tự suy diễn quyền, trạng thái, stock/refund hoặc review eligibility trong JavaScript.

## Snapshot bàn giao phase
- Trạng thái: Đang làm
- Tiến độ: 25%
- Hoàn tất / file chính: Admin orders list/detail tại `resources/views/admin/orders/{index,show}.blade.php`; admin review moderation tại `resources/views/admin/reviews/index.blade.php`; route/data contract bổ sung trong `ROUTE_DATA_CONTRACT.md`
- Quyết định UI/data: Order list/detail dùng `layouts.admin`; tổng tiền, labels/classes trạng thái, quyền thao tác và allowed transitions lấy từ server. Action chỉ hiện khi route tồn tại và backend cho phép; flash feedback server-side.
- Blocker/route-data còn thiếu: `routes/web.php` hiện chỉ đăng ký `/`; backend cần xác nhận admin order list/show/status/cancel/payment routes, middleware, fields và validation trong `ROUTE_DATA_CONTRACT.md`. Customer order/account flows chưa triển khai; routes Admin Orders/Reviews và backend data/validation chưa có.
- Bằng chứng đối chiếu mẫu: Đối chiếu `admin/orders/{index,show}.blade.php` và `admin/reviews/index.blade.php` trong `ui-admin-reference.zip`; dùng shell/style TV1, không dùng theme ZIP.
- Bước tiếp theo / TV nhận handoff: Backend xác nhận order contract; TV4 tiếp tục customer account/order flows và backend integration; TV1 xác nhận badge Admin; backend chốt Orders/Reviews route-data contract.