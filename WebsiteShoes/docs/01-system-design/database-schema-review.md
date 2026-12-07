# Đánh giá schema cơ sở dữ liệu WebsiteShoes v3

## Kết luận

Schema phù hợp cho đồ án bán giày/phụ kiện Laravel MVC: tồn kho nằm ở từng product variant; order item lưu snapshot tên/size/giá; product dùng soft delete; Guest cart có cookie token; bảng size tách cấu hình nhóm khỏi các khoảng quy đổi; review có trạng thái duyệt. Các quyết định này hỗ trợ trực tiếp những luồng đã mô tả.

## Điểm cần chốt và xử lý

| Mức | Vấn đề | Đánh giá / quyết định |
|---|---|---|
| Cao | Laravel skeleton có users.name; schema yêu cầu users.full_name | Migration mới đổi tên cột, giữ nguyên dữ liệu. Giữ độ dài cột hiện có để tránh cắt dữ liệu; giới hạn 150 ký tự cần kiểm tra ở FormRequest. |
| Cao | chatbot_logs.session_token không nullable trong bảng schema, nhưng luồng v4 chỉ lưu history cho user đăng nhập | Migration để cột nullable, phù hợp luồng đã chốt. Guest và mode hỏi size không ghi log. |
| Cao | Ghi chú schema đề xuất cascade product_variants khi xóa product, trong khi order_items cần variant để giữ lịch sử/hoàn kho | Migration dùng RESTRICT cho product_variants.product_id và order_items.product_variant_id. Product được soft-delete; không hard-delete variant đã gắn đơn. |
| Trung bình | carts cho phép đồng thời user_id và session_token đều null hoặc cả hai cùng có | Unique index chặn trùng user/token. Quy tắc mỗi cart chỉ thuộc Guest token hoặc Customer cần được enforce ở CartService. |
| Trung bình | Có thể trùng một variant trong một cart; có thể tạo hai variant cùng size cho một product | Thêm unique(cart_id, product_variant_id) và unique(product_id, size). |
| Trung bình | ranges bảng size có thể đảo hoặc chồng lấp; sale_price có thể lớn hơn base_price; rating có thể ngoài 1–5 | Kiểm tra trong FormRequest/Service và transaction. Constraint dạng so sánh nhiều dòng không phù hợp để dựa riêng vào FK/index. |
| Trung bình | review.order_id nullable dù yêu cầu chỉ review sau khi mua | Giữ nullable theo schema; ReviewService phải xác nhận cùng user, order completed và sản phẩm thuộc order trước khi chấp nhận. Chỉ status approved được tính vào rating cache. |
| Thấp | phone/default_address cần nullable khi nâng cấp tài khoản cũ hoặc khách chưa nhập địa chỉ mặc định | Migration cho phép null; đăng ký/checkout áp dụng validation theo luồng. |
| Thấp | Schema không có bảng lịch sử trạng thái đơn hoặc bảng payment riêng | Đủ cho demo COD/VietQR và payment_status thủ công. Nếu cần audit đầy đủ hoặc nhận webhook thanh toán thật, bổ sung order_status_histories/payments bằng migration riêng. |

## Ràng buộc dữ liệu cốt lõi

- FK giữ lịch sử order/review; product soft-delete, không xóa cứng.
- Unique SKU, slug, variant SKU, một variant trên mỗi size/product, một dòng variant trong mỗi cart.
- Index cho category/status, sold_count, size lookup, orders theo user/status, reviews theo product/status và chatbot history.
- Cart quantity không vượt stock; giá/total là dữ liệu server; state transition, điều kiện review, merge cart, range không overlap và cập nhật sold_count/rating_avg/review_count thuộc Service/Observer.
- size_chart_groups/size_charts nên được cache và invalidate khi Admin cập nhật.

## Tích hợp Laravel hiện tại

Dự án là skeleton Laravel 12 và còn các bảng mặc định password_reset_tokens, sessions, cache, jobs; các bảng này được giữ lại. Migration mới chỉ bổ sung/điều chỉnh schema domain, không sửa migration gốc và không chạy trên database trong bước này. .env thật không bị thay đổi; .env.example chuyển sang MySQL/XAMPP.
