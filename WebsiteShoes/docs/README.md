# Hồ sơ triển khai FE — Website bán giày

## Mục tiêu
Chia giai đoạn giao diện đầu tiên thành 5 phần việc độc lập, kèm prompt giao riêng và bảng theo dõi tiến độ. Nhóm chốt Laravel 12, PHP 8.2+, MySQL/MariaDB qua XAMPP, Blade phía máy chủ và Vite.

## Phân tích đầu vào
Đã đối chiếu tài liệu tại D:\WORK\NAM4\1Laravel\TaiLieu, prompt mẫu FurnitureShop và mã nguồn dự án D:\WORK\NAM4\1Laravel\WebsiteShoes\WebsiteShoes.

- Báo cáo CDTH v3 mô tả 10 Use Case, nhóm người dùng Guest/Customer và Admin, kiến trúc Laravel nguyên khối theo Controller–Service–Repository/Model.
- ý_tưởng_trang_web_v4 chốt các luồng: storefront giày/phụ kiện; giỏ Guest nhận diện bằng cookie token; đăng nhập rồi quay lại checkout; review chờ Admin duyệt; COD/VietQR demo; chatbot dùng code tra size/kho trước khi AI chọn sản phẩm.
- database_schema_v3 xác định users, categories, products, product_images, product_variants, size charts, carts/cart_items, orders/order_items, reviews và chatbot_logs. Tồn kho theo từng biến thể; tên/giá đơn hàng lưu snapshot.
- ZIP có README, controller/service/model/migration và route tham khảo. Blade views bên trong ZIP đều rỗng; CSS/JS là khung Laravel/Tailwind mặc định, chưa có giao diện hoàn chỉnh để sao chép.
- Dự án đích hiện là khung Laravel 12: composer.json yêu cầu PHP ^8.2 và Laravel ^12.0; frontend dùng Vite + Tailwind CSS v4; route web hiện chỉ có / trỏ tới welcome. Chưa có route nghiệp vụ, controller/model/migration nghiệp vụ hay trang Blade cửa hàng.
- Cần backend chốt khác biệt users.name của skeleton và users.full_name, phone, default_address, role, is_locked trong schema. FE không tự đoán mapping.

## Phân công
| Thành viên | Phạm vi |
|---|---|
| TV1 | Layout storefront/admin, token và component chung, home/about/contact; điều phối hợp đồng |
| TV2 | Danh sách giày/phụ kiện, bộ lọc, trang chi tiết, size chart, review phía khách |
| TV3 | Auth/account, giỏ hàng, checkout, VietQR, đơn hàng khách |
| TV4 | Admin dashboard, sản phẩm, tồn kho, danh mục, bảng size |
| TV5 | Admin orders/reviews/users và chatbot frontend |

TV1 sở hữu layout chung, design tokens, CSS/JS entry point. Thành viên khác không cùng sửa các file này.

## Quy tắc
1. Schema và ý tưởng v4 quyết định dữ liệu/nghiệp vụ.
2. Route trong ZIP chỉ là hợp đồng dự kiến, chưa có trong dự án đích.
3. Tên route/field/response chưa được backend xác nhận phải ghi vào FE_PHASE_01/ROUTE_DATA_CONTRACT.md, không chế API hoặc giả lập thành công.
4. Prompt mẫu chỉ cung cấp cấu trúc [ROLE] – [CONTEXT] – [TASK] – [CONSTRAINT] – [OUTPUT]; công nghệ được điều chỉnh theo dự án giày.

Cập nhật tiến độ ở FE_PHASE_01/PROGRESS.md. Bộ hồ sơ bắt đầu ở trạng thái chưa phân công/chưa khởi chạy.
