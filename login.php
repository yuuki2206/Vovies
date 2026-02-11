<?php
$host = "localhost"; 
$dbname = "log";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập & Đăng Ký</title>
    <link rel="stylesheet" href="./assets/css/login.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-box login">
                <h2>ĐĂNG NHẬP</h2>
                <form method="POST" action="dangnhap.php">
                    <label for="username">Tên đăng nhập hoặc Email *</label>
                    <input type="text" id="username" name="username" required>
                
                    <label for="password">Mật khẩu *</label>
                    <input type="password" id="password" name="password" required>
                
                    <button type="submit" class="btn">ĐĂNG NHẬP</button>
                </form>
            </div>

            <div class="form-box register">
                <h2>ĐĂNG KÝ</h2>
                <form method="POST" action="dangky.php">
                    <label for="email">Địa chỉ email *</label>
                    <input type="email" id="email" name="email" required>
                
                    <label for="password-register">Mật khẩu *</label>
                    <input type="password" id="password-register" name="password-register" required>
                
                    <button type="submit" class="btn">ĐĂNG KÝ</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>