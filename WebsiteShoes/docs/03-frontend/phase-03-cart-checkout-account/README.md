# Frontend phase 03 — Cart, Checkout và Account

## Mục tiêu
Auth, account, profile, giỏ Guest/Customer, checkout COD/chuyển khoản, VietQR demo và order list của khách.

## Phân công
TV4 sở hữu account/auth/cart/checkout và order list/cancel phía khách. TV4 cũng sở hữu admin order/review screens theo phase 04. Shared layout do TV1; product detail/review form do TV3.

## Ràng buộc
Giỏ Guest dùng cookie token và backend merge sau login. Giá/tổng, tồn kho, QR, payment state và quyền cancel do server quyết định. Không có trang QR history hoặc order success riêng.

## Snapshot bàn giao phase
- Trạng thái: Đang làm
- Tiến độ: 25%
- Hoàn tất / file chính: Account profile/password và guest auth forms tại `resources/views/account/index.blade.php`, `account/partials/_auth-forms.blade.php`; contract route/input/validation trong `ROUTE_DATA_CONTRACT.md`
- Quyết định UI/data: Account dùng `layouts.app` và form tokens/classes TV1. Profile/password forms có CSRF, server validation/flash, email readonly; auth guest có login/register tabs và CSRF. Mọi form bị disable nếu route chưa đăng ký; không thêm URL forgot-password. Customer order list, cart/checkout chưa triển khai.
- Blocker/route-data còn thiếu: `routes/web.php` chỉ có `/`; backend cần đăng ký GET `/account`, PUT profile/password, POST `/login` và `/register`, middleware `auth`/`guest`, user fields và validation như contract.
- Bằng chứng đối chiếu mẫu: Đối chiếu `ui-user-reference.zip` account profile/password fields, guest auth forms và thứ tự hai cards; dùng shell/class TV1, không nạp theme/CSS ZIP.
- Bước tiếp theo / TV nhận handoff: Backend xác nhận account routes/validation; tiếp tục customer order list sau khi duyệt Account/Auth.