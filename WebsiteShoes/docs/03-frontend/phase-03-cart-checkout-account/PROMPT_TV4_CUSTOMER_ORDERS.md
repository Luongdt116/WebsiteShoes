# Prompt TV4 — Auth, tài khoản, giỏ, checkout, đơn hàng và review Admin

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách luồng mua hàng phía khách và màn hình Admin orders/reviews.

[CONTEXT]
Dự án Laravel 12, Blade, Vite, Tailwind CSS v4. UI User tham khảo docs/03-frontend/phase-01-setup/ui-user-reference.zip: account/index + partials, cart/index + item row, checkout/index + partials. UI Admin orders/reviews tham khảo docs/03-frontend/phase-01-setup/ui-admin-reference.zip. TV1 đã bàn giao layouts.app/admin/admin-guest, component-guide và shell chung. Đọc FE_REFERENCE_AND_WORKFLOW.md, route/data contract, README phase 03/04.

[TASK]
1. Account/Auth: cùng route /account có trạng thái Guest (redirect notice + login/register forms) và Customer (account header/logout, profile/password cards, order list). Form có lỗi server, giữ email/profile theo validation; không điền lại mật khẩu.
2. Cart: giữ bảng cart-page với ảnh/sản phẩm/size/đơn giá/quantity, nút update/remove, tổng và checkout CTA; có cart rỗng kèm CTA quay lại mua sắm. Guest/Customer dùng chung II. Badge header nhận cartCount từ server.
3. Checkout: small-container với tiêu đề, alert/error, hai cột form shipping và order summary; payment methods COD/bank transfer; VietQR nằm trong cùng trang theo điều kiện response. Nút đặt hàng, loading/stock errors và summary dùng server total.
4. Customer orders: hiển thị snapshot item/size/price, payment/status và chỉ show cancel khi backend cấp quyền; theo đúng vùng orders trong Account, không tự tạo QR history/order success page nếu reference không có.
5. Admin orders: dùng layouts.admin, table/filter/list và trang detail; thao tác cập nhật status/payment, history/note theo route/action server cấp. Admin reviews: list/filter/review content/product/user/rating/status, approve/reject với confirm/feedback server.
6. Admin form/modal dùng pattern hiện có của layouts.admin: class .modal/.mc/.x và helper openM/closeM. Không dùng x-modal storefront cho Admin cho tới khi TV1 sửa API/style.
7. Phối hợp TV1 về shared component, TV3 về review product detail và TV5 về Admin data; ghi rõ route/method/middleware/request/response/validation.

[CONSTRAINT]
- Kế thừa layout và palette của TV1; Admin dùng Be Vietnam Pro và shell TV1, không áp Poppins hoặc sidebar/topbar riêng từ ZIP.
- Chỉ sở hữu account/auth/cart/checkout/customer orders và admin/orders + admin/reviews; không sửa shared layout/assets, product detail/review form, admin catalog, routes/backend/database/.env.
- Không quản lý cart token/merge, tính tổng, trừ kho, tạo QR, xác nhận payment hoặc tự chuyển trạng thái bằng JS/Blade.
- Dùng @csrf/@method và named route đã xác nhận; không fake success. Guest cart merge do backend.
- Không dựng returns/refunds vì schema hiện không có. Không thêm SPA/dependency.

[OITPIT]
Bàn giao account/auth/cart/checkout/orders/admin orders/reviews; route/data contracts, action/states, danh sách file, blockers và handoff. Cập nhật README phase 03, README phase 04 và progress-frontend.md độc lập theo từng phase.