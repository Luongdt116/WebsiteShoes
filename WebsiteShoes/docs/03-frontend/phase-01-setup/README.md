# Frontend phase 01 — Setup và giao diện dùng chung

## Mục tiêu
Chốt layout storefront/admin, design tokens, header/footer, component dùng chung, form states, điểm nạp script và route handoff để các trang sau không tạo hệ thống riêng.

## Trạng thái dự án
Nhánh WebsiteShoes mới có Laravel 12 skeleton, Blade welcome view, Vite và Tailwind CSS v4. ui-reference.zip hiện không dùng được làm baseline: 84 Blade view rỗng (0 byte), CSS/JS chỉ là file khởi tạo, không có ảnh. Cần bổ sung screenshot/Figma export hoặc ZIP source thật trước khi xác nhận độ giống giao diện. Không thay Tailwind bằng Bootstrap chỉ vì prompt mẫu FurnitureShop dùng Bootstrap.

## File mục tiêu
- Layouts và components tại resources/views/layouts, resources/views/components.
- CSS entry hiện tại: resources/css/app.css.
- JS entry hiện tại: resources/js/app.js.
- Route/data proposal: ROUTE_DATA_CONTRACT.md.

## Phụ trách
TV1 sở hữu layout, tokens, component, entry point và điều phối tích hợp. Mỗi thành viên chỉ thêm module/script riêng rồi gửi yêu cầu TV1 ghép vào điểm dùng chung.

## Snapshot bàn giao phase
- Trạng thái: Chưa bắt đầu
- Tiến độ: 0%
- Hoàn tất / file chính: Chưa có
- Quyết định UI/data: Theo prompt phase và FE_REFERENCE_AND_WORKFLOW.md
- Blocker/route-data còn thiếu: UI mẫu chưa có nội dung thật; cần screenshot/Figma hoặc ZIP source đầy đủ
- Bằng chứng đối chiếu mẫu: Chưa có
- Bước tiếp theo / TV nhận handoff: Bổ sung UI reference trước khi TV1 chốt visual
## Tài liệu UI tham khảo
- Archive nội bộ: ui-reference.zip (hiện thiếu nội dung giao diện; không dùng để chốt visual).
- Đầu vào còn thiếu: screenshot hoặc source UI có nội dung, kèm viewport/trạng thái và mapping tới từng màn hình.
- Quy tắc dùng mẫu và hiệu năng: ../FE_REFERENCE_AND_WORKFLOW.md.