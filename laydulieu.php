<?php

require_once 'ketnoi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$hoten= trim($_POST["hoten"]);
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $email = trim($_POST["email"]);

    // Kiểm tra xem tên người dùng đã tồn tại chưa
    $sql_check_username = "SELECT id FROM dky WHERE username = ?";
    $stmt_check_username = $conn->prepare($sql_check_username);
    $stmt_check_username->bind_param("s", $username);
    $stmt_check_username->execute();
    $stmt_check_username->store_result();
 
    if ($stmt_check_username->num_rows > 0) {
        echo "Tên người dùng đã tồn tại. Vui lòng chọn tên khác.";
    } else {
        // Mã hóa mật khẩu trước khi lưu vào cơ sở dữ liệu
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Thêm người dùng mới vào cơ sở dữ liệu
        $sql_insert_user = "INSERT INTO dky (username, password, email) VALUES (?, ?, ?)";
        $stmt_insert_user = $conn->prepare($sql_insert_user);
        $stmt_insert_user->bind_param("sss", $username, $hashed_password, $email);

        if ($stmt_insert_user->execute()) {
            echo "Đăng ký thành công. <a href='dangnhap.php'>Đăng nhập ngay</a>";
        } else {
            echo "Đã có lỗi xảy ra trong quá trình đăng ký: " . $conn->error;
        }

        $stmt_insert_user->close();
    }

    $stmt_check_username->close();
    $conn->close();
} else {
    // Nếu không phải là phương thức POST
    header("Location: dangky.php");
    exit();
}

?>