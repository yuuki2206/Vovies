<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "log";

// Kết nối cơ sở dữ liệu
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['email']) && isset($_POST['password-register'])) {
        $email = $conn->real_escape_string($_POST['email']);
        $password = password_hash($conn->real_escape_string($_POST['password-register']), PASSWORD_BCRYPT);

        // Kiểm tra email đã tồn tại chưa
        $checkEmailSql = "SELECT * FROM user WHERE email = ?";
        $stmt = $conn->prepare($checkEmailSql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Nếu email đã tồn tại
        if ($result->num_rows > 0) {
            echo "Email đã được đăng ký.";
            echo '<a href="login.php"><button>Quay lại trang đăng nhập</button></a>';
        } else {
            // Đăng ký người dùng mới
            $sql = "INSERT INTO user (email, password) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $email, $password);

            if ($stmt->execute()) {
                echo "Đăng ký thành công!";
                echo '<a href="login.php"><button>Quay lại trang đăng nhập</button></a>';
            } else {
                echo "Lỗi: " . $stmt->error;
            }
        }

        $stmt->close();
    } else {
        echo "Vui lòng nhập đầy đủ thông tin!";
    }

    $conn->close();
}
?>
