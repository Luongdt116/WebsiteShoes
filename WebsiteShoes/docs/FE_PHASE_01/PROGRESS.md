# Theo dõi tiến độ FE — Giai đoạn 01

Cập nhật sau mỗi buổi làm hoặc mỗi lần bàn giao. Chỉ điền ngày hoàn thành sau khi nhóm thống nhất.

## Bảng công việc
| Thành viên | Người nhận | Nhánh/PR | Trạng thái | Tiến độ | Đã xong | Việc kế tiếp | Blocker |
|---|---|---|---|---:|---|---|---|
| TV1 — Nền tảng giao diện | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | — | Layout, tokens, components, home/about/contact | Chốt style |
| TV2 — Storefront sản phẩm | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | — | Catalog, filters, detail, size chart, review | Route/data contract |
| TV3 — Khách hàng/mua hàng | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | — | Auth, account, cart, checkout, VietQR, đơn khách | Contract auth/cart/order |
| TV4 — Admin catalog | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | — | Dashboard, products, stock, categories, size charts | Contract admin/data |
| TV5 — Admin vận hành/chatbot | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | — | Admin orders/reviews/users, chatbot widget | Contract chatbot/order |

Trạng thái hợp lệ: Chưa bắt đầu, Đang làm, Chờ review, Bị chặn, Hoàn tất.

## Mốc tích hợp
| Mốc | Điều kiện hoàn thành | Trạng thái |
|---|---|---|
| FE-0 | TV1 thống nhất tokens, layout, quy ước file/component và cách nạp script | Chưa bắt đầu |
| FE-1 | Home/about/contact, catalog và detail có responsive/empty/error states | Chưa bắt đầu |
| FE-2 | Account, cart, checkout và hợp đồng QR được bàn giao | Chưa bắt đầu |
| FE-3 | Admin dùng chung layout; form và actions theo trạng thái server | Chưa bắt đầu |
| FE-4 | Chatbot có hai mode, contract rõ và được ghép vào layout | Chưa bắt đầu |
| FE-5 | Route/field còn thiếu, file sở hữu và hướng chạy local đã ghi | Chưa bắt đầu |

## Tiêu chí hoàn tất từng người
- Chỉ sửa file trong phạm vi; không ghi đè file do thành viên khác sở hữu.
- Trang dùng Blade và stack sẵn có; có desktop/mobile, labels/focus, empty/error/loading/success phù hợp.
- Không có thao tác giả báo thành công. Chỉ nối route/backend đã xác nhận.
- Bàn giao route, HTTP method, middleware, biến Blade/JSON, lỗi và phần backend còn thiếu.
- Ghi file đã sửa, nhánh/PR, trạng thái tích hợp và điểm cần review.

## Nhật ký
| Ngày | Thành viên | Cập nhật | Blocker/quyết định |
|---|---|---|---|
| Chưa ghi nhận | — | Tạo bộ hồ sơ FE; chưa gán người hoặc nhánh | Nhóm điền phân công |
