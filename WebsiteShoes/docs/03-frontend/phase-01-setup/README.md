# Frontend phase 01 — Setup và giao diện dùng chung

## Mục tiêu
Chốt layout storefront/admin/admin-guest, design tokens, header/footer, component dùng chung, form states, điểm nạp script và route handoff cho TV2–TV5.

## File bàn giao
- **Layouts & Partials:** `resources/views/layouts/{app,admin,admin-guest}.blade.php`, `resources/views/partials/{_header,_footer,_flash-messages,_size-guide-modal}.blade.php`.
- **Shared Components:** `resources/views/components/{product-card,price-box,rating-stars,badge,modal,pagination}.blade.php`.
- **Pages:** `resources/views/home/index.blade.php`, `resources/views/home/partials/{_banner,_featured-categories}.blade.php`, `resources/views/pages/{about,contact}.blade.php`.
- **Assets:** `resources/css/app.css`, `resources/js/app.js`, bộ ảnh nền tảng tại `public/images/`.
- **Docs:** `docs/03-frontend/component-guide.md`, `docs/03-frontend/phase-01-setup/ROUTE_DATA_CONTRACT.md`, `docs/03-frontend/progress-frontend.md`.

## Phụ trách
TV1 sở hữu layout, tokens, component, entry point và điều phối tích hợp. Các TV2–TV5 nạp CSS/JS riêng qua `@push('styles')` / `@push('scripts')`.

## Snapshot bàn giao phase
- **Trạng thái:** Hoàn tất bàn giao FE nền tảng (chờ backend khớp route & data)
- **Tiến độ:** 90% (chờ xử lý các gap UI/contract được liệt kê bên dưới và chốt route/data với backend).
- **Hoàn tất / file chính:** Đã hoàn thiện toàn bộ layouts (`app`, `admin`, `admin-guest`), partials, 6 shared components, trang `home`/`about`/`contact`, `app.css`/`app.js` theo Vite + Tailwind v4 và `component-guide.md`.
- **Quyết định UI/data:** Dùng `Be Vietnam Pro`, màu chủ đạo `#ff523b`, fallback an toàn qua `Route::has(...) ? route(...) : url(...)` để không lỗi khi backend chưa khai báo route. Đặt sẵn `@includeIf('chatbot.partials._widget')` ở trang chủ cho TV3.
- **Blocker/route-data còn thiếu:** Chờ backend đăng ký các route trong `ROUTE_DATA_CONTRACT.md` và truyền `$bestSellerProducts`, `$newestProducts`, `$featuredCategories`, `$cartCount` cho trang chủ/header.
- **Bằng chứng đối chiếu mẫu:** Đã đồng bộ từ giao diện Hucestore hoàn chỉnh (header, hero banner, danh mục, thẻ sản phẩm, trang giới thiệu/liên hệ, khung admin).
- **Bước tiếp theo / TV nhận handoff:** TV2 nhận handoff `layouts.app` + `<x-product-card>` + `<x-pagination>` cho Phase 02; TV3 nhận điểm chờ `@includeIf` cho Chatbot; TV4 & TV5 nhận `layouts.app`, `layouts.admin`, `layouts.admin-guest`.
## UI tham chiếu
- User/Customer: docs/03-frontend/phase-01-setup/ui-user-reference.zip.
- Admin: docs/03-frontend/phase-01-setup/ui-admin-reference.zip.
## Gap sau rà soát UI User/Admin
1. Admin login view đã được bổ sung tại `resources/views/admin/auth/login.blade.php`, dùng `layouts.admin-guest`; POST chỉ bật khi backend đăng ký `admin.login.store`.
2. x-badge tạo class ui-badge nhưng Admin layout chỉ định nghĩa .badge và class trạng thái.
3. x-modal storefront dùng modal-content/close-modal/closeModal; Admin layout dùng .mc/.x/openM/closeM.
4. Contact form đang giả lập success bằng JS, chưa POST route/CSRF; cần route thật hoặc ghi blocker.
5. Icon menu mobile cần keyboard/focus support mà không đổi hình thức.
6. Hero image1.png khoảng 2.6 MB; tối ưu tải nhưng giữ nguyên asset/crop/ngoại hình.

## Cập nhật TV2 — Catalog
- **Đối chiếu mẫu tham khảo (`ui-user-reference.zip`):** Đã đối chiếu `resources/views/products/index.blade.php`, `resources/views/products/partials/_filter-shoes.blade.php` và `resources/views/accessories/index.blade.php`; giữ bố cục/nhịp lưới theo mẫu, không thêm search box hay section ngoài phạm vi.
- **Chức năng đã dựng:** Listing giày và phụ kiện dùng `layouts.app`, `x-product-card` và phân trang giữ query; hỗ trợ trạng thái rỗng, lỗi validation/backend và reset filter. Danh sách render từ response server, không cần trạng thái loading phía client.
- **Ghi chú:** Chưa tự sửa route registry và chưa hard-code dữ liệu sản phẩm/giá/tồn kho/rating/category.
