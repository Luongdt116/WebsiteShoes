# 03 — Frontend

Frontend chia theo phase và có 5 prompt với phạm vi/file ownership riêng. Dự án dùng Laravel 12, Blade, Vite và Tailwind CSS v4; route trong ZIP tham khảo chưa có trong dự án đích.

Mẫu màn hình User/Admin: docs/03-frontend/phase-01-setup/ui-user-reference.zip và docs/03-frontend/phase-01-setup/ui-admin-reference.zip. Shell TV1 là chuẩn chung. Quy tắc chi tiết: [FE_REFERENCE_AND_WORKFLOW.md](FE_REFERENCE_AND_WORKFLOW.md). Cập nhật phase, người nhận, trạng thái, % và blocker tại [progress-frontend.md](progress-frontend.md). Route/data proposal ở [phase-01-setup/ROUTE_DATA_CONTRACT.md](phase-01-setup/ROUTE_DATA_CONTRACT.md).

| Thành viên | Phạm vi chính | Prompt |
|---|---|---|
| TV1 | Shared UI, home/about/contact, điều phối tích hợp | [Nền tảng giao diện](phase-01-setup/PROMPT_TV1_NEN_TANG.md) |
| TV2 | Listing giày/phụ kiện, lọc/tìm kiếm | [Catalog](phase-02-storefront/PROMPT_TV2_CATALOG.md) |
| TV3 | Product detail, size guide, reviews khách, chatbot | [Product detail + Chatbot](phase-02-storefront/PROMPT_TV3_PRODUCT_CHATBOT.md) |
| TV4 | Auth/account/cart/checkout/customer orders; admin orders/reviews | [Customer + order/review operations](phase-03-cart-checkout-account/PROMPT_TV4_CUSTOMER_ORDERS.md) |
| TV5 | Admin dashboard, catalog, inventory, charts, users | [Admin catalog](phase-05-admin/PROMPT_TV5_ADMIN_CATALOG.md) |

Phase folders là bản đồ tiến độ; một thành viên có thể sở hữu đầu việc qua nhiều phase. Không sửa route/backend song song khi làm FE. Field/response chưa được xác nhận ghi thành blocker thay vì đoán.

Phase 04 giữ tên theo cấu trúc nhóm; WebsiteShoes hiện không có bảng returns trong schema, nên phần return/refund chưa thuộc scope.
