# Hợp đồng route, dữ liệu và ownership FE

## Trạng thái
Các route lấy từ ý tưởng v4 và ZIP tham khảo; chưa có trong dự án WebsiteShoes đích. TV1 cập nhật hợp đồng sau khi backend xác nhận. Không sửa route registry trong giai đoạn FE song song.

## Ownership
- TV1: shared layouts/components/assets, home/about/contact.
- TV2: product/accessory listing, query filters, pagination.
- TV3: product detail, public reviews/size chart, chatbot.
- TV4: customer auth/cart/checkout/account/orders; admin orders/review moderation.
- TV5: admin dashboard/catalog/categories/stock/size charts/users.

## Storefront proposal
| Trang | Route dự kiến | Data cần |
|---|---|---|
| Home/about/contact | GET /, /about, /contact | nội dung nhóm duyệt; best sellers/new products/categories |
| Giày/phụ kiện | GET /products products.index; GET /accessories accessories.index | danh sách phân trang, query filters, options đã chọn |
| Chi tiết | GET /products/{id} products.show | product, images, variants/stock, related, reviews summary |
| Reviews | GET /products/{id}/reviews products.reviews; POST /reviews reviews.store | approved list, filter/pagination; server errors/eligibility |
| Bảng size | GET /categories/{key}/size-chart categories.size-chart | HTML bảng size cho modal |
| Chatbot | POST /chatbot/recommend chatbot.recommend; GET /chatbot/history chatbot.history | mode, request fields và response JSON có message/products thật; history JSON tối đa 10 lượt chỉ user đăng nhập ở recommend mode |

Giày lọc giá/discount/gender/size; phụ kiện lọc giá/discount/category. Mặc định ưu tiên sold_count. Query parameter và AJAX response shape cần backend xác nhận.

## Customer proposal
Account GET /account; auth POST /register,/login,/logout; profile PUT /account,/account/password. Cart GET /cart, POST /cart/add, PATCH /cart/items/{id}, DELETE /cart/items/{id}. Checkout GET/POST /checkout. Cancel POST /orders/{id}/cancel. Guest cart nhận token cookie; backend merge. COD quay về account; chuyển khoản hiện VietQR demo ở checkout. Server trả giá/tổng/stock/payment/order state.

## Admin proposal
Prefix /admin: dashboard; products list/create/store/edit/update/stock; categories list/create/store/edit/update/destroy; size-charts list/create/store/edit/update/destroy; orders list/show/status/cancel/payment; reviews list/status; users list/lock/unlock. Admin requires auth/not.locked/role:admin per design proposal. Admin create/edit forms are separate pages.

| Trang/form | Method + route name / URI dự kiến | Middleware | Input | Output / validation cần xác nhận |
|---|---|---|---|---|
| Admin login | GET `admin.login` `/admin/login`; POST `admin.login.store` `/admin/login` | `guest` cho GET/POST; sau xác thực chỉ chấp nhận user có role admin; policy user bị khóa do backend xác nhận | `email`, `password`; CSRF | POST redirect tới admin dashboard hoặc trả session validation errors. Backend xác nhận email format, credentials, throttle, locked/non-admin feedback và redirect policy. UI không giữ lại password; nút submit bị khóa khi POST route chưa đăng ký. |

## Core display fields
Product id/category/sku/name/description/gender/base_price/sale_price/sold_count/rating_avg/review_count/images/variants. Variant id/size/variant_sku/stock_quantity. Cart/order totals server-computed. Order items use name/size/price snapshots. Review status pending/approved/rejected; only approved public. User schema proposal full_name/email/phone/default_address/role/is_locked, while Laravel skeleton currently has name/email/password; backend must confirm mapping.

## Out of scope until requirements change
Returns/refunds are not present in the WebsiteShoes schema/idea. Do not create those views or route names. Contact POST and exact filter/JSON keys also need backend confirmation.

## TV2 — Catalog (Giày & Phụ kiện)

### Routes dự kiến (chờ backend xác nhận/đăng ký)
- Giày: `GET /products` (`products.index`)
- Phụ kiện: `GET /accessories` (`accessories.index`)

Hai route là trang storefront công khai, trả HTML Blade qua `layouts.app`; không cần auth. Nếu route name chưa đăng ký, form GET giữ URL hiện tại cho tới khi backend xác nhận route. Không có request AJAX từ catalog.

### Query keys (GET)
- Dùng chung: `sort` (`default` | `price_asc` | `price_desc` | `sale`), `sale_only` (`1`), `page`
- Riêng trang giày: `gender` (`male` | `female` | `unisex`), `size`
- Riêng trang phụ kiện: `category`
- Backend xác nhận validation: `sort` thuộc enum trên; `sale_only` chỉ nhận `1`; `page` là số nguyên từ 1; `gender` thuộc enum trên; `size` thuộc danh sách size hợp lệ/còn hàng do backend xác định; `category` phải là danh mục `accessory` tồn tại. Query sai được trả về cùng view qua `$validationErrors` hoặc theo quy tắc backend đã chốt.

### Options & dữ liệu cần từ Controller
- `$products`: `LengthAwarePaginator` (hoặc collection khi preview) chứa item tương thích `<x-product-card :product="$product" variant="default" />`
- `$filters`: mảng giá trị filter hiện tại (`sort`, `gender`, `size`, `category`, `sale_only`)
- `$sizes`: danh sách size còn hàng cho trang giày
- `$categories`: danh sách loại phụ kiện cho trang phụ kiện
- Tùy chọn thông báo/lỗi từ server: `$validationErrors`, `$backendError`
- Product card cần sản phẩm có `id`, `name`, `base_price`, `sale_price`, `rating_avg`, và ảnh đầu theo `images[*].image_url` đã sắp xếp theo `sort_order`; pagination giữ query string hiện tại.

Reference: UI User ZIP, `products/index.blade.php`, `products/partials/_filter-shoes.blade.php`, `accessories/index.blade.php`, `accessories/partials/_filter-accessories.blade.php`; dùng `.filter-bar`, `.row`, `.col-4` và shared product/pagination components theo TV1. Giá, rating, ảnh, options, filter state, kết quả và empty/error states đều đến từ server.

## TV5 — Products và tồn kho (giao diện đề xuất, backend chưa xác nhận)

Các route dưới đây chỉ là contract cần backend đăng ký/xác nhận. Middleware dự kiến theo admin proposal: `auth`, `not.locked`, `role:admin`; chưa có trong `routes/web.php`.

| Form/trang | Method + route name / URI dự kiến | Input | Output / validation cần xác nhận |
|---|---|---|---|
| Danh sách + lọc | GET `admin.products.index` `/admin/products` | `q`, `category_id`, `status`, `page` | `$products` paginator (id, sku, name, category.name, thumbnail_url, base_price, sale_price, stock_quantity, status_label, status_class), `$categories`, `$statuses`; query validation và lỗi tải list |
| Tạo sản phẩm | GET `admin.products.create`; POST `admin.products.store` | `name`, `sku`, `category_id`, `gender`, `base_price`, `sale_price`, `description`, `images[]`, `variants[*][size|sku|stock_quantity]`, `is_active` | POST trả redirect + flash/errors; xác nhận required, unique SKU, category, gender enum, giá/sale, loại/kích thước/số lượng ảnh, variants, status |
| Sửa sản phẩm | GET `admin.products.edit` `/admin/products/{product}/edit`; PUT `admin.products.update` `/admin/products/{product}` | cùng create, `images[]` thêm ảnh; quy tắc xóa/giữ ảnh hiện tại cần xác nhận | Product + categories/options; redirect + flash/errors; xác nhận giữ ảnh, replace/append và validation |
| Tồn kho | GET `admin.products.stock` `/admin/products/{product}/stock`; PATCH route update chưa có tên thống nhất | `stocks[{variant_id}]` số nguyên không âm | Product kèm variants (size, variant_sku, stock_quantity); redirect + flash/errors; backend xác nhận route name PATCH, quyền, giới hạn và validation. View không tự tính tổng hay nhãn tồn |

Reference: `ui-admin-reference.zip`, các file `resources/views/admin/products/{index,create,edit,stock}.blade.php`, `products/partials/_form.blade.php`, `_image-uploader.blade.php`, `_variant-row.blade.php`. TV5 áp dụng cấu trúc trường và bố cục; shell/font/tokens lấy từ TV1.


## TV5 — Categories (giao diện đề xuất, backend chưa xác nhận)

Các thao tác admin dự kiến dùng middleware `auth`, `not.locked`, `role:admin`; cần backend xác nhận. Routes chưa có trong `routes/web.php`.

| Trang/form | Method + route dự kiến | Input | Output / validation cần xác nhận |
|---|---|---|---|
| Danh sách | GET `admin.categories.index` `/admin/categories` | `page` (nếu phân trang) | `$categories` paginator/collection: `id`, `name`, `group_type`, `slug`, `size_chart_key`; `$backendError` hoặc lỗi server. Empty state khi danh sách rỗng |
| Tạo | GET `admin.categories.create`; POST `admin.categories.store` | `name`, `group_type` (`shoe`/`accessory` theo UI ref), `slug`, `size_chart_key`, `description`, `is_active` | POST redirect + flash/errors; xác nhận required/name uniqueness, group enum, slug rule/unique (view không tự tạo), size chart key tồn tại hoặc nullable, mô tả và active validation |
| Sửa | GET `admin.categories.edit` `/admin/categories/{category}/edit`; PUT `admin.categories.update` `/admin/categories/{category}` | Cùng fields create | Category + `$sizeChartGroups`; redirect + flash/errors; cùng quy tắc validation và xử lý liên kết size chart |
| Xóa | DELETE `admin.categories.destroy` `/admin/categories/{category}` | Không có form fields; CSRF + method spoofing | Redirect + flash/errors; backend xác nhận quy tắc khi category còn sản phẩm/liên kết size chart và soft/hard delete |

Reference đối chiếu: `ui-admin-reference.zip`, `resources/views/admin/categories/index.blade.php` và trang `categories/edit.blade.php` (field/modal pattern). Category list/form giữ class Admin TV1; size chart editor thuộc chức năng kế tiếp.


## TV5 — Size charts (giao diện đề xuất, backend chưa xác nhận)

Middleware dự kiến: `auth`, `not.locked`, `role:admin`. Tên route theo proposal `/admin/size-charts`; chưa đăng ký trong `routes/web.php`. Chart key hiện có không được chỉnh sửa trên form update để bảo toàn category references.

| Trang/form | Method + route dự kiến | Input | Output / validation cần xác nhận |
|---|---|---|---|
| Danh sách/chọn nhóm | GET `admin.size-charts.index` `/admin/size-charts` | `chart_key` (filter chọn nhóm), `page` nếu phân trang | `$groups`: collection `{chart_key, chart_name, size_column_label, reference_column_label, rows[]}`; mỗi row có `size_label`, `reference_value`, `min_value`, `max_value`, `sort_order`; `$selectedGroup`, `$backendError` |
| Tạo nhóm | GET `admin.size-charts.create`; POST `admin.size-charts.store` | `chart_key`, `chart_name`, `size_column_label`, `reference_column_label`, `rows[*][size_label|reference_value|min_value|max_value|sort_order]` | Redirect + flash/errors; backend xác nhận chart key format/unique, tên, rows required/unique, numeric min/max và quan hệ min ≤ max, sort order |
| Sửa nhóm | GET `admin.size-charts.edit` `/admin/size-charts/{key}/edit`; PUT `admin.size-charts.update` `/admin/size-charts/{key}` | `chart_name`, labels và rows; chart key định danh route, không gửi đổi | Redirect + flash/errors; xác nhận quy tắc khi group đang được categories tham chiếu, cách lưu/thay rows và validation như create |
| Xóa nhóm | DELETE `admin.size-charts.destroy` `/admin/size-charts/{key}` | CSRF + method spoofing | Redirect + flash/errors; backend xác nhận chặn xóa khi còn danh mục tham chiếu hay quy tắc khác |

Reference: `ui-admin-reference.zip`, `admin/size-charts/{index,create,edit}` và `partials/_form.blade.php`, `_chart-row.blade.php`; dùng bố cục cấu trúc mẫu với tokens/classes TV1. Preview phản ánh giá trị đang nhập, không tính hay sửa dữ liệu server.


## TV5 — Users (giao diện đề xuất, backend chưa xác nhận)

Middleware admin dự kiến `auth`, `not.locked`, `role:admin`. `routes/web.php` hiện chưa đăng ký route users. Không hiển thị thao tác khóa/mở khóa nếu thiếu route tương ứng.

| Trang/hoạt động | Method + route dự kiến | Input | Output / validation cần xác nhận |
|---|---|---|---|
| Danh sách/tìm kiếm | GET `admin.users.index` `/admin/users` | `q`, `status`, `page` | `$users` paginator (id, name/full_name, email, role, is_locked, created_at), `$statusOptions`, `$backendError`; xác nhận search fields, role labels, status enum, per-page và lỗi list |
| Khóa tài khoản | PATCH `admin.users.lock` `/admin/users/{user}/lock` | Không có field; id route | Redirect + flash success/error; backend xác nhận không thể tự khóa admin hiện tại/role nào, account state transition, authorization, validation và audit |
| Mở khóa tài khoản | PATCH `admin.users.unlock` `/admin/users/{user}/unlock` | Không có field; id route | Redirect + flash success/error; xác nhận quyền, điều kiện mở khóa, state transition và audit |

Reference: `ui-admin-reference.zip`, `resources/views/admin/users/index.blade.php`; dùng `.badge`/class Admin của shell TV1. Flash feedback dùng session do server trả về qua `layouts.admin`; không tạo success giả bằng JS.


## TV4 — Admin Orders (UI bàn giao theo yêu cầu tiếp tục chức năng)

Các route hiện chưa được đăng ký trong `routes/web.php`. Middleware dự kiến theo admin proposal: `auth`, `not.locked`, `role:admin`. Status labels/classes, allowed transitions, quyền thao tác và tổng tiền phải do server trả; Blade không suy diễn.

| Trang/hoạt động | Method + route dự kiến | Input | Output / validation cần backend xác nhận |
|---|---|---|---|
| Danh sách | GET `admin.orders.index` `/admin/orders` | `q`, `status`, `page` | `$orders` paginator (id, order_code, customer_name, created_at, payment_method_label, total_amount, status_label, status_class), `$statusOptions`, `$backendError`; xác nhận status enum/search/page size |
| Chi tiết | GET `admin.orders.show` `/admin/orders/{order}` | id route | `$order` kèm khách, payment labels/classes, server totals, items snapshot (`product_name`, `size`, `unit_price`, `quantity`, `line_total`), `can_update_status`, `allowedStatuses`, `can_update_payment`, `paymentStatusOptions`, `can_cancel`; lỗi not found/authorization |
| Cập nhật trạng thái | PATCH `admin.orders.status` `/admin/orders/{order}/status` | `status` từ allowedStatuses server | Redirect + flash/errors; backend xác nhận enum, transition guard, role và validation |
| Hủy đơn | PATCH `admin.orders.cancel` `/admin/orders/{order}/cancel` | id route | Redirect + flash/errors; backend xác nhận điều kiện hủy và lỗi nghiệp vụ |
| Cập nhật thanh toán | PATCH `admin.orders.payment` `/admin/orders/{order}/payment` | `payment_status` từ options server | Redirect + flash/errors; backend xác nhận trạng thái hợp lệ, quyền và validation |

Reference: `ui-admin-reference.zip`, `admin/orders/{index,show}.blade.php`; giữ list/detail, status badges dùng class `.badge` của shell TV1. Các action chỉ render khi route tồn tại và backend truyền cờ cho phép.


## TV4 — Admin Reviews (UI moderation bàn giao theo yêu cầu tiếp tục chức năng)

Routes chưa được đăng ký trong `routes/web.php`. Middleware dự kiến: `auth`, `not.locked`, `role:admin`. Status labels/classes và flags hành động là data server trả, không tự suy diễn trong Blade.

| Trang/hoạt động | Method + route dự kiến | Input | Output / validation cần backend xác nhận |
|---|---|---|---|
| Danh sách/lọc | GET `admin.reviews.index` `/admin/reviews` | `q`, `status`, `rating`, `page` | `$reviews` paginator (id, product.name, user.name, rating, content, order.order_code, status_label, status_class, can_approve, can_reject), `$statusOptions`, `$ratingOptions`, `$backendError`; xác nhận filter keys và pagination |
| Duyệt | PATCH `admin.reviews.approve` `/admin/reviews/{review}/approve` | id route | Redirect + flash/errors; backend xác nhận pending-only, role/policy, duplicate action và validation |
| Từ chối | PATCH `admin.reviews.reject` `/admin/reviews/{review}/reject` | id route | Redirect + flash/errors; xác nhận status transition/soft delete, lý do có bắt buộc không, role/policy và validation |

Reference: `ui-admin-reference.zip`, `resources/views/admin/reviews/index.blade.php`; UI giữ filter/list/actions, badge dùng class Admin `.badge`; feedback lấy từ session server.


## TV4 — Account profile/password (UI bàn giao theo yêu cầu tiếp tục chức năng)

Route hiện chưa có trong `routes/web.php`. Page GET dự kiến `account` `/account`, middleware `auth`, dữ liệu `$user` từ session hiện tại. Form chỉ enabled khi route tương ứng tồn tại.

| Form | Method + route dự kiến | Input | Output / validation cần xác nhận |
|---|---|---|---|
| Cập nhật hồ sơ | PUT `account.update` `/account` | `full_name`, `phone`, `default_address`; email readonly, không gửi | Redirect + session flash/errors; xác nhận tên required/length, phone format/nullable, address length; email không được cập nhật |
| Đổi mật khẩu | PUT `account.password` `/account/password` | `current_password`, `password`, `password_confirmation` | Redirect + session flash/errors; current password xác thực, password min length/complexity và confirmed; xác nhận rate limit/password policy |

Reference: `ui-user-reference.zip`, `resources/views/account/index.blade.php`, partials `_profile.blade.php` và `_password-form.blade.php`. Dùng `layouts.app`, `.small-container`, `.row`, `.col-2`, `.checkout-form`, `.form-group` từ TV1; success/errors lấy session server, không giả lập. Auth forms và order list thuộc chức năng riêng.


## TV4 — Auth forms (giao diện Account guest)

Auth routes hiện chưa có trong `routes/web.php`. Form guest dùng `POST` và CSRF; submit chỉ enabled khi named route tồn tại.

| Form | Method + route dự kiến | Input | Output / validation cần backend xác nhận |
|---|---|---|---|
| Đăng nhập | POST `login` `/login`; middleware guest | `email`, `password` | Redirect intended/account + session errors; xác nhận email format, credentials, locked-user behavior, throttle và lỗi chung |
| Đăng ký | POST `register` `/register`; middleware guest | `full_name`, `email`, `password` | Tạo account rồi redirect/login theo policy + session errors; xác nhận required/length name, email unique/format, password min/complexity, verification và lock defaults |

Reference: `ui-user-reference.zip`, `account/partials/_auth-forms.blade.php`; guest login/register switches ở client, cả hai form vẫn hiện khi JS tắt. Không thêm forgot-password/link khi chưa có route thật.


## TV4 — Customer Orders list/cancel

Order list hiển thị trong GET `account` `/account` sau auth. Route registry hiện chưa có `account` hoặc cancel. Middleware `auth`; quyền hủy, trạng thái/label, payment label và tổng tiền là data server, không tự tính trong view.

| Trang/hoạt động | Method + route dự kiến | Input | Output / validation cần backend xác nhận |
|---|---|---|---|
| Danh sách trong Account | GET `account` `/account` | `page` nếu danh sách phân trang | `$orders` paginator: id, order_code, created_at, items snapshot (`product_name_snapshot`, `size_snapshot`, `quantity`), payment_method_label, status_label, status_class, total_amount, can_cancel; user-scoped query, empty/error state |
| Hủy đơn | POST `orders.cancel` `/orders/{order}/cancel` | id route, không field | Redirect account + session success/errors; backend xác nhận điều kiện hủy, ownership, transition, locking/transaction và validation. Button chỉ render khi can_cancel và route tồn tại |


## TV4 — Cart guest/customer UI

Cart routes chưa đăng ký trong `routes/web.php`. Guest identity/cookie token và merge khi login do backend quản lý; không có JS tự tính giá/tồn/tổng.

| Trang/hoạt động | Method + route dự kiến | Input | Output / validation cần backend xác nhận |
|---|---|---|---|
| Giỏ hàng | GET `cart.index` `/cart` | guest token từ cookie hoặc authenticated user | `$cart.items` list (`id`, `product_id`, `product_name`, `image_url`, `variant_label`, `unit_price`, `stock_quantity`, `quantity`, `subtotal`), `$cart.total_amount`; xác nhận unavailable product/variant presentation và validation/error behavior |
| Cập nhật số lượng | PATCH `cart.update` `/cart/items/{item}` | `quantity` integer >= 1 | Redirect `/cart` + flash/errors; server validates available stock and returns refreshed authoritative totals/subtotal/cart count. Guest cookie preserved |
| Xóa item | DELETE `cart.remove` `/cart/items/{item}` | id route | Redirect `/cart` + flash/errors; server revalidates ownership/cart token and returns refreshed cart |
| Tiến hành checkout | GET `checkout` `/checkout` (auth route) hoặc account login redirect for guest | no form input from cart page | Cart is revalidated by backend at checkout; server returns current price/stock |

Reference: `ui-user-reference.zip`, `cart/index.blade.php` and `cart/partials/_item-row.blade.php`; this implementation uses regular CSRF forms/full server response instead of the reference JS that derived totals client-side, preserving authoritative backend prices and stock.


## TV4 — Checkout UI

Checkout routes chưa đăng ký. Page cần auth; guest được đưa sang `account` với `redirect=checkout` khi route account tồn tại. Không tạo order-success/QR-history page.

| Trang/form | Method + route dự kiến | Input | Output / validation cần backend xác nhận |
|---|---|---|---|
| Checkout page | GET `checkout` `/checkout` | user từ session, server cart | `$user`, `$cart.items` server snapshot/name/variant/quantity/subtotal, `$cart.total_amount`, `$paymentMethods`; xác nhận empty cart và unavailable item handling |
| Tạo đơn | POST `checkout.store` `/checkout` | `recipient_name`, `recipient_phone`, `shipping_address`, `note`, `payment_method` | COD: tạo order rồi redirect Account theo policy. Bank transfer: same checkout view nhận `$qrPayment` gồm order_code, amount, image_url/transfer_note từ backend; xác nhận payment method enum, address/phone/note validation, idempotency, cart ownership, price/stock revalidation, transaction và failure errors. View không tính tổng/QR/payment state |

Reference: `ui-user-reference.zip`, `checkout/index.blade.php` và partial shipping/summary/payment/VietQR. Checkout uses server POST and session feedback; QR chỉ render khi backend trả dữ liệu.


## TV3 — Product detail (UI gallery/info/related)

Routes chưa đăng ký trong `routes/web.php`. Detail UI chưa bao gồm public review/chatbot vì đây là chức năng tiếp theo riêng.

| Trang/hoạt động | Method + route dự kiến | Input | Output / validation cần backend xác nhận |
|---|---|---|---|
| Chi tiết sản phẩm | GET `products.show` `/products/{product}` | id route | `$product`: id, name, sku, description, base_price, sale_price, rating_avg, review_count, category.name/size_chart_key, images `{url,alt}`; `$variants` `{id,size_label,size,stock_quantity,stock_label,is_available,can_add_to_cart}`; `$selectedVariant`, `$canAddToCart`, `$relatedProducts`, `$backendError`; confirm not-found and archived/out-of-stock display |
| Thêm giỏ hàng | POST `cart.add` `/cart/add` | `product_id`, `variant_id`, `quantity` integer >= 1 | Redirect cart + session errors; backend checks ownership/guest cookie, variant/product availability and stock, price and subtotal. Any add confirmation must come from server flash |
| Size guide | GET `categories.size-chart` `/categories/{key}/size-chart` invoked by shared `openSizeGuide(url)` | category `size_chart_key` | JSON `{html: string}` where `html` is the server-rendered `size-charts.partials._guide` view for `$group` `{chart_key, chart_name, size_column_label, reference_column_label, rows[]}`. Each row has `size_label`, `reference_value`, `min_value`, `max_value`, `sort_order`; backend returns rows in display order. Blade escapes all text. Return a non-2xx JSON `{message}` for a missing group so the shared helper shows its error state. This is a public GET; backend confirms middleware and missing-chart response status. |

The public guide partial is `resources/views/size-charts/partials/_guide.blade.php`; it is response content only, not a route or controller. It renders the group and row values as received, and shows an empty-table state when the group has no rows.

Reference: `ui-user-reference.zip`, product `show`, `_gallery`, `_info`, `_size-selector`, `_related`. Gallery alt/URLs and variant availability/stock labels are server fields; JS only switches selected gallery image/selected option display and never calculates prices or inventory.


## TV3 — Public product reviews UI

Reviews UI gắn trong Product detail. Backend phải chỉ trả approved rows cho public list/summary; guest login status, submit eligibility và pending result do server quyết định.

| Trang/hoạt động | Method + route dự kiến | Input | Output / validation cần backend xác nhận |
|---|---|---|---|
| Lọc/danh sách review | GET `products.show` `/products/{product}?rating={1..5}` (hoặc xác nhận dùng named `products.reviews`) | product id, query `rating` | `$approvedReviews` paginator chỉ approved; `$ratingAverage`, `$reviewCount`, `$ratingCounts`, `$ratingOptions`; xác nhận query key, approved-only filtering/count semantics/page size |
| Gửi review | POST `reviews.store` `/reviews` | `product_id`, `rating` integer 1–5, `comment` | Redirect product detail + validation/errors; `$reviewFeedback` pending/success từ server; backend xác nhận login, verified purchase/eligibility, duplicate review, length/rating rules và pending moderation. `canSubmitReview` và `reviewMessage` server-provided |

Reference: `ui-user-reference.zip`, product partials `_reviews`, `_review-list`, `_review-form`. View không tự tính eligibility hoặc giả success; chỉ render list review được server xác nhận approved.
