<?php
// Kết nối cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "log"; //Sửa name databasen

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Lấy thông tin phim dựa trên ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM movie WHERE id=$id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $movie = $result->fetch_assoc();
    } else {
        echo "Không tìm thấy phim!";
        exit;
    }
}

// Cập nhật thông tin phim
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_movie'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $status = $_POST['status'];
    $director = $_POST['director'];
    $country = $_POST['country'];
    $duration = (int)$_POST['duration'];
    $language = $_POST['language'];
    $genre = $_POST['genre'];
    $views = $_POST['views'];
    $description = $_POST['description'];
    $trailer_link = $_POST['trailer_link'];

    $poster = $_FILES['poster']['name'];
    $target_dir = "assets/images/movies/";
    $target_file = $target_dir . basename($poster);

    if (!empty($poster) && move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
        $poster_sql = ", poster='$poster'";
    } else {
        $poster_sql = "";
    }

    $sql = "UPDATE movie SET title='$title', status='$status', director='$director', country='$country', duration=$duration, 
            language='$language', genre='$genre', views='$views', description='$description', trailer_link='$trailer_link' $poster_sql WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Cập nhật thành công!";
        header("Location: add_movie.php"); // Chuyển hướng về trang danh sách phim
        exit;
    } else {
        echo "Lỗi: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Phim</title>
    <link rel="stylesheet" href="./assets/css/mainthemphim.css">
</head>
<body>
    <div class="container">
        <h1>Sửa Phim</h1>
        <form action="edit_movie.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $movie['id'] ?>">
            
            <label>Tên phim:</label>
            <input type="text" name="title" value="<?= $movie['title'] ?>" required><br>

            <label>Trạng thái:</label>
            <input type="text" name="status" value="<?= $movie['status'] ?>"><br>

            <label>Đạo diễn:</label>
            <input type="text" name="director" value="<?= $movie['director'] ?>"><br>

            <label>Quốc gia:</label>
            <input type="text" name="country" value="<?= $movie['country'] ?>"><br>

            <label>Thời lượng (phút):</label>
            <input type="number" name="duration" min="1" value="<?= $movie['duration'] ?>"><br>

            <label>Ngôn ngữ:</label>
            <input type="text" name="language" value="<?= $movie['language'] ?>"><br>

            <label>Thể loại:</label>
            <input type="text" name="genre" value="<?= $movie['genre'] ?>"><br>

            <label>Lượt xem:</label>
            <input type="text" name="views" value="<?= $movie['views'] ?>"><br>

            <label>Nội dung:</label>
            <textarea name="description" rows="5"><?= $movie['description'] ?></textarea><br>

            <label>Link trailer:</label>
            <input type="text" name="trailer_link" value="<?= $movie['trailer_link'] ?>"><br>

            <label>Poster hiện tại:</label><br>
            <img src="assets/images/movies/<?= $movie['poster'] ?>" alt="Poster" width="100"><br><br>

            <label>Poster mới (nếu có):</label>
            <input type="file" name="poster" accept="image/*"><br><br>

            <button type="submit" name="edit_movie">Cập Nhật Phim</button>
        </form>
    </div>
</body>
</html>
