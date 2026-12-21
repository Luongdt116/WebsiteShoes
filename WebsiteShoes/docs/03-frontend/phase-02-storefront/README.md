# Frontend phase 02 — Storefront

## Mục tiêu
Danh sách giày và phụ kiện, bộ lọc/tìm kiếm, chi tiết sản phẩm, size chart và review công khai.

## Phân công
- TV1 sở hữu layout, home/about/contact và components chung.
- TV2 sở hữu listing giày/phụ kiện, query filters, pagination và empty states.
- TV3 sở hữu product detail, gallery, variant/size, review UI và chatbot widget. TV3 phối hợp TV1 để nhúng widget; không sửa listing của TV2.

## Hợp đồng
Dùng route/data proposal trong phase-01-setup/ROUTE_DATA_CONTRACT.md. Server trả dữ liệu/filter/pagination; Blade chỉ render. Không hard-code giá, stock, review hoặc chính sách.

## Snapshot bàn giao phase
- Trạng thái: Đang làm
- Tiến độ: 30%
- Hoàn tất / file chính: Product detail/gallery/info/related tại `resources/views/products/show.blade.php`, `products/partials/_{gallery,info,related,reviews,review-list,review-form}.blade.php`; public size guide content tại `resources/views/size-charts/partials/_guide.blade.php`; detail/cart/size chart contract trong `ROUTE_DATA_CONTRACT.md`
- Quyết định UI/data: Detail dùng `layouts.app`, `.small-container/.row/.col-2`, `x-price-box`, `x-rating-stars`, `x-product-card`; gallery dùng JS riêng chỉ đổi ảnh. Variant availability, stock, price và cart eligibility là data server. Size guide dùng shared `openSizeGuide(url)`/`sizeGuideModal`. Review public có summary/filter/approved list/pagination và eligibility-aware form. Chatbot widget tích hợp recommend ở home/catalog và size mode ở detail, nhưng API/backend chưa có.
- Blocker/route-data còn thiếu: `routes/web.php` chưa đăng ký `products.show`, `cart.add`, `categories.size-chart`, `reviews.store`; backend cần cung cấp approved-only review data theo contract. TV1 xác nhận modal helper loading/error và keyboard; TV2 xác nhận link listing-detail/catalog route names.
- Bằng chứng đối chiếu mẫu: Đối chiếu `products/show.blade.php`, `_gallery`, `_info`, `_size-selector`, `_related`, `_reviews`, `_review-list`, `_review-form` trong `ui-user-reference.zip`; bảng public render theo các cột/giá trị chart được khai báo ở admin size chart contract, còn modal dùng shared `sizeGuideModal` và `openSizeGuide(url)` của TV1.
- Bước tiếp theo / TV nhận handoff: Backend đăng ký endpoint JSON `{html}` theo contract và cấp data group/rows; TV1 xác nhận helper, focus/keyboard và xử lý lỗi; tiếp tục acceptance sau khi có routes/backend.
