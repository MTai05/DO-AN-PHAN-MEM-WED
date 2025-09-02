<?php

$host = "localhost"; // Địa chỉ máy chủ MySQL
$username = "root";  // Tên người dùng MySQL (mặc định)
$password = "";      // Mật khẩu MySQL (mặc định thường là rỗng)
$database = "phukien_dienthoai"; // Tên cơ sở dữ liệu bạn muốn tạo

$conn = new mysqli($host, $username, $password, $database);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối cơ sở dữ liệu thất bại: " . $conn->connect_error);
}

// Thiết lập charset UTF-8 để hỗ trợ tiếng Việt
$conn->set_charset("utf8");

?>