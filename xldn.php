<?php

session_start(); // Bắt đầu session

require_once 'ketnoi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Truy vấn thông tin người dùng từ cơ sở dữ liệu
    $sql_select_user = "SELECT id, username, password FROM dky WHERE username = ?";
    $stmt_select_user = $conn->prepare($sql_select_user);
    $stmt_select_user->bind_param("s", $username);
    $stmt_select_user->execute();
    $result = $stmt_select_user->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Kiểm tra mật khẩu đã mã hóa
        if (password_verify($password, $row["password"])) {
            // Đăng nhập thành công, thiết lập session
            $_SESSION["loggedin"] = true;
            $_SESSION["id"] = $row["id"];
            $_SESSION["username"] = $row["username"];
            header("Location: trangchu.php"); // Chuyển hướng đến trang chủ
            exit();
        } else {
            echo "Mật khẩu không đúng.";
        }
    } else {
        echo "Tên người dùng không tồn tại.";
    }

    $stmt_select_user->close();
    $conn->close();
} else {
    // Nếu không phải là phương thức POST
    header("Location: dangnhap.php");
    exit();
}

?>