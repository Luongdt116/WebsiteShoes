# Frontend phase 02 — Storefront

## Mục tiêu
Danh sách giày và phụ kiện, bộ lọc/tìm kiếm, chi tiết sản phẩm, size chart và review công khai.

## Phân công
- TV1 sở hữu layout, home/about/contact và components chung.
- TV2 sở hữu listing giày/phụ kiện, query filters, pagination và empty states.
- TV3 sở hữu product detail, gallery, variant/size, review UI và chatbot widget. TV3 phối hợp TV1 để nhúng widget; không sửa listing của TV2.

## Hợp đồng
Dùng route/data proposal trong phase-01-setup/ROUTE_DATA_CONTRACT.md. Server trả dữ liệu/filter/pagination; Blade chỉ render. Không hard-code giá, stock, review hoặc chính sách.
