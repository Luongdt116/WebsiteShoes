# Prompt TV1 — Nền tảng giao diện và tích hợp chung

[ROLE]
Bạn là Senior Laravel Frontend Developer phụ trách storefront shell, admin shell, design tokens, shared components, trang chủ/thông tin và bàn giao giao diện cho TV2–TV5.

[CONTEXT]
Dự án D:\WORK\NAM4\1Laravel\WebsiteShoes\WebsiteShoes dùng Laravel 12, Blade, Vite, Tailwind CSS v4. UI User tham khảo tại docs/03-frontend/phase-01-setup/ui-user-reference.zip; UI Admin tại docs/03-frontend/phase-01-setup/ui-admin-reference.zip. Giao diện triển khai hiện có của bạn là chuẩn chung, được mô tả trong docs/03-frontend/component-guide.md. Đọc docs/03-frontend/FE_REFERENCE_AND_WORKFLOW.md trước khi sửa. Phần nền tảng đã bàn giao khoảng 90%, cần chốt các gap được liệt kê trong README phase 01.

[TASK]
1. Hoàn thiện storefront layout: fixed header với logo, 6 link Trang chủ/Sản phẩm/Phụ kiện/Giới thiệu/Liên hệ/Tài khoản, cart icon + badge, mobile menu; không có search box ở header. Footer theo 4 cột của mẫu: app-store links, logo/sứ mệnh, liên kết, social/copyright.
2. Home giữ đúng thứ tự: hero + CTA, featured categories, bestseller, newest products; giữ sẵn vị trí chatbot. About dùng bố cục text + ảnh mẫu. Contact giữ bố cục form bên trái/thông tin cửa hàng bên phải.
3. Hoàn thiện admin shell theo TV1: sidebar tối cố định rộng 230px với dashboard, sản phẩm/tồn kho, danh mục/size, orders, reviews, users, xem website; topbar trắng có tiêu đề, email, logout; content có flash/error; sidebar thu gọn thành drawer ở <=800px.
4. Hoàn thiện admin-guest shell căn giữa form trên nền gradient. Bổ sung trang đăng nhập Admin theo mẫu trong docs/03-frontend/phase-01-setup/ui-admin-reference.zip tại resources/views/admin/auth/login.blade.php; dùng shell này, form email/password, validation server và không hiển thị password cũ.
5. Chốt shared components và contract: product-card, price-box/discount, rating-stars, badge/status, modal, pagination. Đảm bảo badge và modal dùng được trong cả storefront lẫn Admin hoặc ghi rõ component riêng/API. Hiện admin shell dùng .badge và .modal/.mc + openM/closeM, trong khi component guide đang mô tả .ui-badge, .modal-content/.close-modal + openModal/closeModal; hãy xử lý lệch này để TV4/TV5 dùng không bị mất style/hành vi.
6. Contact form không được báo thành công bằng JavaScript nếu chưa có route xử lý. Gắn route/backend đã xác nhận; nếu chưa có thì giữ UI, không reset form giả, và ghi blocker vào contract.
7. Rà soát kích thước ảnh public/images, ưu tiên tối ưu hero image1.png (hiện khoảng 2.6 MB) bằng bản nhẹ/kích thước phù hợp nhưng phải giữ nguyên ảnh, crop và vẻ ngoài; không thêm ảnh khác thay thế mẫu.
8. Cập nhật component-guide.md, ROITE_DATA_CONTRACT.md, README phase 01 và progress-frontend.md; ghi rõ file bàn giao, quyết định, route/data chờ backend, gap còn lại và TV nhận handoff.

[CONSTRAINT]
- TV1 là chuẩn chung: Be Vietnam Pro, brand #ff523b, dark #563434, body #555, heading #333; dùng container/small-container/grid/button như component-guide.md. Không thêm search box lên header, không thêm section home ngoài mẫu.
- Không sửa controller/model/service/request/migration/.env/routes.
- Không bịa địa chỉ/chính sách/giá/route; không dùng success giả.
- TV1 sở hữu layouts, shared components, app.css/app.js và home/about/contact. Không ghi đè module TV khác.
- Giữ Blade + Tailwind hiện có, không thêm React/Vue/Bootstrap/dependency mới. Giữ semantic/accessibility, keyboard/focus và responsive.

[OITPIT]
Bàn giao storefront/admin/admin-guest layouts, admin login, shared components, home/about/contact, token/component contract. Cập nhật docs phase 01 và progress. Nêu rõ mỗi gap trong phần TASK đã xử lý hay còn blocker; phase chỉ hoàn tất sau khi badge/modal/API đã handoff rõ cho các TV.