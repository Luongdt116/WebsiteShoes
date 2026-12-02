# Frontend phase 01 — Setup và giao diện dùng chung

## Mục tiêu
Chốt layout storefront/admin, design tokens, header/footer, component dùng chung, form states, điểm nạp script và route handoff để các trang sau không tạo hệ thống riêng.

## Trạng thái dự án
Nhánh WebsiteShoes mới có Laravel 12 skeleton, Blade welcome view, Vite và Tailwind CSS v4. Chưa có theme hoặc UI high-fidelity; đề xuất theme cần được nhóm thống nhất. Không thay Tailwind bằng Bootstrap chỉ vì prompt mẫu FurnitureShop dùng Bootstrap.

## File mục tiêu
- Layouts và components tại resources/views/layouts, resources/views/components.
- CSS entry hiện tại: resources/css/app.css.
- JS entry hiện tại: resources/js/app.js.
- Route/data proposal: ROUTE_DATA_CONTRACT.md.

## Phụ trách
TV1 sở hữu layout, tokens, component, entry point và điều phối tích hợp. Mỗi thành viên chỉ thêm module/script riêng rồi gửi yêu cầu TV1 ghép vào điểm dùng chung.
