# Hướng dẫn Component & Tokens dùng chung (Phase 01 — TV1)

## 1. Layouts
- **Storefront (`@extends('layouts.app')`):** Header cố định, flash messages, footer, modal bảng size (`#sizeGuideModal`) và `@stack('styles')`, `@stack('scripts')`, `@section('chatbot')`.
- **Admin (`@extends('layouts.admin')`):** Sidebar điều hướng, topbar, flash/errors, helper JS `openM(id)`, `closeM(id)`, `toast(msg)`, `money(n)`.
- **Admin Guest (`@extends('layouts.admin-guest')`):** Khung căn giữa cho form đăng nhập `/admin/login`.

## 2. Design Tokens & Class dùng chung (`resources/css/app.css`)
- Màu chủ đạo: `--color-brand: #ff523b`, `--color-brand-dark: #563434`, chữ nội dung `#555555`, tiêu đề `#333333`.
- Container: `.container` (`max-width: 1300px`), `.small-container` (`max-width: 1080px`).
- Nút bấm: `.btn`, `.btn.btn-outline`.
- Form: `.checkout-form`, `.form-group` (tự style cho `input`, `select`, `textarea`).

## 3. Shared Blade Components (`resources/views/components/`)
1. **`<x-product-card :product="$product" variant="default" />`**
   - Props: `product` (Model Product có `id`, `name`, `base_price`, `sale_price`, `rating_avg`, `images`), `variant` (`default` | `chatbot`).
   - Hỗ trợ tự động chạy chữ (marquee) khi hover vào tên sản phẩm dài.
2. **`<x-price-box :price="$basePrice" :sale-price="$salePrice" />`**
   - Props: `price` (float/int), `salePrice` (float/int|null). Tự tính `%` giảm giá.
3. **`<x-rating-stars :rating="$rating" :show-text="true" :count="$count" />`**
   - Props: `rating` (0–5), `showText` (bool), `count` (int).
4. **`<x-badge variant="pending">Chờ duyệt</x-badge>`**
   - Props: `variant` (`pending` | `shipping` | `completed` | `approved` | `cancelled` | `rejected` | `locked` | `success` | `warning` | `info` | `danger` | `neutral`).
5. **`<x-modal id="customModal" title="Tiêu đề" max-width="500px">...</x-modal>`**
   - Mở/đóng bằng `openModal('customModal')` / `closeModal('customModal')`.
6. **`<x-pagination :paginator="$products" />`**
   - Props: `paginator` (LengthAwarePaginator). Tự giữ query string hiện tại.

## 4. Quy ước tích hợp module riêng (TV2–TV5)
- Không sửa trực tiếp `layouts/*`, `resources/css/app.css` hoặc `resources/js/app.js`.
- Đẩy CSS/JS riêng của từng trang qua `@push('styles')` và `@push('scripts')`.
- TV3 nhúng Chatbot qua `@includeIf('chatbot.partials._widget', ...)` (đã đặt sẵn điểm chờ ở cuối `home/index.blade.php`).