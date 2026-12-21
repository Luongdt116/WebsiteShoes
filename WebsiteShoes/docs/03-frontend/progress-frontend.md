# Tiến độ Frontend — WebsiteShoes

Cập nhật sau mỗi buổi làm hoặc lần bàn giao. Điền tên/ngày khi nhóm phân công; không tự đặt deadline.

## Tiến độ 5 thành viên
| TV | Phạm vi sở hữu | Prompt | Người nhận | Nhánh/PR | Trạng thái | Tiến độ | Hoàn thành/blocker |
|---|---|---|---|---|---|---:|---|
| TV1 | Shared layouts/components, tokens, home/about/contact, integration | phase-01-setup | TV1 | — | Chờ review | 90% | Còn các gap UI/contract được liệt kê trong README Phase 01; chờ backend đăng ký route/data |
| TV2 | Catalog listing giày/phụ kiện và filters | phase-02-storefront | TV2 | — | Chờ review | 100% UI | Listing/filter GET/empty-error/pagination dùng TV1 components; chờ backend routes và data integration |
| TV3 | Product detail, size chart, public reviews, chatbot | phase-02/06 | TV3 | — | Đang làm | 90% | Product detail, public review, chatbot và public size-guide partial đã có; route/backend integration và acceptance còn lại |
| TV4 | Customer account/cart/checkout/orders; Admin orders/reviews | phase-03/04 | TV4 | — | Đang làm | 65% | Account/auth/orders, Cart và Checkout UI đã có; backend routes/data integration và acceptance còn lại |
| TV5 | Admin dashboard/catalog/inventory/size charts/users | phase-05-admin | TV5 | — | Chờ review | 100% UI | Đã bàn giao login, Dashboard, Products/stock, Categories, Size charts, Users views; routes/data và TV1/TV4 contract cần chốt, xem README phase 05 và ROUTE_DATA_CONTRACT.md |

Trạng thái: Chưa bắt đầu, Đang làm, Chờ review, Bị chặn, Hoàn tất.

## Trạng thái theo phase
| Phase | TV phụ trách | Trạng thái | Tiến độ | Handoff/blocker |
|---|---|---|---:|---|
| 01 Setup | TV1 | Chờ review | 90% | Còn gap UI/contract ở README Phase 01; chờ backend đăng ký route/data |
| 02 Storefront | TV2, TV3 | Đang làm | 55% | TV2 listing/filter UI và TV3 detail/reviews/chatbot/size-guide đã có; backend routes/data integration và acceptance còn lại |
| 03 Cart/Checkout/Account | TV4 | Đang làm | 55% | Account/auth/orders, Cart và Checkout UI; backend routes/data integration và acceptance còn lại |
| 04 Orders/Reviews | TV4 | Đang làm | 25% | Admin Orders/Reviews list UI; customer account/order flows, backend routes/data còn lại |
| 05 Admin | TV4, TV5 | Chờ review | 100% UI | Dashboard/catalog/categories/stock/size charts/users và Orders/Reviews screens đã có; routes/backend integration, review và acceptance còn chờ |
| 06 Chatbot | TV3 | Chờ review | 100% UI | Recommend home/catalog và size mode detail; backend chatbot/history routes, response data, TV1/TV2 handoff và acceptance còn lại |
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

### TV5 — Users (Phase 05)
- **Trạng thái:** UI TV5 chờ review; backend route/data chưa đăng ký.
- **File bàn giao:** `resources/views/admin/users/index.blade.php`; cập nhật `ROUTE_DATA_CONTRACT.md`, README phase 05.
- **Handoff:** TV1 xác nhận `.badge`/shared form-table component; TV4 xác nhận dashboard/order status-data contract. Khóa/mở khóa chờ backend xác nhận route, middleware, method và state transition.

### TV4 — Admin Orders (UI list/detail)
- **Trạng thái:** Đang làm; backend route/data chưa đăng ký.
- **File bàn giao:** `resources/views/admin/orders/{index,show}.blade.php`; cập nhật `ROUTE_DATA_CONTRACT.md`, README phase 04/05.
- **Handoff:** Backend xác nhận middleware, status/payment transitions, validation và output fields; TV1/TV4 chốt badge và dashboard/order status contract.

### Admin Reviews (Phase 04)
- **Trạng thái:** UI list/filter/moderation chờ review; backend route chưa đăng ký.
- **File bàn giao:** `resources/views/admin/reviews/index.blade.php`; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** Backend xác nhận moderation policy, status transitions, validation và session feedback; TV1 xác nhận badge Admin.

### TV4 — Account profile/password
- **Trạng thái:** UI chờ review; backend route chưa đăng ký.
- **File bàn giao:** `resources/views/account/index.blade.php`; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** Backend xác nhận auth middleware, PUT inputs/validation và session feedback; auth forms/customer orders sẽ là chức năng riêng.

### TV4 — Auth forms
- **Trạng thái:** UI chờ review; login/register backend routes chưa đăng ký.
- **File bàn giao:** `resources/views/account/partials/_auth-forms.blade.php`, tích hợp tại `resources/views/account/index.blade.php`; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** Backend xác nhận auth middleware, input/validation, throttling và redirect/locked-account policy.

### TV4 — Customer Orders list/cancel
- **Trạng thái:** UI chờ review; account/order routes chưa đăng ký.
- **File bàn giao:** `resources/views/account/partials/_orders.blade.php`, tích hợp `account/index.blade.php`; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** Backend xác nhận user-scoped order data, cancellation eligibility/transition, route method và flash feedback.

### TV4 — Cart guest/customer
- **Trạng thái:** UI chờ review; cart routes chưa đăng ký.
- **File bàn giao:** `resources/views/cart/{index.blade.php,partials/_item-row.blade.php}`; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** Backend xác nhận guest cookie/cart merge, item field shape, stock validation, update/remove routes và authoritative response totals.

### TV4 — Checkout
- **Trạng thái:** UI chờ review; checkout routes/backend chưa đăng ký.
- **File bàn giao:** `resources/views/checkout/{index.blade.php,partials/*}`; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** Backend xác nhận address/payment validation, order create response, server totals/stock, COD redirect và VietQR data; no success/QR-history page.

### TV3 — Product detail
- **Trạng thái:** UI chờ review; detail/cart/size-guide routes chưa đăng ký.
- **File bàn giao:** `resources/views/products/show.blade.php`, `products/partials/_{gallery,info,related}.blade.php`; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** TV1 xác nhận shared size modal; TV2 chốt catalog link/routes; backend trả image, variants/stock labels, cart eligibility và related product data. Public reviews/chatbot còn riêng.

### TV3 — Public Reviews
- **Trạng thái:** UI chờ review; public list/store routes chưa đăng ký.
- **File bàn giao:** `products/partials/_{reviews,review-list,review-form}.blade.php`, nhúng trong `products/show.blade.php`; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** Backend trả approved-only reviews, counts, eligibility, login/pending feedback, pagination và validation; TV1 shared rating component.

### TV3 — Chatbot widget
- **Trạng thái:** UI chờ review; API routes chưa đăng ký.
- **File bàn giao:** `resources/views/chatbot/partials/{_widget,_form-recommend,_form-size}.blade.php`; includes trên home/catalog/detail; contract trong `ROUTE_DATA_CONTRACT.md`.
- **Handoff:** TV1 xác nhận widget placement và shared size modal; TV2 xác nhận catalog placements; backend chốt JSON/API, size/stock lookup, rate limit và 10-turn history.
