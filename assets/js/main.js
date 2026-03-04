// assets/js/main.js

document.addEventListener('DOMContentLoaded', () => {
    // 1. Xử lý Hamburger Menu (Mobile)
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', (e) => {
            e.stopPropagation(); // Ngăn chặn click lan ra ngoài
            navLinks.classList.toggle('open');

            // Hiệu ứng đổi icon hamburger
            const icon = hamburger.querySelector('i');
            if (icon) {
                if (navLinks.classList.contains('open')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times'); // Đổi thành dấu X
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars'); // Trở về 3 gạch
                }
            }
        });

        // Click ra ngoài thì đóng menu
        document.addEventListener('click', (e) => {
            if (!navLinks.contains(e.target) && !hamburger.contains(e.target)) {
                navLinks.classList.remove('open');
                const icon = hamburger.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }
        });
    }

    // 2. Xử lý Dropdown Mobile (Accordion)
    // Tìm tất cả các mục có menu con
    const dropdownTriggers = document.querySelectorAll('.dropdown-trigger');

    dropdownTriggers.forEach(trigger => {
        const link = trigger.querySelector('a'); // Thẻ a cha (Sản Phẩm)
        const submenu = trigger.querySelector('.dropdown-menu');

        if (link && submenu) {
            link.addEventListener('click', (e) => {
                // Chỉ áp dụng logic này trên Mobile (< 768px)
                if (window.innerWidth <= 768) {
                    // Nếu bấm vào icon mũi tên HOẶC bấm vào link (tùy bạn chọn)
                    // Ở đây tôi set: Bấm vào link sẽ toggle menu chứ không chuyển trang ngay
                    e.preventDefault();

                    submenu.classList.toggle('active'); // Hiện/Ẩn menu con
                    trigger.classList.toggle('active'); // Xoay mũi tên
                }
            });
        }
    });
});

// 3. Hàm hiển thị Toast (Giữ nguyên logic cũ của bạn)
function showToast(message, type = 'success') {
    const toastBox = document.getElementById('toast-box');
    if (!toastBox) return;

    const toast = document.createElement('div');
    toast.classList.add('toast', type);
    const icon = type === 'success' ? '<i class="fas fa-check-circle"></i>' : '<i class="fas fa-exclamation-circle"></i>';
    toast.innerHTML = `${icon} <span>${message}</span>`;
    toastBox.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'fadeOut 0.5s forwards';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}

// 4. Hàm AJAX Add to Cart (Giữ nguyên logic cũ của bạn)
function addToCart(productId) {
    fetch('api/add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: productId, qty: 1 })
    })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showToast(data.message, 'success');
                const cartCountEl = document.getElementById('cart-count');
                if (cartCountEl) {
                    cartCountEl.innerText = data.total_items;
                    cartCountEl.classList.add('show');
                }
            } else {
                showToast(data.message, 'error');
            }
        })
        .catch(err => console.error(err));
}