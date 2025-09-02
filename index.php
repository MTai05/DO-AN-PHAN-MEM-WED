<?php
session_start();

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: dangnhap.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trang chủ</title>
		<style>
	body {
    font-family: sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
    color: #333;
}

header {
    background-color: #007bff;
    color: white;
    padding: 20px;
    text-align: center;
}

header h1 {
    margin-bottom: 5px;
}

main {
    padding: 20px;
}

.service-category {
    background-color: white;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);

}

.service-category h2 {
     color: #007bff;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
    margin-bottom: 15px;
    transition: color 0.3s ease-in-out;

}

.service-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.service-item {
    border: 1px solid #ddd;
    padding: 15px;
    border-radius: 6px;
}

.service-item h3 {
    color: #0056b3;
    margin-top: 0;
	  transition: color 0.3s ease-in-out;
}

.service-item ul {
    padding-left: 20px;
    margin-top: 5px;
    list-style-type: disc;
}

footer {
    text-align: center;
    padding: 10px;
    background-color: #ffffff;
    color: black;
    position: fixed;
    bottom: 0;
    width: 100%;
}


.service-category h2:hover {
    color: #DD0000; 
}



.service-item h3:hover {
    color: #66FFFF;
}
.main-nav {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    text-align: center;
}

.main-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: inline-block; /* Để ul nằm trên một dòng nếu cần */
}

.main-nav li {
    display: inline;
    margin: 0 15px;
}

.main-nav a {
    color: white;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease-in-out;
}

.main-nav a:hover {
    color: #DD0000;
}

	</style>
</head>
<body>
    <h2>Chào mừng, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
    <p>Bạn đã đăng nhập thành công.</p>
	<section id="compute"  class="service-category">
            <h2>Tính Toán (Compute)</h2>
            <div class="service-list">
                <div class="service-item">
                    <h3>Amazon EC2</h3>
                    <p>Dịch vụ máy chủ ảo có khả năng thay đổi kích thước trong đám mây.</p>
                    <ul>
					     <li>Kiểm soát hoàn toàn (Full Control): Bạn có quyền quản trị cấp cao (root hoặc administrator) đối với các Instance của mình, cho phép tùy chỉnh hệ điều hành, cài đặt phần mềm và cấu hình môi trường theo nhu cầu.</li>
                         General Purpose: Cân bằng giữa tài nguyên tính toán, bộ nhớ và mạng, phù hợp cho nhiều loại khối lượng công việc.
                         <li>Compute Optimized: Tối ưu hóa cho các tác vụ đòi hỏi nhiều sức mạnh xử lý, như máy chủ ứng dụng hiệu suất cao, máy chủ game và điện toán hiệu năng cao (HPC).</li>
                        <li>Memory Optimized: Được thiết kế để cung cấp hiệu suất nhanh chóng cho các khối lượng công việc xử lý bộ dữ liệu lớn trong bộ nhớ, bao gồm cơ sở dữ liệu quan hệ và NoSQL trong bộ nhớ, phân tích dữ liệu lớn và xử lý đồ họa trong bộ nhớ.</li>
                        <li>Accelerated Computing: Sử dụng bộ xử lý đồng xử lý phần cứng hoặc bộ tăng tốc (GPU, FPGA) để thực hiện các chức năng, chẳng hạn như tính toán dấu phẩy động, xử lý đồ họa hoặc phân tích dữ liệu, hiệu quả hơn so với phần mềm chạy trên CPU.</li>
                        <li>Storage Optimized: Được thiết kế cho các khối lượng công việc đòi hỏi quyền truy cập tuần tự và ngẫu nhiên cao vào bộ dữ liệu rất lớn trên bộ nhớ cục bộ, bao gồm cơ sở dữ liệu NoSQL, kho dữ liệu và xử lý dữ liệu lớn.</li>
                        <li>Cung cấp nhiều loại instance với cấu hình khác nhau.</li>
                        <li>Linh hoạt trong việc lựa chọn hệ điều hành.</li>
                        <li>Khả năng mở rộng dễ dàng.</li>
                    </ul>
                </div>
                
                <div class="service-item">
                    <h3>Amazon ECS</h3>
                    <p>Dịch vụ điều phối container có khả năng mở rộng cao.</p>
                    <ul>
					    <li>Cluster: Một nhóm logic các EC2 instances hoặc các tài nguyên Fargate mà bạn có thể chạy các tác vụ (tasks) của mình.</li>
                        <li>Task Definition: Một bản kê khai mô tả một hoặc nhiều container (lên đến 10) được triển khai cùng nhau trên một hoặc nhiều EC2 instances hoặc trên AWS Fargate.</li>
                        <li>Task: Một phiên bản đang chạy của một Task Definition.</li>
                        <li>Service: Định nghĩa số lượng Task đồng thời mà bạn muốn chạy và duy trì trong cluster của mình. ECS sẽ tự động khởi động lại các Task bị lỗi để duy trì số lượng mong muốn.</li>
                        <li>Container Instance: Một EC2 instance đã được định cấu hình để chạy các container Docker và được quản lý bởi ECS Agent.</li>
                        <li>ECS Agent: Phần mềm chạy trên mỗi Container Instance trong cluster của bạn, cho phép các instance kết nối với cluster của bạn.</li>
                        <li>Tích hợp sâu với hệ sinh thái AWS: ECS tích hợp chặt chẽ với các dịch vụ AWS khác như VPC, ELB, IAM, CloudWatch, và ECR, cung cấp một giải pháp toàn diện cho việc chạy các ứng dụng container hóa.</li>
                        <li>Lựa chọn linh hoạt về cơ sở hạ tầng: Bạn có thể chọn chạy các container của mình trên EC2 instances do bạn quản lý hoặc sử dụng AWS Fargate để có trải nghiệm serverless.</li>
                        <li>Hỗ trợ Docker containers.</li>
                        <li>Quản lý và mở rộng ứng dụng container dễ dàng.</li>
                        <li>Tích hợp với các dịch vụ AWS khác.</li>
                    </ul>
                </div>
                </div>
        </section>
    <p><a href="dangxuat.php">Đăng xuất</a></p>

</body>
</html>