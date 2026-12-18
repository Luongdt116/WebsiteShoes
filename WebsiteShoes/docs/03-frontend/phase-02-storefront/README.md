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
- Trạng thái: Chờ review (TV2 Catalog & TV3 Product Detail/Reviews đã xong UI; chờ backend nối route/data)
- Tiến độ: 90% (TV3 hoàn thành 100% UI Product Detail, Public Reviews và đã nhúng Chatbot mode `size` vào `products/show.blade.php`)
- Hoàn tất / file chính (TV3): `resources/views/products/show.blade.php`, `resources/views/products/partials/_gallery.blade.php`, `_info.blade.php`, `_size-selector.blade.php`, `_related.blade.php`, `_reviews.blade.php`, `_review-list.blade.php`, `_review-form.blade.php`, `public/css/product-detail.css`, `public/js/product-detail.js`
- Quyết định UI/data: Bám sát `ui-user-reference.zip` và chuẩn TV1 (`layouts.app`, `<x-rating-stars>`, `<x-price-box>`, `<x-product-card>`, `#sizeGuideModal` + `openSizeGuide(url)`); dùng `Route::has` fallback cho các route chưa đăng ký
- Blocker/route-data còn thiếu: Chưa có route/controller backend cho `products.show`, `categories.size-chart`, `cart.add`, `products.reviews`, `reviews.store`, `account`
- Bằng chứng đối chiếu mẫu: Đã kiểm tra preview cục bộ khung `show.blade.php` + `_gallery.blade.php` cùng header/footer TV1 và đối chiếu 100% cấu trúc partials với `ui-user-reference.zip`
- Bước tiếp theo / TV nhận handoff: Backend nối controller/route theo `ROUTE_DATA_CONTRACT.md`; cả nhóm kiểm tra tích hợp thực tế ở Phase 07 Acceptance