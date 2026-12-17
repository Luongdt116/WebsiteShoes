# Tiến độ Frontend — WebsiteShoes

Cập nhật sau mỗi buổi làm hoặc lần bàn giao. Điền tên/ngày khi nhóm phân công; không tự đặt deadline.

## Tiến độ 5 thành viên
| TV | Phạm vi sở hữu | Prompt | Người nhận | Nhánh/PR | Trạng thái | Tiến độ | Hoàn thành/blocker |
|---|---|---|---|---|---|---:|---|
| TV1 | Shared layouts/components, tokens, home/about/contact, integration | phase-01-setup | TV1 | — | Chờ review | 90% | Còn các gap UI/contract được liệt kê trong README Phase 01; chờ backend đăng ký route/data |
| TV2 | Catalog listing giày/phụ kiện và filters | phase-02-storefront | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | Nhận handoff `layouts.app`, `<x-product-card>`, `<x-pagination>` từ TV1 |
| TV3 | Product detail, size chart, public reviews, chatbot | phase-02/06 | Như Kiên | Nhu_Kien | Đang làm | 55% | Hoàn thành toàn bộ Phase 02 (`show`, `_gallery`, `_info`, `_size-selector`, `_related`, `_reviews`, `_review-list`, `_review-form`, `product-detail.css/js`); tiếp tục Phase 06 Chatbot; chờ backend đăng ký route/data |
| TV4 | Customer account/cart/checkout/orders; Admin orders/reviews | phase-03/04 | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | Nhận handoff `layouts.app`, `layouts.admin`, `layouts.admin-guest`, `<x-badge>`, `<x-modal>` |
| TV5 | Admin dashboard/catalog/inventory/size charts/users | phase-05-admin | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | Nhận handoff `layouts.admin`, helper JS `openM/closeM/toast/money` và `<x-badge>` |

Trạng thái: Chưa bắt đầu, Đang làm, Chờ review, Bị chặn, Hoàn tất.

## Trạng thái theo phase
| Phase | TV phụ trách | Trạng thái | Tiến độ | Handoff/blocker |
|---|---|---|---:|---|
| 01 Setup | TV1 | Chờ review | 90% | Còn gap UI/contract ở README Phase 01; chờ backend đăng ký route/data |
| 02 Storefront | TV2, TV3 | Chờ review | 85% | TV2 (Catalog) và TV3 (Product detail + Reviews) đã hoàn thành UI theo mẫu; còn chờ backend đăng ký route/data và TV3 nhúng chatbot mode size ở Phase 06 |
| 03 Cart/Checkout/Account | TV4 | Chưa bắt đầu | 0% | Sẵn sàng nhận handoff nền tảng từ Phase 01 |
| 04 Orders/Reviews | TV4 | Chưa bắt đầu | 0% | Sẵn sàng nhận handoff nền tảng từ Phase 01 |
| 05 Admin | TV5 | Chưa bắt đầu | 0% | Sẵn sàng nhận handoff `layouts.admin` từ Phase 01 |
| 06 Chatbot | TV3 | Chưa bắt đầu | 0% | Đã đặt sẵn `@includeIf` ở trang chủ |
| 07 Acceptance | Cả nhóm | Chưa bắt đầu | 0% | Chưa có |

Đóng phase: cập nhật bảng này, nhật ký bên dưới và mục “Snapshot bàn giao phase” trong README tương ứng. Dùng snapshot để tiếp tục lần sau, không tóm lược lại lịch sử chat.

## Mốc tích hợp
| Mốc | Điều kiện hoàn thành | Trạng thái |
|---|---|---|
| FE-0 Nền tảng | TV1 chốt layout, tokens, components và quy ước file | Chờ review |
| FE-1 Storefront | TV2 hoàn tất listings/filters; TV3 hoàn tất detail/size/reviews | Chưa bắt đầu |
| FE-2 Khách hàng | TV4 hoàn tất auth/cart/checkout/account/customer orders | Chưa bắt đầu |
| FE-3 Admin | TV4 order/review operations và TV5 dashboard/catalog/users dùng chung shell | Chưa bắt đầu |
| FE-4 Chatbot | TV3 widget có hai mode/history, tích hợp cùng TV1 | Chưa bắt đầu |
| FE-5 Acceptance | Các TV bàn giao route/data, states và evidence sau khi backend tích hợp | Chưa bắt đầu |

## Tiêu chí hoàn tất
- File nằm trong phạm vi sở hữu; shared layout/assets qua TV1.
- Dùng route/data đã xác nhận; thiếu backend contract thì ghi blocker, không success giả.
- Có responsive, accessibility, empty/loading/error/success phù hợp.
- Bàn giao file, route/method/middleware, request/response/data contract và blocker.
- Chỉ đánh dấu acceptance hoàn tất khi có kết quả kiểm tra thực tế.

## Nhật ký
| Ngày | TV | Cập nhật | Quyết định/blocker |
|---|---|---|---|
| — | — | Cân lại 5 prompt thành các phạm vi UI độc lập; mọi phase đang ở 0% | Chưa phân công người |
| 11/12/2026 | TV1 | Hoàn thiện Phase 01 (90%): bàn giao layouts (`app`, `admin`, `admin-guest`), partials, 6 shared components, trang `home`/`about`/`contact`, tokens `app.css`/`app.js` và `component-guide.md` | Dùng `Route::has` fallback URL theo `ROUTE_DATA_CONTRACT.md`; chờ backend cấp route/data thật; UI User/Admin tham chiếu đã có trong hai ZIP Phase 01 |
| 13/12/2026 | Review FE | Đối chiếu UI User/Admin mới và chuẩn hóa đường dẫn tham chiếu trong prompt/README | User: docs/03-frontend/phase-01-setup/ui-user-reference.zip; Admin: docs/03-frontend/phase-01-setup/ui-admin-reference.zip |
| 17/12/2026 | TV3 | Hoàn thành Nhóm 1 — Product Detail (35%): `products/show.blade.php`, `_gallery`, `_info`, `_size-selector`, `_related`, `public/css/product-detail.css`, `public/js/product-detail.js` | Dùng `Route::has` fallback cho `categories.size-chart`, `cart.add`, `products.index`, `accessories.index`; chờ backend đăng ký route/controller |
| 17/12/2026 | TV3 | Hoàn thành Nhóm 2 — Reviews công khai (55%, xong phần Phase 02 của TV3): `_reviews`, `_review-list`, `_review-form` và logic lọc/tải thêm/gửi review trong `product-detail.js` | Dùng `Route::has` fallback cho `products.reviews`, `reviews.store`, `account`; chờ backend đăng ký route/controller và trả JSON contract |

### TV2 — Catalog (Phase 02)
- **Trạng thái:** Đang hoàn thiện / chờ nối dữ liệu thật từ Controller & xác nhận route.
- **File bàn giao:**
  - `resources/views/products/index.blade.php`
  - `resources/views/products/partials/_filter-shoes.blade.php`
  - `resources/views/accessories/partials/_filter-accessories.blade.php` (nếu dùng partial riêng cho phụ kiện)
  - Cập nhật `ROUTE_DATA_CONTRACT.md`, `README` phase 02, `progress-frontend.md`
- **Blocker:**
  - Chưa có route `products.index` / `accessories.index` và Controller truyền `$products`, `$filters`, `$sizes`, `$categories` trong dự án đích ở giai đoạn FE song song.
- **Handoff cho TV1 & TV3:**
  - **TV1:** Xác nhận tên prop/variant của `x-product-card` và `x-pagination` theo `component-guide.md`, báo nếu cần bổ sung prop/class nào cho listing.
  - **TV3:** Đã giữ điểm nhúng widget/script chatbot ở trang giày như mẫu; cần phối hợp kiểm tra vị trí hiển thị của widget trên desktop/mobile để không che filter hoặc card sản phẩm.