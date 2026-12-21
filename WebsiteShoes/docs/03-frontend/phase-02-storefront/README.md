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
- Tiến độ: 55%
- Hoàn tất / file chính: Catalog giày/phụ kiện, filter GET, empty/error states và pagination tại `resources/views/{products,accessories}/index.blade.php` cùng filter partials; product detail/reviews tại `resources/views/products/`; public size guide tại `resources/views/size-charts/partials/_guide.blade.php`.
- Quyết định UI/data: Detail dùng `layouts.app`, `.small-container/.row/.col-2`, `x-price-box`, `x-rating-stars`, `x-product-card`; gallery dùng JS riêng chỉ đổi ảnh. Variant availability, stock, price và cart eligibility là data server. Size guide dùng shared `openSizeGuide(url)`/`sizeGuideModal`. Review public có summary/filter/approved list/pagination và eligibility-aware form. Chatbot widget tích hợp recommend ở home/catalog và size mode ở detail, nhưng API/backend chưa có.
- Blocker/route-data còn thiếu: Backend chưa xác nhận/đăng ký `products.index`, `accessories.index`, `products.show`, `cart.add`, `categories.size-chart`, `reviews.store`, và chưa cung cấp paginator/data shape theo contract. Backend cần trả review đã duyệt. TV1 xác nhận modal helper, focus/keyboard; TV2 xác nhận liên kết catalog/detail.
- Bằng chứng đối chiếu mẫu: Catalog đối chiếu `products/index`, filter shoes, `accessories/index` và filter accessories trong `ui-user-reference.zip`; giữ `.small-container`, `.row`, `.filter-bar`, product card/pagination TV1. Detail/reviews đối chiếu các partial tương ứng trong ZIP; size guide dùng shared `sizeGuideModal`/`openSizeGuide(url)`.
- Bước tiếp theo / TV nhận handoff: Backend đăng ký routes và xác nhận query validation/data shape cho catalog; TV1 xác nhận helper size guide; hoàn tất acceptance khi backend sẵn sàng.
