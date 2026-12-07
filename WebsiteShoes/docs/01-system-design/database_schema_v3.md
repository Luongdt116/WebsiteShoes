# Thiết kế Cơ sở dữ liệu (ERD) — Website bán giày & phụ kiện

Thiết kế dựa trên: `ý tưởng trang web.txt`, `đặc_tả.docx` (10 Use Case) và `PROJECT_PROPOSAL_ver2.docx` (Laravel + MySQL, Code First/Migration).

Sơ đồ trực quan: xem file `ERD_shop_giay.mermaid` đi kèm.

---

## 1. Tổng quan các bảng

| # | Bảng | Vai trò |
|---|------|---------|
| 1 | `users` | Tài khoản Customer & Admin (Guest không lưu DB) |
| 2 | `categories` | Danh mục: phân biệt Giày / Phụ kiện và loại phụ kiện |
| 3 | `products` | Thông tin sản phẩm (giày hoặc phụ kiện) |
| 4 | `product_images` | Gallery ảnh của sản phẩm |
| 5 | `product_variants` | Biến thể theo Size + tồn kho riêng từng size |
| 5b | `size_chart_groups` | Định nghĩa từng "kiểu" bảng quy đổi size (tên cột 2 là gì: cm, size giày...) |
| 5c | `size_charts` | Các dòng dữ liệu quy đổi size, thuộc 1 `size_chart_groups` |
| 6 | `carts` | Giỏ hàng (dùng chung cho Guest lẫn Customer) |
| 7 | `cart_items` | Chi tiết từng dòng sản phẩm trong giỏ |
| 8 | `orders` | Đơn hàng |
| 9 | `order_items` | Chi tiết sản phẩm trong đơn hàng (snapshot) |
| 10 | `reviews` | Đánh giá / bình luận sản phẩm |
| 11 | `chatbot_logs` | *(tuỳ chọn)* Lưu lịch sử tư vấn của Chatbot AI để thống kê |

---

## 2. Chi tiết từng bảng

### 2.1. `users`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| full_name | VARCHAR(150) | |
| email | VARCHAR(150), UNIQUE | BR1-UC01: email duy nhất toàn hệ thống |
| password | VARCHAR(255) | Mã hoá Bcrypt (BR2-UC01) |
| phone | VARCHAR(20) | |
| default_address | VARCHAR(255) | Dùng auto-fill khi Checkout (BR3-UC02) |
| role | ENUM('customer','admin') | Không có giá trị "guest" — Guest là người chưa đăng nhập, không có bản ghi |
| is_locked | BOOLEAN, default false | Admin khóa tài khoản Customer vi phạm; tài khoản `is_locked = true` bị chặn đăng nhập (login trả lỗi "Tài khoản đã bị khóa") |
| created_at / updated_at | TIMESTAMP | |

> Email **không cho sửa** sau khi tạo tài khoản (BR2-UC02) — ràng buộc này xử lý ở tầng ứng dụng, không cần cột riêng.

### 2.2. `categories`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| name | VARCHAR(100) | "Giày", "Tất", "Lót giày", "Dây giày", "Chai vệ sinh giày khô"... |
| group_type | ENUM('shoe','accessory') | Dùng để tách Trang sản phẩm (chỉ giày) và Trang phụ kiện (BR1-UC03) |
| slug | VARCHAR(120), UNIQUE | Dùng cho URL |
| size_chart_key | VARCHAR(30), FK → size_chart_groups.chart_key, NULL | **NULL** = danh mục không cần bảng hướng dẫn size (VD: dây giày — vì `product_variants.size` của nó đã là độ dài cm, không cần quy đổi) |

### 2.3. `products`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| category_id | BIGINT, FK → categories.id | |
| sku | VARCHAR(50), UNIQUE | Mã sản phẩm hiển thị ở trang chi tiết |
| name | VARCHAR(200) | |
| description | TEXT | |
| gender | ENUM('male','female','unisex') NULL | Chỉ áp dụng cho giày; NULL với phụ kiện |
| base_price | DECIMAL(12,0) | Giá gốc |
| sale_price | DECIMAL(12,0) NULL | Giá sau giảm — NULL nghĩa là không giảm giá. `%` giảm = tính động từ 2 cột này, không lưu cứng |
| sold_count | INT, default 0 | Cache số lượng đã bán — cộng dồn khi đơn hoàn thành, dùng để sort "bán chạy nhất" (mục 1, 2.1 ý tưởng) |
| rating_avg | DECIMAL(2,1), default 0 | Cache điểm sao trung bình — chỉ tính review có `status = approved` (BR3-UC10) |
| review_count | INT, default 0 | Cache số lượng review đã duyệt |
| is_active | BOOLEAN, default true | |
| deleted_at | TIMESTAMP NULL | **Soft delete** — sản phẩm đã có đơn hàng thì không xoá cứng (BR2-UC09) |
| created_at / updated_at | TIMESTAMP | `created_at` dùng để sort "mới nhất" ở trang chủ |

> Tổng tồn kho hiển thị ở trang chi tiết = `SUM(stock_quantity)` của các `product_variants` thuộc sản phẩm (BR1-UC04), **không** lưu cột riêng để tránh sai lệch dữ liệu.

### 2.4. `product_images`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| product_id | BIGINT, FK → products.id | |
| image_url | VARCHAR(255) | |
| sort_order | INT | `0` = ảnh hiển thị mặc định ở khung lớn nhất; các ảnh còn lại hoán đổi khi click (mục 4.1) |

### 2.5. `product_variants`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| product_id | BIGINT, FK → products.id | |
| size | VARCHAR(20) | Linh hoạt cho mọi loại: số size giày (39,40...), size tất/lót giày (S/M/L hoặc số), độ dài dây giày (cm). Với sản phẩm **không có size** (chai vệ sinh giày) → tạo **1 dòng duy nhất** `size = 'Mặc định'` để vẫn quản lý được tồn kho qua cùng 1 cơ chế |
| variant_sku | VARCHAR(60), UNIQUE | |
| stock_quantity | INT, default 0 | Cột cốt lõi cho toàn bộ logic tồn kho: disable ô size khi = 0 (BR2-UC04), chặn nhập vượt tồn kho (BR1-UC05), trừ kho khi đặt hàng (BR1-UC06), hoàn kho khi huỷ (BR1-UC07, BR2-UC10) |
| created_at / updated_at | TIMESTAMP | |

### 2.5b. `size_chart_groups` *(định nghĩa "nhóm bảng size" — mỗi nhóm 1 kiểu quy đổi khác nhau)*
| Cột | Kiểu | Ghi chú |
|---|---|---|
| chart_key | VARCHAR(30), PK | Định danh nhóm, VD `shoe_vn` (giày, quy đổi theo cm), `sock_vn` (tất, quy đổi theo size giày) |
| chart_name | VARCHAR(100) | Tên hiển thị trên pop-up, VD "Bảng hướng dẫn chọn size giày" |
| size_column_label | VARCHAR(50) | Tên cột 1, VD "Size VN/EU" |
| reference_column_label | VARCHAR(50) | Tên cột 2 — **quyết định ý nghĩa cột quy đổi**, VD "Chiều dài chân (cm)" (giày) hoặc "Size giày tương ứng" (tất) |
| unit | VARCHAR(20), NULL | Đơn vị hiển thị kèm theo giá trị số, VD `"cm"` (giày); để **trống** nếu cột quy đổi không có đơn vị (VD tất — chỉ là số size, không phải số đo) |

### 2.5c. `size_charts` *(các dòng dữ liệu của mỗi nhóm — độc lập với tồn kho)*
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| chart_key | VARCHAR(30), FK → size_chart_groups.chart_key | |
| size_label | VARCHAR(20) | Giá trị cột 1, khớp với `product_variants.size` (39, S, M...). **Không unique** — 1 size_label có thể lặp lại nhiều dòng (VD: size "M" ứng với cả size giày 43 và 44, xem ví dụ bên dưới) |
| reference_value | VARCHAR(30), NULL | Giá trị cột 2 dùng để **hiển thị**. **Để trống** thì hệ thống **tự sinh** từ `reference_min`/`reference_max` + `unit` của group (xem công thức bên dưới); chỉ điền tay khi cần chuỗi đặc biệt không suy ra được từ khoảng số, VD `"Trên 45cm"` |
| reference_min | DECIMAL(5,2) | Cận dưới, dùng để **tính toán/tra cứu** (code của luồng Chatbot tra size theo chiều dài chân, hoặc tính năng gợi ý size sau này) |
| reference_max | DECIMAL(5,2) | Cận trên, dùng để **tính toán/tra cứu** |
| sort_order | INT | Thứ tự hiển thị tăng dần trong bảng pop-up |

> **Công thức tự sinh `reference_value` khi để trống** (Accessor ở tầng Model, không lưu lại DB):
> - `reference_min == reference_max` → hiển thị 1 số duy nhất + `unit`, VD `"43"` (tất, không có unit) hoặc `"25 cm"`.
> - `reference_min != reference_max` → hiển thị dạng khoảng + `unit`, VD `"24.0 - 24.5 cm"` (giày).
> - Nếu Admin đã nhập sẵn `reference_value` → dùng đúng chuỗi đó, bỏ qua việc tự sinh (dùng cho case đặc biệt như khoảng mở "Trên 45cm").
>
> **Tách rõ 2 nhóm cột phục vụ 2 mục đích khác nhau:**
> - `reference_value` (chuỗi, nullable) — chỉ để **hiển thị**; đa số trường hợp để trống cho hệ thống tự sinh, Admin không cần gõ tay.
> - `reference_min`/`reference_max` (số, bắt buộc) — chỉ để **tính toán**, dùng chung 1 công thức `WHERE ? BETWEEN reference_min AND reference_max` cho mọi loại quy đổi, kể cả khi cột 2 là một khoảng liên tục (giày: `24.0 - 24.5`) lẫn khi cột 2 là một giá trị đơn (tất: size giày "43" → `reference_min = reference_max = 43`, tức khoảng có độ rộng bằng 0). Nhờ vậy không cần thêm cột phân loại kiểu so khớp (range/exact) hay viết logic if-else riêng cho từng loại `chart_key`.
>
> Ví dụ bảng quy đổi tất (`chart_key = 'sock_vn'`, group không có `unit`):
>
> | size_label | reference_value (lưu DB) | reference_min | reference_max | Hiển thị thực tế |
> |---|---|---|---|---|
> | M | *(trống)* | 43 | 43 | `43` *(tự sinh)* |
> | M | *(trống)* | 44 | 44 | `44` *(tự sinh)* |
> | L | *(trống)* | 45 | 45 | `45` *(tự sinh)* |
>
> Tách bảng `size_chart_groups`/`size_charts` riêng để mỗi `chart_key` tự định nghĩa cột 2 nghĩa là gì (qua `reference_column_label`), còn giá trị thực tế lưu chung 1 cấu trúc nên quy đổi theo cm, theo size giày, hay bất kỳ đơn vị nào khác đều không cần sửa schema. Danh mục có `categories.size_chart_key = NULL` (dây giày) thì nút "Xem hướng dẫn chọn size" không hiển thị ở Frontend, và Chatbot AI cũng bỏ qua bước tra size cho danh mục đó.

### 2.6. `carts` & `cart_items`
Một thiết kế dùng chung cho cả Guest và Customer, đúng theo BR2-UC05:

| Cột (`carts`) | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| user_id | BIGINT, FK → users.id, NULL | NULL nếu là giỏ hàng của Guest |
| session_token | VARCHAR(100), NULL | Token lưu trong Cookie trình duyệt của Guest (giữ giỏ hàng khi tắt/mở lại trình duyệt) |
| created_at / updated_at | TIMESTAMP | |

| Cột (`cart_items`) | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| cart_id | BIGINT, FK → carts.id | |
| product_variant_id | BIGINT, FK → product_variants.id | Giỏ hàng lưu theo **biến thể size cụ thể**, không lưu product_id trực tiếp |
| quantity | INT | Validate ở tầng ứng dụng: `1 ≤ quantity ≤ stock_quantity` của variant tương ứng |
| created_at | TIMESTAMP | |

> **Logic merge giỏ hàng khi đăng nhập**: khi Guest đăng nhập/đăng ký thành công, ứng dụng tìm `cart` theo `session_token`, chuyển toàn bộ `cart_items` sang `cart` có `user_id` tương ứng (tạo mới nếu chưa có), rồi xoá `cart` tạm của session — không cần cột đặc biệt nào thêm, xử lý hoàn toàn ở tầng Service.

### 2.7. `orders`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| order_code | VARCHAR(30), UNIQUE | Mã đơn hiển thị cho khách |
| user_id | BIGINT, FK → users.id | Checkout bắt buộc đăng nhập → luôn có giá trị |
| recipient_name / recipient_phone / shipping_address | VARCHAR | Snapshot thông tin giao hàng tại thời điểm đặt (độc lập với `users.default_address` sau này có thể đổi) |
| payment_method | ENUM('cod','bank_transfer') | |
| payment_status | ENUM('unpaid','paid') | Với `bank_transfer` ban đầu = `unpaid` cho tới khi xác nhận chuyển khoản; với `cod` mặc định `unpaid` (thu tiền khi giao) |
| order_status | ENUM('pending','shipping','completed','cancelled') | Luồng hợp lệ: `pending → shipping → completed`, hoặc `pending/shipping → cancelled`. Không cho quay ngược từ `completed` (BR1-UC10) |
| total_amount | DECIMAL(12,0) | = tổng `subtotal` của các `order_items` |
| note | VARCHAR(255) NULL | |
| created_at / updated_at | TIMESTAMP | |

### 2.8. `order_items`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| order_id | BIGINT, FK → orders.id | |
| product_variant_id | BIGINT, FK → product_variants.id | Vẫn giữ liên kết để biết chính xác biến thể nào cần **hoàn kho** khi huỷ đơn |
| product_name_snapshot | VARCHAR(200) | Snapshot tên SP tại thời điểm mua |
| size_snapshot | VARCHAR(20) | Snapshot size |
| unit_price_snapshot | DECIMAL(12,0) | Snapshot giá tại thời điểm mua (không đổi dù sau này Admin sửa giá) |
| quantity | INT | |
| subtotal | DECIMAL(12,0) | = `unit_price_snapshot × quantity` |

> Việc snapshot tên/giá/size là bắt buộc vì sản phẩm có thể bị **Soft Delete** hoặc đổi giá sau này — đơn hàng cũ vẫn phải hiển thị đúng dữ liệu lịch sử.

### 2.9. `reviews`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| product_id | BIGINT, FK → products.id | |
| user_id | BIGINT, FK → users.id | |
| order_id | BIGINT, FK → orders.id, NULL | Dùng để xác thực "đã mua hàng và đơn ở trạng thái Đã hoàn thành" trước khi cho gửi review (BR3-UC07) |
| rating | TINYINT | 1–5 sao |
| comment | TEXT | |
| status | ENUM('pending','approved','rejected') | Admin duyệt/xoá (BR3-UC10); chỉ review `approved` mới hiển thị và tính vào `rating_avg` |
| created_at | TIMESTAMP | Mặc định sort mới nhất lên đầu; phân trang 5 review/lần (BR2-UC07) |

### 2.10. `chatbot_logs` 
| Cột | Kiểu | Ghi chú |
|---|---|---|
| id | BIGINT, PK | |
| user_id | BIGINT, FK → users.id, NULL | NULL nếu Guest |
| session_token | VARCHAR(100) | |
| need_type | VARCHAR(50) | thời trang / thể thao... |
| foot_length_cm | DECIMAL(4,1) | |
| price_min / price_max | DECIMAL(12,0) | |
| suggested_product_ids | JSON | Danh sách id sản phẩm (2–3) do Gemini chọn trong danh sách ứng viên mà code đã lọc sẵn (id được kiểm tra thuộc danh sách ứng viên) |
| ai_reply | TEXT | NULL |
| created_at | TIMESTAMP | |

---

## 3. Các mối quan hệ chính (Quan hệ 1–N trừ khi ghi chú khác)

- `categories` → `products`
- `categories.size_chart_key` → `size_chart_groups.chart_key` (FK, NULL được)
- `size_chart_groups` → `size_charts`
- `products` → `product_images`, `product_variants`, `reviews`
- `product_variants` → `cart_items`, `order_items`
- `users` → `orders`, `reviews`, `carts`, `chatbot_logs`
- `carts` → `cart_items`
- `orders` → `order_items`, `reviews` (tham chiếu xác thực)

Không có quan hệ N–N trực tiếp nào cần bảng trung gian ngoài những bảng đã liệt kê (`cart_items`, `order_items` chính là bảng trung gian thể hiện quan hệ N–N giữa Cart/Order và Product Variant, kèm thuộc tính `quantity`).

---

## 4. Ánh xạ Business Rule quan trọng → Cột dữ liệu

| Business Rule | Xử lý trong CSDL |
|---|---|
| BR2-UC01: mật khẩu mã hoá Bcrypt | `users.password` lưu hash, không lưu plaintext |
| BR1-UC03: Trang SP chỉ hiện giày | `WHERE categories.group_type = 'shoe'` |
| BR2-UC03: chỉ hiện SP còn size đã chọn | `JOIN product_variants WHERE size = ? AND stock_quantity > 0` |
| BR1/BR2-UC04: disable size hết hàng | `product_variants.stock_quantity = 0` |
| BR1-UC05, BR1-UC06: không cho mua vượt tồn kho | Validate `quantity ≤ stock_quantity` trước khi ghi `cart_items`/`order_items` |
| BR2-UC05: Guest lưu Session, Customer lưu DB | `carts.user_id` NULL vs có giá trị |
| BR1-UC06: trừ kho khi đặt hàng thành công | Transaction: trừ `product_variants.stock_quantity`, insert `order_items` |
| BR2-UC10, BR1-UC07: hoàn kho khi huỷ đơn | Transaction: cộng lại `stock_quantity` theo từng `order_items.product_variant_id` |
| BR3-UC07: chỉ khách đã mua mới được review | Kiểm tra tồn tại `orders` có `user_id` + chứa `product_id` đó + `order_status = completed` |
| BR3-UC10: review bị xoá không tính vào sao TB | `reviews.status != 'approved'` bị loại khỏi `AVG(rating)` |
| BR2-UC09: không hard-delete SP đã có đơn | `products.deleted_at` (soft delete) thay vì `DELETE` |
| Khóa tài khoản vi phạm (Admin) | `users.is_locked = true`; tầng Service chặn `login` và mọi request cần đăng nhập nếu `is_locked = true` |
| BR1-UC10: luồng trạng thái đơn hợp lệ | Validate transition ở tầng Service trước khi update `order_status` |
| Chatbot AI quy đổi size từ nhu cầu khách (chiều dài chân / size tương ứng...) | Code (không phải AI) tra `size_charts WHERE chart_key = ? AND ? BETWEEN reference_min AND reference_max` để ra `size_label`, sau đó mới query `product_variants` theo size đó; AI chỉ nhận danh sách sản phẩm đã lọc sẵn để chọn và viết lời giới thiệu |

---

## 5. Ghi chú triển khai (Laravel Migration)

- Toàn bộ khoá ngoại nên đặt `onDelete('restrict')` cho các bảng lịch sử (`order_items`, `reviews`) để tránh mất dữ liệu quá khứ khi sản phẩm/biến thể bị xoá; dùng `onDelete('cascade')` cho `product_images`, `product_variants`, `cart_items` vì chúng phụ thuộc hoàn toàn vào sản phẩm cha.
- Nên tạo index cho: `products.category_id`, `products.sold_count`, `product_variants.product_id`, `product_variants.size`, `orders.user_id`, `orders.order_status`, `reviews.product_id + status`, `size_charts.chart_key + reference_min + reference_max` — đây là các cột dùng lọc/sắp xếp thường xuyên (bán chạy nhất, lọc size, lọc trạng thái đơn, tra cứu size chart cho Chatbot...).
- `size_chart_groups`/`size_charts` thay đổi rất hiếm (chỉ khi Admin sửa tay qua Dashboard) nên nên **cache** toàn bộ 2 bảng này (`Cache::remember(...)`), xoá cache mỗi khi Admin cập nhật — tránh phải query DB mỗi lần Chatbot AI tra size, vừa nhanh vừa vẫn đảm bảo Admin sửa là có hiệu lực ngay.
- `sold_count`, `rating_avg`, `review_count` trên `products` là **cột cache phi chuẩn hoá (denormalized)** có chủ đích để tránh phải `JOIN + AGGREGATE` mỗi lần load Trang chủ/Trang sản phẩm — cập nhật bằng Observer/Event khi đơn hoàn thành hoặc review được duyệt.
