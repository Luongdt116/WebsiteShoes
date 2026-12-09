# Chuẩn giao diện, hiệu năng và bàn giao phase FE

## Nguồn giao diện chuẩn
- File tại docs/03-frontend/phase-01-setup/ui-reference.zip hiện chưa phải mẫu UI dùng được: archive có 84 Blade view nhưng tất cả đều 0 byte; CSS/JS chỉ là file khởi tạo, không có ảnh. Đánh dấu đây là blocker về visual reference. Không suy diễn rằng các file rỗng là giao diện đã duyệt và không tuyên bố đã khớp mẫu.
- DOCX prompt mẫu chỉ quy định cấu trúc [ROLE]–[CONTEXT]–[TASK]–[CONSTRAINT]–[OUTPUT], không phải mẫu UI. WebsiteShoes đích dùng Laravel 12, Blade, Vite và Tailwind CSS v4; tái tạo UI bằng stack đích, không mang dependency, backend hay cấu hình từ ZIP sang.
- Nếu màn hình không có trong ZIP, chọn pattern gần nhất trong mẫu và đối chiếu nghiệp vụ đã duyệt. Ghi phần suy luận vào README phase; nếu thiếu dữ liệu làm thay đổi UX thì ghi blocker thay vì tự thiết kế lại.

## Đầu vào cần bổ sung để chốt UI
Cần có ít nhất một nguồn thực cho từng nhóm màn hình: screenshot desktop/mobile có cùng viewport hoặc Figma/ảnh export; hoặc ZIP source với Blade/CSS/JS và asset không rỗng. Đặt screenshot/asset trong thư mục phase-01-setup/ui-reference/ (hoặc thư mục con theo trang) và lập bảng mapping tên file → trang/trạng thái/viewport trong README phase 01. Khi chưa có reference, có thể làm phần không phụ thuộc nhưng giữ trạng thái UI là blocked/chưa xác minh; không chốt “giống y hệt”.
## Giữ giao diện giống mẫu
Giữ cấu trúc và thứ tự khối, chiều rộng container, lưới/cột, breakpoint, màu, font, line-height, khoảng cách, viền, bo góc, bóng, icon, tỷ lệ/crop ảnh, nhãn, nội dung và trạng thái. Giữ cách hoạt động ở desktop/mobile. Không tự đổi theme, thêm/bỏ section, thay copy hoặc “làm đẹp lại”; chỉ đổi binding sang dữ liệu Blade/server và route đã xác nhận. Thiếu ảnh/font gốc thì báo blocker, không tự thay asset làm đổi nhận diện. So sánh cùng trang, trạng thái và viewport (1440×900 desktop, 390×844 mobile) khi có thể; ghi sai khác được duyệt vào phase README.

## Tối ưu tải mà không đổi giao diện
- Giữ Blade server-rendering và progressive enhancement; JS chỉ cho tương tác cần thiết. Defer script không thiết yếu, tránh thư viện nặng cho tác vụ nhỏ.
- Ảnh giữ đúng asset, tỷ lệ và crop; khai báo width/height hoặc aspect-ratio, dùng kích thước phù hợp và srcset/sizes khi có nhiều bản. Lazy-load ảnh dưới màn đầu; không lazy-load ảnh LCP/hero đầu trang. Chỉ preload đúng ảnh/font dùng ngay.
- Ưu tiên asset cục bộ theo mẫu; không thêm dependency/framework hoặc font/ảnh ngoài không cần thiết.
- Chỉ bỏ CSS/JS trùng hoặc không dùng khi chắc chắn không đổi UI/trạng thái. Tránh layout shift, script đồng bộ chặn render, request thừa và hiệu ứng nặng.
- Nếu đo, so sánh cùng trang/viewport/trình duyệt/điều kiện mạng, ghi công cụ và kết quả; không tuyên bố nhanh hơn khi chưa đo. Mục tiêu khi đo: LCP ≤2,5s, INP ≤200ms, CLS ≤0,1. Không hy sinh độ giống mẫu để đạt điểm.

## Quy trình và ghi nhớ giữa các lần chạy
1. Khi bắt đầu/làm tiếp, chỉ đọc prompt đang làm, file này, README phase liên quan, progress-frontend.md, route/data contract nếu cần và mã nguồn ZIP của đúng màn hình. Chỉ mở tài liệu tổng/phase khác khi có dependency cụ thể.
2. Không lặp nội dung đã chốt trong prompt/handoff. Tiếp tục phần độc lập nếu có blocker.
3. Khi đóng phase, cập nhật README phase và progress-frontend.md. README là snapshot ngắn, không chép lại đặc tả.
4. Snapshot ghi: trạng thái/%, đầu việc và file đã xong, quyết định UI/data, route/data thiếu hoặc blocker (“Không có” nếu hết), bước tiếp theo và TV nhận handoff, evidence đối chiếu nếu có.
5. Progress là nguồn trạng thái chung: cập nhật phase/member, %, ngày, blocker và một dòng nhật ký. Không đánh dấu hoàn tất nếu chưa có bàn giao; Acceptance chỉ hoàn tất khi có bằng chứng kiểm tra thực tế.
6. Lần chạy prompt sau dùng snapshot mới nhất thay lịch sử chat; không đọc lại phase đã đóng nếu không phụ thuộc.
7. Phase nhiều thành viên chỉ đóng khi tất cả đầu việc đã có trạng thái và handoff; blocker phải ghi rõ, không báo hoàn tất.