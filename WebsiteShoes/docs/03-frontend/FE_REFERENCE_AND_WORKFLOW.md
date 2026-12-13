# Chuẩn giao diện, hiệu năng và bàn giao phase FE

## Nguồn chuẩn và thứ tự ưu tiên
1. Giao diện dùng chung lấy từ phần TV1 đã bàn giao trong dự án: component-guide.md, resources/views/layouts, partials, components, home/about/contact, resources/css/app.css và resources/js/app.js. Đây là chuẩn bắt buộc cho các TV còn lại.
2. Màn hình User/Customer tham khảo tại docs/03-frontend/phase-01-setup/ui-user-reference.zip; màn hình Admin tại docs/03-frontend/phase-01-setup/ui-admin-reference.zip. Dùng ZIP tương ứng để đối chiếu cấu trúc, hành vi, field, trạng thái và asset từng module; không bê nguyên layout/theme riêng nếu khác TV1.

## Design contract của TV1
- Font chung Be Vietnam Pro; brand #ff523b; brand-dark #563434; body #555; heading #333.
- Storefront dùng .container (1300px), .small-container (1080px), .row/.row-2/.col-2/.col-3/.col-4, .title và .btn. Header cố định, active underline, sáu mục menu (Trang chủ, Sản phẩm, Phụ kiện, Giới thiệu, Liên hệ, Tài khoản), cart badge và nút menu mobile. Header không có ô tìm kiếm.
- Footer theo mẫu bốn cột: tải ứng dụng, logo/sứ mệnh, liên kết hữu ích, mạng xã hội và copyright.
- Home giữ đúng thứ tự: hero, danh mục nổi bật, sản phẩm bán chạy, sản phẩm mới; có điểm nhúng chatbot. Không tự thêm khối offer/testimonial/brand/benefits nếu mẫu TV1 không có.
- Admin dùng layouts.admin: sidebar tối rộng 230px, topbar trắng, nền #f5f6fa, content padding, card trắng, stats/grid2, bảng có header brand-color, nút bo tròn và responsive sidebar tại breakpoint 800px. Admin cũng dùng Be Vietnam Pro của TV1, dù ZIP Admin gốc có thể dùng font khác.
- Admin guest dùng layouts.admin-guest: form đăng nhập căn giữa trên nền gradient trắng/hồng.
- Storefront nạp CSS/JS chung qua Vite; module riêng dùng @push('styles') và @push('scripts'). Admin layout có style và helper riêng trong layout; dùng đúng class/helper đang có hoặc báo TV1 để thống nhất, không tự sửa layout chung.

## Component contract cần dùng
Product card: x-product-card; giá: x-price-box; sao: x-rating-stars; phân trang: x-pagination. Storefront modal bảng size là partial toàn cục sizeGuideModal, mở qua openSizeGuide(url). Admin helper hiện có openM, closeM, toast, money. Không giả định x-badge/x-modal hoạt động trong Admin cho tới khi TV1 đồng bộ style/API; xem component-guide.md và các gap được ghi ở README phase 01.

## Quy tắc triển khai
- Giữ nguyên vị trí, thứ tự, tỷ lệ, màu, font, khoảng cách, crop ảnh, breakpoint, nhãn và trạng thái theo TV1. Chỉ chuyển binding sang Blade/data/route thật.
- Không thêm ô tìm kiếm lên header, không tự đổi theme/font, không thêm section hoặc hành động ngoài reference.
- Tối ưu tải nhưng giữ hình ảnh hiển thị: giữ asset/crop, khai báo kích thước ảnh, lazy-load dưới màn đầu, ưu tiên tải ảnh hero LCP, không lazy-load ảnh đầu trang; không thêm dependency hoặc request ngoài cần thiết.
- Nếu UI ref và layout TV1 xung đột, TV1 thắng về shell, font, màu, spacing, component và behavior dùng chung; giữ cấu trúc đặc thù của trang theo đúng ZIP User/Admin.

## Quy trình phase gọn ngữ cảnh
Khi bắt đầu/làm tiếp, đọc prompt thành viên, guide này, README phase liên quan, progress-frontend.md, component-guide.md và contract cần dùng. Chỉ mở màn hình tương ứng trong ZIP. Khi đóng phase, cập nhật README phase và progress-frontend.md: trạng thái/%, file bàn giao, quyết định UI/data, blocker, bằng chứng đối chiếu, bước tiếp theo và TV nhận handoff. Lần chạy sau dùng snapshot đó, không đọc lại lịch sử chat hay các phase không liên quan.