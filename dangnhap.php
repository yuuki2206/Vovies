<?php
session_start(); // Bắt đầu session

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "log";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $email = $_POST['username'];
        $password = $_POST['password'];

        // Truy vấn để kiểm tra email và mật khẩu
        $sql = "SELECT * FROM user WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Nếu tìm thấy email, kiểm tra mật khẩu
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                // Đăng nhập thành công
                $_SESSION['user'] = $row['email']; // Lưu email người dùng vào session
                header('Location: index.php'); // Chuyển hướng đến trang chủ
                exit();
            } else {
                // Sai mật khẩu
                $_SESSION['error'] = "Sai mật khẩu!";
                header('Location: login.php'); // Chuyển hướng lại trang đăng nhập
                exit();
            }
        } else {
            // Email không tồn tại
            $_SESSION['error'] = "Email không tồn tại!";
            header('Location: login.php'); // Chuyển hướng lại trang đăng nhập
            exit();
        }

        $stmt->close();
    }
    $conn->close();
}
?>
