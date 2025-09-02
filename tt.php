<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán</title>
    <style>
        /* CSS tương tự file của bạn */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f8f1e4;
            margin: 0;
        }
        .checkout-container {
            background-color: #fde6c3;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
            width: 400px;
        }
        .checkout-container h2 {
            margin-top: 0;
            color: #333;
            margin-bottom: 25px;
        }
        .payment-details {
            margin-bottom: 25px;
            text-align: left;
        }
        .payment-details label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
        }
        .payment-details input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .payment-button {
            background-color: #5c7e10;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        .payment-button:hover {
            background-color: #4b660c;
        }
        .success-message {
            display: none;
            padding: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <h2>Thông tin thanh toán</h2>
        <form id="paymentForm">
            <div class="payment-details">
                <label for="fullName">Họ và tên:</label>
                <input type="text" id="fullName" name="fullName" placeholder="Nhập họ và tên của bạn" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Nhập email của bạn" required>

                <label for="address">Địa chỉ:</label>
                <input type="text" id="address" name="address" placeholder="Nhập địa chỉ giao hàng" required>

                <label for="paymentMethod">Phương thức thanh toán:</label>
                <input type="text" id="paymentMethod" value="Thanh toán khi nhận hàng" readonly>
            </div>
            
            <button type="submit" class="payment-button" id="payButton">Thanh toán</button>
        </form>

        <div class="success-message" id="successMessage">
            Thanh toán thành công!
            <p><center> <a href="trangchu.php">Về trang chủ</a></center></p>
        </div>
    </div>

    <script>
        document.getElementById('paymentForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Ngăn form gửi đi theo cách thông thường

            // Lấy dữ liệu giỏ hàng từ localStorage
            const cartItems = JSON.parse(localStorage.getItem('cart')) || [];
            
            // Lấy thông tin khách hàng từ form
            const fullName = document.getElementById('fullName').value;
            const email = document.getElementById('email').value;
            const address = document.getElementById('address').value;

            // Tạo đối tượng FormData để gửi dữ liệu
            const formData = new FormData();
            formData.append('fullName', fullName);
            formData.append('email', email);
            formData.append('address', address);
            formData.append('cart_items', JSON.stringify(cartItems));

            // Gửi dữ liệu đến file save_order.php
            fetch('luusp.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                if (data.includes("Thanh toán thành công")) {
                    // Xóa giỏ hàng trong localStorage
                    localStorage.removeItem('cart');
                    localStorage.removeItem('cartSavedTime');

                    // Ẩn nút thanh toán và hiển thị thông báo thành công
                    document.getElementById('paymentForm').style.display = 'none';
                    document.getElementById('successMessage').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Lỗi khi gửi dữ liệu:', error);
                alert('Có lỗi xảy ra, không thể xử lý thanh toán.');
            });
        });
    </script>
</body>
</html>