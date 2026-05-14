<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "vnpt_binhthuy";

// new mysqli(...) tạo đối tượng kết nối MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// connect_error kiểm tra có lỗi kết nối không
if ($conn->connect_error) {

    // die() dừng chương trình và hiển thị lỗi
    die("Kết nối thất bại: " . $conn->connect_error);
}
