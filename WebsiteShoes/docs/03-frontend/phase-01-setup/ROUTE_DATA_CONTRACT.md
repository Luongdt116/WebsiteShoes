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
| Chatbot | POST /chatbot/recommend chatbot.recommend; GET /chatbot/history chatbot.history | mode, fields, product cards/history HTML hoặc JSON |

Giày lọc giá/discount/gender/size; phụ kiện lọc giá/discount/category. Mặc định ưu tiên sold_count. Query parameter và AJAX response shape cần backend xác nhận.

## Customer proposal
Account GET /account; auth POST /register,/login,/logout; profile PUT /account,/account/password. Cart GET /cart, POST /cart/add, PATCH /cart/items/{id}, DELETE /cart/items/{id}. Checkout GET/POST /checkout. Cancel POST /orders/{id}/cancel. Guest cart nhận token cookie; backend merge. COD quay về account; chuyển khoản hiện VietQR demo ở checkout. Server trả giá/tổng/stock/payment/order state.

## Admin proposal
Prefix /admin: dashboard; products list/create/store/edit/update/stock; categories list/create/store/edit/update/destroy; size-charts list/create/store/edit/update/destroy; orders list/show/status/cancel/payment; reviews list/status; users list/lock/unlock. Admin requires auth/not.locked/role:admin per design proposal. Admin create/edit forms are separate pages.

## Core display fields
Product id/category/sku/name/description/gender/base_price/sale_price/sold_count/rating_avg/review_count/images/variants. Variant id/size/variant_sku/stock_quantity. Cart/order totals server-computed. Order items use name/size/price snapshots. Review status pending/approved/rejected; only approved public. User schema proposal full_name/email/phone/default_address/role/is_locked, while Laravel skeleton currently has name/email/password; backend must confirm mapping.

## Out of scope until requirements change
Returns/refunds are not present in the WebsiteShoes schema/idea. Do not create those views or route names. Contact POST and exact filter/JSON keys also need backend confirmation.

## TV2 — Catalog (Giày & Phụ kiện)

### Routes dự kiến (chờ backend xác nhận/đăng ký)
- Giày: `GET /products` (`products.index`)
- Phụ kiện: `GET /accessories` (`accessories.index`)

### Query keys (GET)
- Dùng chung: `sort` (`default` | `price_asc` | `price_desc` | `sale`), `sale_only` (`1`), `page`
- Riêng trang giày: `gender` (`male` | `female` | `unisex`), `size`
- Riêng trang phụ kiện: `category`

### Options & dữ liệu cần từ Controller
- `$products`: `LengthAwarePaginator` (hoặc collection khi preview) chứa item tương thích `<x-product-card :product="$product" variant="default" />`
- `$filters`: mảng giá trị filter hiện tại (`sort`, `gender`, `size`, `category`, `sale_only`)
- `$sizes`: danh sách size còn hàng cho trang giày
- `$categories`: danh sách loại phụ kiện cho trang phụ kiện
- Tùy chọn thông báo/lỗi từ server: `$validationErrors`, `$backendError`

## TV3 — Product Detail, Size Guide, Public Reviews & Chatbot

### Routes dự kiến (chờ backend xác nhận/đăng ký)
- Chi tiết sản phẩm: `GET /products/{id}` (`products.show`)
- Bảng hướng dẫn chọn size: `GET /categories/{key}/size-chart` (`categories.size-chart`)
- Thêm vào giỏ hàng: `POST /cart/add` (`cart.add`)
- Danh sách đánh giá công khai (AJAX): `GET /products/{id}/reviews` (`products.reviews`)
- Gửi đánh giá mới (AJAX): `POST /reviews` (`reviews.store`)
- Trang tài khoản/đăng nhập (chuyển hướng khi `401` ở review): `GET /account` (`account`)
- Chatbot tư vấn / hỏi size (AJAX): `POST /chatbot/recommend` (`chatbot.recommend`)
- Lịch sử Chatbot user đăng nhập (AJAX): `GET /chatbot/history` (`chatbot.history`)

### Dữ liệu cần từ Controller (`products.show`)
- `$product`: Model Product kèm `category` (`name`, `group_type`, `size_chart_key`), `images` (`image_url`, `sort_order`), `variants` (`id`, `size`, `stock_quantity`), `relatedProducts` (collection tương thích `<x-product-card>`), `sku`, `name`, `description`, `base_price`, `sale_price`, `rating_avg`, `review_count`.
- `$initialReviews`: `Paginator` các review có `status = approved` kèm quan hệ `user` (`full_name` hoặc `name`), `rating`, `comment`, `created_at`.
- `$ratingCounts`: mảng số lượng review theo sao (`[0 => total, 5 => ..., 4 => ..., 3 => ..., 2 => ..., 1 => ...]`).

### Request / Response JSON contract (AJAX)
1. **Size guide (`GET /categories/{key}/size-chart`):**
   - Response `200`: `{ "html": "<table...>" }`; lỗi trả `{ "message": "..." }` (hiển thị trong `#sizeGuideModal` qua `openSizeGuide(url)` của TV1).
2. **Thêm vào giỏ (`POST /cart/add`):**
   - Request JSON: `{ "product_variant_id": number, "quantity": number }` (+ header `X-CSRF-TOKEN`).
   - Response `200`: `{ "message": "...", "cart_count": number }`; lỗi hết hàng/validation trả non-2xx kèm `{ "message": "..." }`.
3. **Lọc & tải thêm đánh giá (`GET /products/{id}/reviews?rating={0..5}&page={n}`):**
   - Response `200`: `{ "html": "...", "has_more": bool, "next_page": number }` (HTML render từ `products.partials._review-list` với chỉ review `approved`).
4. **Gửi đánh giá (`POST /reviews`):**
   - Request JSON: `{ "product_id": number, "rating": 1..5|null, "comment": string|null }`.
   - Response `401`: FE tự chuyển sang `/account?redirect=review`.
   - Response `200`/`201`: `{ "message": "..." }` (trạng thái chờ duyệt `pending`); lỗi validation/eligibility trả non-2xx kèm `{ "message": "..." }`.
5. **Chatbot tư vấn / hỏi size (`POST /chatbot/recommend`):**
   - Mode `recommend`: `{ "mode": "recommend", "need_type": string, "gender": ""|"male"|"female"|"unisex", "foot_length_cm": number, "price_min"?: number, "price_max"?: number, "last_timestamp"?: string }`.
   - Mode `size`: `{ "mode": "size", "product_id": number, "foot_length_cm": number, "last_timestamp"?: string }`.
   - Response `200`: `{ "html": "..." }` (HTML render từ `chatbot.partials._turn` đã escape text AI và chỉ chứa product cards từ CSDL).
   - Lỗi: `422` (`{ "errors": { ... } }`), `429` (rate limit), hoặc non-2xx kèm `{ "html": "..." }` / `{ "message": "..." }`.
6. **Lịch sử Chatbot (`GET /chatbot/history`):**
   - Chỉ gọi khi user đã đăng nhập (`auth()->check()`) ở mode `recommend` (Guest và mode `size` không có `data-history-url` và không lưu lịch sử).
   - Response `200`: `{ "html": "..." }` (HTML render từ `chatbot.partials._history`, tối đa 10 lượt gần nhất).

### Blocker hiện tại (TV3)
- Toàn bộ 8 route trên và Controller/Service tương ứng chưa được đăng ký trong dự án đích (`routes/web.php` vẫn mặc định); các view TV3 hiện dùng `Route::has(...)` fallback URL để không lỗi khi render độc lập.
