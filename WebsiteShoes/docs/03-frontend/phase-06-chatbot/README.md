# Frontend phase 06 — Chatbot

## Mục tiêu
Chatbot có mode recommend ở home/catalog và mode hỏi size ở product detail. Guest được tư vấn nhưng không có history; user đã đăng nhập lưu tối đa 10 lượt chỉ ở recommend mode.

## Phụ trách
TV3 sở hữu widget/partial và script; TV1 nhúng widget vào layout, TV2 cung cấp luồng link catalog sang detail. Prompt: [TV3 Product Detail + Chatbot](../phase-02-storefront/PROMPT_TV3_PRODUCT_CHATBOT.md).

## An toàn
Backend tra size và tồn kho trước khi gọi AI, trả cards thật. Render text qua Blade escaping/textContent; không dùng innerHTML với response AI, không hiển thị giá/ảnh do AI viết, không lưu history Guest hoặc product-size mode.

## Snapshot bàn giao phase
- Trạng thái: Chưa bắt đầu
- Tiến độ: 0%
- Hoàn tất / file chính: Chưa có
- Quyết định UI/data: Theo prompt phase và FE_REFERENCE_AND_WORKFLOW.md
- Blocker/route-data còn thiếu: Chưa rà soát
- Bằng chứng đối chiếu mẫu: Chưa có
- Bước tiếp theo / TV nhận handoff: Chưa phân công