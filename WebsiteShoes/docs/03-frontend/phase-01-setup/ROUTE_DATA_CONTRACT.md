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