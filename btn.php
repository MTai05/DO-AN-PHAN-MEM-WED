// Logic cho trang index.html
const buyNowButton = document.getElementById('buyNowButton');
if (buyNowButton) {
    buyNowButton.addEventListener('click', () => {
        // Chuyển hướng đến trang thanh toán
        window.location.href = 'tt.php';
    });
}

// Logic cho trang checkout.html
const payButton = document.getElementById('payButton');
const successMessage = document.getElementById('successMessage');

if (payButton && successMessage) {
    payButton.addEventListener('click', () => {
        // Bạn có thể thêm logic xác thực form ở đây trước khi hiển thị thông báo
        // Ví dụ: kiểm tra xem các trường input có rỗng không.

        // Hiển thị thông báo thành công
        successMessage.style.display = 'block';

        // Tùy chọn: Vô hiệu hóa nút thanh toán sau khi thanh toán thành công
        payButton.disabled = true;
        payButton.textContent = 'Đã thanh toán';
        payButton.style.backgroundColor = '#6c757d'; // Màu xám
    });
}