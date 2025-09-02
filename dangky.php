<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký</title>
    <style>
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
          background-color: #f8f1e4;
          padding: 20px;
        }

        form {
          background: #fde6c3;
          max-width: 400px;
          margin: 20px auto;
          padding: 20px;
          border-radius: 10px;
          box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h3 {
          margin-bottom: 15px;
          text-align: center;
          color: #333; 
        }

        label {
          display: block;
          margin-bottom: 5px;
          font-weight: bold;
          color: #555;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"] { /* Thêm kiểu dáng cho input type email */
          width: 100%;
          padding: 8px 10px;
          margin-bottom: 15px;
          border: 1px solid #ccc;
          border-radius: 10px;
        }

        input[type="submit"],
        input[type="reset"] {
          width: 48%;
          padding: 10px;
          margin-top: 10px;
          border: none;
          border-radius: 10px;
          background-color: #FA8072;
          color: white;
          cursor: pointer;
          font-weight: bold;
        }

        input[type="reset"] {
          background-color: #f44336; /* Đổi màu nút reset cho khác biệt */
        }

        input[type="submit"]:hover,
        input[type="reset"]:hover {
          opacity: 0.9;
        }
    </style>
</head>
<body>
    <h3><center>ĐĂNG KÝ TÀI KHOẢN</center></h3>
     <form action="laydulieu.php" method="post" onsubmit="return validateForm()">
	    <div>
            <label for="hoten">Họ tên:</label>
            <input type="text" id="hoten" name="hoten" placeholder="Nhập đầy đủ họ tên" required>
        </div>
     
        <div>
            <label for="username">Tên đăng nhập:</label>
            <input type="text" id="username" name="username" placeholder="Tên dang nhap không duoc de trong " required>
        </div>
            <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email"placeholder="Nhập đầy đu email" required>
        </div>
        <div>
            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" placeholder="Mat khau không duoc de trong và tối thiểu 8 ký tự" required>
        </div>
 
   
        <div>
            <input type="submit" value="Đăng ký">
            <input type="reset" value="Nhập lại">
        </div>
    </form>
    <p><center>Đã có tài khoản? <a href="dangnhap.php">Đăng nhập</a></center></p>

    <script>
        function validateForm() {
            var hoten = document.getElementById("hoten").value;
            var username = document.getElementById("username").value;
            var email = document.getElementById("email").value;
            var password = document.getElementById("password").value;

            // Check if full name is empty
            if (hoten.trim() == "") {
                alert("Họ tên không được để trống.");
                return false;
            }

            // Check if username is empty
            if (username.trim() == "") {
                alert("Tên đăng nhập không được để trống.");
                return false;
            }

            // Check if email contains '@'
            if (email.indexOf("@") == -1) {
                alert("Email phải chứa ký tự '@'.");
                return false;
            }

            // Check if password is at least 8 characters long
            if (password.length < 8) {
                alert("Mật khẩu phải có tối thiểu 8 ký tự.");
                return false;
            }

            return true; // If all checks pass, allow form submission
        }
    </script>
</body>
</html>