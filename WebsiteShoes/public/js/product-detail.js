document.addEventListener('DOMContentLoaded', function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    // 1. Gallery: bấm ảnh nhỏ hoán đổi với ảnh lớn
    const productImg = document.getElementById('productImg');
    if (productImg) {
        document.querySelectorAll('.small-img').forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                const tmp = productImg.src;
                productImg.src = thumb.src;
                thumb.src = tmp;
            });
        });
    }

    // 2. Chọn size & validate số lượng tồn kho
    let selectedVariantId = document.getElementById('defaultVariantId')?.value || null;
    const qtyInput = document.getElementById('qtyInput');

    window.selectSize = function (btn) {
        document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        selectedVariantId = btn.dataset.variantId;
        const stock = parseInt(btn.dataset.stock, 10) || 1;
        const stockDisplay = document.getElementById('stockDisplay');
        if (stockDisplay) {
            stockDisplay.innerText = 'Số lượng tồn kho của size này: ' + stock;
        }
        if (qtyInput) {
            qtyInput.max = stock;
            clampQty();
        }
    };

    function clampQty() {
        if (!qtyInput) return;
        const max = parseInt(qtyInput.max, 10) || 1;
        let v = parseInt(qtyInput.value, 10);
        if (isNaN(v) || v < 1) v = 1;
        if (v > max) v = max;
        qtyInput.value = v;
    }

    if (qtyInput) {
        qtyInput.addEventListener('input', clampQty);
        qtyInput.addEventListener('keydown', function (e) {
            if (['-', '+', 'e', 'E', '.', ','].includes(e.key)) e.preventDefault();
        });
    }

    // Đóng modal bảng size bằng phím Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && typeof window.closeSizeGuide === 'function') {
            window.closeSizeGuide();
        }
    });

    // 3. Thêm vào giỏ hàng qua AJAX
    window.addToCart = async function () {
        if (!selectedVariantId) {
            alert('Vui lòng chọn size trước khi thêm vào giỏ hàng.');
            return;
        }
        const btn = document.getElementById('addToCartBtn');
        if (!btn || !btn.dataset.url) return;

        try {
            const res = await fetch(btn.dataset.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    product_variant_id: Number(selectedVariantId),
                    quantity: Number(qtyInput?.value || 1),
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                alert(data.message || 'Không thể thêm vào giỏ hàng.');
                return;
            }
            const badge = document.querySelector('.cart-badge');
            if (badge && data.cart_count !== undefined) badge.textContent = data.cart_count;
            alert(data.message || 'Đã thêm sản phẩm vào giỏ hàng!');
        } catch (err) {
            alert('Có lỗi kết nối, vui lòng thử lại.');
        }
    };
});
