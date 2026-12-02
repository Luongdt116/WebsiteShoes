# Hợp đồng route và dữ liệu FE

## Trạng thái
Route dưới đây lấy từ ý tưởng v4 và routes trong ZIP tham khảo. Đây là đề xuất, chưa có trong dự án đích. TV1 giữ danh sách; backend xác nhận trước khi gắn view. FE không sửa route registry chung khi làm song song.

## Storefront
| Trang/thao tác | Route dự kiến | Dữ liệu FE cần |
|---|---|---|
| Home | GET /, home | sản phẩm bán chạy/mới, danh mục |
| Giới thiệu/liên hệ | GET /about, GET /contact | nội dung được nhóm duyệt |
| Catalog giày | GET /products, products.index | danh sách phân trang, filter đã chọn, size options |
| Phụ kiện | GET /accessories, accessories.index | danh sách phân trang, category phụ kiện |
| Chi tiết | GET /products/{id}, products.show | product, images theo sort_order, variants, stock/size, reviews, related |
| Reviews | GET /products/{id}/reviews, products.reviews | danh sách, phân trang/nạp thêm, filter sao |
| Bảng size | GET /categories/{key}/size-chart, categories.size-chart | HTML bảng size cho modal |
| Chatbot | POST /chatbot/recommend, chatbot.recommend | mode và fields theo trang |
| Lịch sử chatbot | GET /chatbot/history, chatbot.history | tối đa 10 lượt; chỉ user đăng nhập ở recommend mode |

Giày lọc giá/giảm giá, gender, size; phụ kiện lọc giá/giảm giá, category. Mặc định ưu tiên sold_count. Tên query parameters/JSON shape cần backend xác nhận.

## Account và mua hàng
| Trang/thao tác | Route dự kiến | Dữ liệu FE cần |
|---|---|---|
| Account | GET /account, account | Guest: auth forms; Customer: profile và orders |
| Đăng ký/đăng nhập/đăng xuất | POST /register, /login, /logout | validation/errors, trạng thái đăng nhập |
| Hồ sơ/mật khẩu | PUT /account, PUT /account/password | field đã backend xác nhận |
| Cart | GET /cart, cart.index | item/variant, giá và total do server tính |
| Cart mutation | POST /cart/add, PATCH /cart/items/{id}, DELETE /cart/items/{id} | trạng thái giỏ, lỗi hết hàng |
| Checkout | GET /checkout, POST /checkout | người nhận, COD/chuyển khoản, tổng server tính, QR response |
| Hủy đơn khách | POST /orders/{id}/cancel | chỉ action hợp lệ khi order pending |

COD quay về account với thông báo; chuyển khoản hiển thị VietQR demo tại checkout. Không có trang xem lại QR; JS không tự hủy/đổi trạng thái đơn.

## Admin
Route mẫu dùng prefix /admin và tên bắt đầu admin.: dashboard; products.index/create/store/edit/update/stock.edit/stock/close; categories.index/create/store/edit/update/destroy; size-charts.index/create/store/edit/update/destroy; orders.index/show/status/cancel/payment; reviews.index/status; users.index/lock/unlock.

Admin form là trang riêng, không dùng modal. Thiết kế yêu cầu middleware auth, not.locked, role:admin. Server quyết định quyền và action hợp lệ.

## Trường dữ liệu chính
- Product: id, category, sku, name, description, gender, base_price, sale_price, sold_count, rating_avg, review_count, is_active, images, variants.
- Variant: id, size, variant_sku, stock_quantity. Sản phẩm không có size hiển thị dùng variant mặc định theo schema.
- Cart item: product_variant_id, quantity; giá/tổng do server trả.
- Order: order_code, recipient_name/phone, shipping_address, payment_method/status, order_status, total_amount, note, order_items snapshot.
- User: schema nghiệp vụ dự kiến full_name, email, phone, default_address, role, is_locked. Skeleton hiện có name/email/password; backend phải chốt mapping.
- Review: rating, comment, status; chỉ approved hiển thị công khai.
- Chatbot: code tra size và tồn kho trước; AI chỉ chọn từ sản phẩm đã lọc. FE dùng card data thật/HTML backend, không dùng giá/ảnh do AI viết.

## Cần backend xác nhận
Tên query parameters; response AJAX và lỗi validation; mapping users.name/full_name; form gửi contact nếu cần POST; upload ảnh và giới hạn file.
