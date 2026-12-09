# Tiến độ Frontend — WebsiteShoes

Cập nhật sau mỗi buổi làm hoặc lần bàn giao. Điền tên/ngày khi nhóm phân công; không tự đặt deadline.

## Tiến độ 5 thành viên
| TV | Phạm vi sở hữu | Prompt | Người nhận | Nhánh/PR | Trạng thái | Tiến độ | Hoàn thành/blocker |
|---|---|---|---|---|---|---:|---|
| TV1 | Shared layouts/components, tokens, home/about/contact, integration | phase-01-setup | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | Blocker: ui-reference.zip có view rỗng; cần UI mẫu thật |
| TV2 | Catalog listing giày/phụ kiện và filters | phase-02-storefront | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | Product/list contract |
| TV3 | Product detail, size chart, public reviews, chatbot | phase-02/06 | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | Product/chat response contract |
| TV4 | Customer account/cart/checkout/orders; Admin orders/reviews | phase-03/04 | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | Auth/cart/order contract |
| TV5 | Admin dashboard/catalog/inventory/size charts/users | phase-05-admin | Chưa phân | Chưa tạo | Chưa bắt đầu | 0% | Admin data/actions |

Trạng thái: Chưa bắt đầu, Đang làm, Chờ review, Bị chặn, Hoàn tất.

## Trạng thái theo phase
| Phase | TV phụ trách | Trạng thái | Tiến độ | Handoff/blocker |
|---|---|---|---:|---|
| 01 Setup | TV1 | Chưa bắt đầu | 0% | Blocker: UI reference chưa có nội dung thật |
| 02 Storefront | TV2, TV3 | Chưa bắt đầu | 0% | Chưa có |
| 03 Cart/Checkout/Account | TV4 | Chưa bắt đầu | 0% | Chưa có |
| 04 Orders/Reviews | TV4 | Chưa bắt đầu | 0% | Chưa có |
| 05 Admin | TV5 | Chưa bắt đầu | 0% | Chưa có |
| 06 Chatbot | TV3 | Chưa bắt đầu | 0% | Chưa có |
| 07 Acceptance | Cả nhóm | Chưa bắt đầu | 0% | Chưa có |

Đóng phase: cập nhật bảng này, nhật ký bên dưới và mục “Snapshot bàn giao phase” trong README tương ứng. Dùng snapshot để tiếp tục lần sau, không tóm lược lại lịch sử chat.
## Mốc tích hợp
| Mốc | Điều kiện hoàn thành | Trạng thái |
|---|---|---|
| FE-0 Nền tảng | TV1 chốt layout, tokens, components và quy ước file | Chưa bắt đầu |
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
| Chưa ghi nhận | — | Cân lại 5 prompt thành các phạm vi UI độc lập; mọi phase đang ở 0% | Chưa phân công người |
