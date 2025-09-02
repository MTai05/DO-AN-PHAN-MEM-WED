<?php
// Bắt đầu session và yêu cầu file kết nối database
session_start();
require_once 'ketnoisp.php';

// Kiểm tra xem dữ liệu đã được gửi từ form chưa
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Lấy dữ liệu từ form thanh toán
    $customer_name = $conn->real_escape_string($_POST['fullName']);
    $customer_email = $conn->real_escape_string($_POST['email']);
    $customer_address = $conn->real_escape_string($_POST['address']);
    $cart_data = json_decode($_POST['cart_items'], true);

    // Kiểm tra xem giỏ hàng có rỗng không
    if (empty($cart_data)) {
        die("Giỏ hàng rỗng, không thể đặt hàng.");
    }

    // Tính tổng tiền
    $total_price = 0;
    foreach ($cart_data as $item) {
        // Lấy giá trị số từ chuỗi giá (ví dụ: "100.000 ₫")
        $price = intval(preg_replace('/[^0-9]/', '', $item['price']));
        $total_price += $price;
    }

    // Bắt đầu một transaction để đảm bảo cả hai bảng đều được cập nhật
    $conn->begin_transaction();
    $success = true;

    try {
        // Chèn thông tin đơn hàng vào bảng `orders`
        $sql_order = "INSERT INTO orders (order_date, total_price, customer_name, customer_email, customer_address) VALUES (NOW(), ?, ?, ?, ?)";
        $stmt_order = $conn->prepare($sql_order);
        $stmt_order->bind_param("isss", $total_price, $customer_name, $customer_email, $customer_address);
        if (!$stmt_order->execute()) {
            throw new Exception("Lỗi khi lưu đơn hàng: " . $stmt_order->error);
        }

        // Lấy ID của đơn hàng vừa được tạo
        $order_id = $conn->insert_id;
        $stmt_order->close();

        // Chèn từng sản phẩm vào bảng `order_items`
        $sql_item = "INSERT INTO order_items (order_id, product_title, product_price, product_image) VALUES (?, ?, ?, ?)";
        $stmt_item = $conn->prepare($sql_item);

        foreach ($cart_data as $item) {
            $price = intval(preg_replace('/[^0-9]/', '', $item['price']));
            $stmt_item->bind_param("isis", $order_id, $item['title'], $price, $item['image']);
            if (!$stmt_item->execute()) {
                throw new Exception("Lỗi khi lưu chi tiết sản phẩm: " . $stmt_item->error);
            }
        }
        $stmt_item->close();

        // Nếu tất cả các lệnh đều thành công, commit transaction
        $conn->commit();
        echo "Thanh toán thành công! Đơn hàng của bạn đã được lưu.";
    } catch (Exception $e) {
        // Nếu có lỗi, rollback transaction và hiển thị lỗi
        $conn->rollback();
        echo "Lỗi khi xử lý thanh toán: " . $e->getMessage();
    }

} else {
    echo "Yêu cầu không hợp lệ.";
}

$conn->close();
?>