# Frontend phase 01 — Setup và giao diện dùng chung

## Mục tiêu
Chốt layout storefront/admin, design tokens, header/footer, component dùng chung, form states, điểm nạp script và route handoff để các trang sau không tạo hệ thống riêng.

## Trạng thái dự án
Nhánh WebsiteShoes mới có Laravel 12 skeleton, Blade welcome view, Vite và Tailwind CSS v4. Mã nguồn UI tham khảo được lưu tại ui-reference.zip; dùng Blade/CSS/JS bên trong làm baseline. ZIP không có file ảnh, nên asset hình ảnh cần được bổ sung hoặc ghi rõ là blocker trước khi chốt độ giống tuyệt đối. Không thay Tailwind bằng Bootstrap chỉ vì prompt mẫu FurnitureShop dùng Bootstrap.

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
- Blocker/route-data còn thiếu: Chưa rà soát
- Bằng chứng đối chiếu mẫu: Chưa có
- Bước tiếp theo / TV nhận handoff: Chưa phân công
## Tài liệu UI tham khảo
- Archive nội bộ: ui-reference.zip (view Blade, CSS và JavaScript để đối chiếu cấu trúc/hành vi).
- Đầu vào ảnh: archive hiện không chứa ảnh; thêm screenshot/asset tại phase này nếu cần đối chiếu chính xác hình ảnh.
- Quy tắc dùng mẫu và hiệu năng: ../FE_REFERENCE_AND_WORKFLOW.md.