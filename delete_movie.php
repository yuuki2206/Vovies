<?php
// Kết nối cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "log"; // sửa database name

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Kiểm tra nếu có id được truyền qua URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Lấy đường dẫn poster để xóa file
    $sql = "SELECT poster FROM movie WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $movie = $result->fetch_assoc();
        $posterPath = "./assets/images/movies/" . $movie['poster'];

        // Thực hiện xóa phim trong cơ sở dữ liệu
        $deleteSql = "DELETE FROM movie WHERE id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $id);

        if ($deleteStmt->execute()) {
            // Xóa file poster nếu tồn tại
            if (file_exists($posterPath)) {
                unlink($posterPath);
            }
            echo "<script>alert('Xóa phim thành công!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Xóa phim thất bại!'); window.location.href='index.php';</script>";
        }

        $deleteStmt->close();
    } else {
        echo "<script>alert('Phim không tồn tại!'); window.location.href='index.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Không có ID phim!'); window.location.href='index.php';</script>";
}

// Đóng kết nối
$conn->close();
?>
