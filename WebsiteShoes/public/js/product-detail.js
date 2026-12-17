document.addEventListener('DOMContentLoaded', function () {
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
});
