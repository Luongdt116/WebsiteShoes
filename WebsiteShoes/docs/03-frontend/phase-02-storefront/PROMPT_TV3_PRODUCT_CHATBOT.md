# Prompt TV3 — Chi tiết sản phẩm, reviews và Chatbot

[ROLE]
Bạn là Senior Laravel Blade Frontend Developer phụ trách product detail, size guide, review của khách và Chatbot tư vấn sản phẩm.

[CONTEXT]
Dự án Laravel 12/PHP 8.2+, MySQL qua XAMPP, Blade + Vite + Tailwind CSS v4. Nguồn yêu cầu: ý tưởng v4 và schema v3 trong D:\WORK\NAM4\1Laravel\TaiLieu. Route/data proposal ở docs/03-frontend/phase-01-setup/ROUTE_DATA_CONTRACT.md. TV1 sở hữu layout/components/tokens/JS entry; TV2 sở hữu listing; bạn sở hữu product detail, reviews partial và chatbot widget/module.

[TASK]
1. Làm trang product detail dùng chung giày/phụ kiện: gallery, SKU, giá server trả, mô tả, rating, related items, variants/size, stock theo variant và quantity control.
2. Ẩn size selector khi sản phẩm không cần size; trình bày variant mặc định theo data backend. Nút size guide chỉ có khi category có chart_key; bảng được nạp vào modal chung.
3. Hiển thị reviews approved, lọc sao, nạp thêm theo contract; review form thể hiện validation và login-required từ server. Điều kiện đã mua/đơn hoàn thành do backend xác nhận.
4. Tạo chatbot widget có mode recommend ở home/catalog (nhu cầu, chiều dài chân, khoảng giá) và mode product-size (chiều dài chân, tên sản phẩm). Hiển thị loading, lỗi bảng size, không có sản phẩm, lỗi AI và 2–3 product cards backend trả.
5. History chỉ hiển thị cho người đã đăng nhập ở recommend mode, tối đa 10 lượt; product cards lấy từ data thật/server-rendered partial.
6. Gửi TV1 hướng dẫn include widget ở các trang phù hợp và cách đăng ký JS riêng; thống nhất với TV2 link từ listing sang detail.

[CONSTRAINT]
- Không tự quy đổi size, kiểm tra kho, chọn sản phẩm bằng AI, tính giá hoặc xác nhận review eligibility. Backend là nguồn sự thật.
- Không dùng innerHTML với nội dung AI; text qua Blade escaping/textContent, links cùng origin do backend cấp. Không lấy giá/ảnh do AI tạo.
- Không lưu history cho Guest hoặc mode product-size; không dùng dữ liệu hard-code như thật.
- Chỉ sửa resources/views/products/show và partials review/size riêng, resources/views/chatbot/**, JS/CSS module riêng. Không sửa shared layout, app.css/app.js, routes, backend, migrations, .env.
- Dùng route đã xác nhận; route/response thiếu ghi contract. Không success giả.
- Không dùng SPA/framework mới, đổi dependencies hoặc chạy migrate:fresh.
- Giữ responsive, keyboard/focus, labels, alt và empty/loading/error states.

[OUTPUT]
Bàn giao product detail, gallery/size/review partials, chatbot widget và module riêng; request/response route/data contract; hướng dẫn TV1 nhúng widget; blockers backend và cập nhật progress.
