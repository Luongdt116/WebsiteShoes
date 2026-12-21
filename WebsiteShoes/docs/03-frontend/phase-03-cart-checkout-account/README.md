# Frontend phase 03 — Cart, Checkout và Account

## Mục tiêu
Auth, account, profile, giỏ Guest/Customer, checkout COD/chuyển khoản, VietQR demo và order list của khách.

## Phân công
TV4 sở hữu account/auth/cart/checkout và order list/cancel phía khách. TV4 cũng sở hữu admin order/review screens theo phase 04. Shared layout do TV1; product detail/review form do TV3.

## Ràng buộc
Giỏ Guest dùng cookie token và backend merge sau login. Giá/tổng, tồn kho, QR, payment state và quyền cancel do server quyết định. Không có trang QR history hoặc order success riêng.

## Snapshot bàn giao phase
- Trạng thái: Đang làm
- Tiến độ: 55%
- Hoàn tất / file chính: Account profile/password và guest auth forms tại `resources/views/account/index.blade.php`, `account/partials/{_auth-forms,_orders}.blade.php`; `resources/views/cart/{index.blade.php,partials/_item-row.blade.php}`; `resources/views/checkout/{index.blade.php,partials/*}`; contract route/input/validation trong `ROUTE_DATA_CONTRACT.md`
- Quyết định UI/data: Account dùng `layouts.app` và form tokens/classes TV1. Profile/password forms có CSRF, server validation/flash, email readonly; auth guest có login/register tabs và CSRF. Mọi form bị disable nếu route chưa đăng ký; không thêm URL forgot-password. Customer order list đã có snapshot/status/total server và cancel chỉ hiện khi `can_cancel` + route thật; Cart có GET list và server-form quantity update/remove; total/subtotal/price/stock là dữ liệu server; Checkout có shipping/payment/summary UI, CSRF POST, payment methods và QR chỉ render từ server response; QR không tạo cục bộ. Tạo order/checkout routes chưa đăng ký.
- Blocker/route-data còn thiếu: `routes/web.php` chỉ có `/`; backend cần đăng ký GET `/account` kèm order data, PUT profile/password, POST `/login`, `/register`, POST `/orders/{order}/cancel`, GET `/cart`, PATCH `/cart/items/{item}`, DELETE `/cart/items/{item}`, GET/POST `/checkout`, middleware `auth`/`guest`, user fields và validation như contract.
- Bằng chứng đối chiếu mẫu: Đối chiếu account profile/password, guest auth và cart index/item-row trong `ui-user-reference.zip`; dùng shell/class TV1, không nạp theme/CSS ZIP. Cart dùng submit server để giá/tổng không tính phía client. Checkout đối chiếu các partial shipping/summary/payment/VietQR; không mang CSS/JS riêng của ZIP.
- Bước tiếp theo / TV nhận handoff: Backend xác nhận account routes/validation; backend xác nhận order/payment/QR contract; tiếp theo TV4 chờ nối routes và acceptance.