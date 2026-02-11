<?php
// Kết nối cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "log";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thêm phim mới
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_movie'])) {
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

    if (move_uploaded_file($_FILES['poster']['tmp_name'], $target_file)) {
        $sql = "INSERT INTO movie (title, status, director, country, duration, language, genre, views, description, trailer_link, poster)
                VALUES ('$title', '$status', '$director', '$country', $duration, '$language', '$genre', '$views','$description', '$trailer_link', '$poster')";

        if ($conn->query($sql) === TRUE) {
            echo "Thêm phim thành công!";
        } else {
            echo "Lỗi: " . $conn->error;
        }
    } else {
        echo "Lỗi upload poster!";
    }
}

// Sửa phim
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

    if ($poster) {
        move_uploaded_file($_FILES['poster']['tmp_name'], $target_file);
        $poster_sql = ", poster='$poster'";
    } else {
        $poster_sql = "";
    }

    $sql = "UPDATE movie SET title='$title', status='$status', director='$director', country='$country', duration=$duration, language='$language', genre='$genre', views='$views', description='$description', trailer_link='$trailer_link' $poster_sql WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Cập nhật thành công!";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}

// Xóa phim
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql = "DELETE FROM movie WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Xóa phim thành công!";
    } else {
        echo "Lỗi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Phim</title>
    <link rel="stylesheet" href="./assets/css/mainthemphim.css">
</head>
<body>
    <div class="container">
        <h1>Thêm Phim Mới</h1>
        <form action="add_movie.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id">
            <label>Tên phim:</label>
            <input type="text" name="title" required><br>

            <label>Trạng thái:</label>
            <input type="text" name="status"><br>

            <label>Đạo diễn:</label>
            <input type="text" name="director"><br>

            <label>Quốc gia:</label>
            <input type="text" name="country"><br>

            <label>Thời lượng (phút):</label>
            <input type="number" name="duration" min="1"><br>

            <label>Ngôn ngữ:</label>
            <input type="text" name="language"><br>

            <label>Thể loại:</label>
            <input type="text" name="genre"><br>

            <label>Lượt xem:</label>
            <input type="text" name="views"><br>

            <label>Nội dung:</label>
            <textarea name="description" rows="5"></textarea><br>

            <label>Link trailer:</label>
            <input type="text" name="trailer_link"><br>

            <label>Poster:</label>
            <input type="file" name="poster" accept="image/*"><br><br>

            <button type="submit" name="add_movie">Thêm Phim</button>
        </form>

        <h2>Danh sách phim</h2>
        <table border="1">
            <tr>
                <th>Tên phim</th>
                <th>Trạng thái</th>
                <th>Đạo diễn</th>
                <th>Hành động</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM movie");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['title']}</td>
                        <td>{$row['status']}</td>
                        <td>{$row['director']}</td>
                        <td>
                            <a href='edit_movie.php?id={$row['id']}'>Sửa</a> |
                            <a href='add_movie.php?delete_id={$row['id']}'>Xóa</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
