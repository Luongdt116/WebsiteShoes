# Frontend phase 04 — Orders và Reviews

## WebsiteShoes scope
Tên thư mục giữ theo docs mẫu. Schema v3 và ý tưởng v4 của WebsiteShoes không có ReturnRequest/returns; không tạo màn đổi trả/hoàn tiền nếu nhóm chưa bổ sung đặc tả và schema.

## Phân công
- TV4: order list/cancel trong account, admin order list/detail/actions và admin review moderation.
- TV3: reviews public/form trên product detail; chỉ approved hiển thị, eligibility và pending state do backend trả.
- TV5 bàn giao dashboard order metrics cho TV4 theo data contract khi cần.

## Quy tắc
Order hiển thị snapshot tên/size/giá. Không tự suy diễn quyền, trạng thái, stock/refund hoặc review eligibility trong JavaScript.

## Snapshot bàn giao phase
- Trạng thái: Chưa bắt đầu
- Tiến độ: 0%
- Hoàn tất / file chính: Chưa có
- Quyết định UI/data: Theo prompt phase và FE_REFERENCE_AND_WORKFLOW.md
- Blocker/route-data còn thiếu: Chưa rà soát
- Bằng chứng đối chiếu mẫu: Chưa có
- Bước tiếp theo / TV nhận handoff: Chưa phân công