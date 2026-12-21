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
- Tiến độ: 25%
- Hoàn tất / file chính: Product detail/gallery/info/related tại `resources/views/products/show.blade.php`, `products/partials/_{gallery,info,related,reviews,review-list,review-form}.blade.php`; detail/cart/size chart contract trong `ROUTE_DATA_CONTRACT.md`
- Quyết định UI/data: Detail dùng `layouts.app`, `.small-container/.row/.col-2`, `x-price-box`, `x-rating-stars`, `x-product-card`; gallery dùng JS riêng chỉ đổi ảnh. Variant availability, stock, price và cart eligibility là data server. Size guide dùng shared `openSizeGuide(url)`/`sizeGuideModal`. Review public có summary/filter/approved list/pagination và eligibility-aware form. Chatbot widget tích hợp recommend ở home/catalog và size mode ở detail, nhưng API/backend chưa có.
- Blocker/route-data còn thiếu: `routes/web.php` chỉ có `/`; backend cần `products.show`, `cart.add`, `categories.size-chart`, `reviews.store` và approved-only review data shapes ghi trong contract. TV1 xác nhận size modal helper loading/error/API. TV2 xác nhận link listing-detail và catalog route names.
- Bằng chứng đối chiếu mẫu: Đối chiếu `products/show.blade.php`, `_gallery`, `_info`, `_size-selector`, `_related`, `_reviews`, `_review-list`, `_review-form` trong `ui-user-reference.zip`; giữ gallery/details/related layout, dùng TV1 shell/components thay CSS riêng ZIP.
- Bước tiếp theo / TV nhận handoff: TV1 chốt modal helper/keyboard; TV2 xác nhận related catalog links; TV1/TV2/backend xác nhận handoff; public size-chart endpoint và acceptance còn lại.