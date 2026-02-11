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

// Lấy id phim từ URL và kiểm tra
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Truy vấn dữ liệu phim từ bảng movie dựa trên ID
    $sql = "SELECT * FROM movie WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Kiểm tra nếu phim tồn tại
    if ($result->num_rows > 0) {
        $movie = $result->fetch_assoc();
    } else {
        echo "<h3>Không tìm thấy phim!</h3>";
        exit;
    }
    $stmt->close();
} else {
    echo "<h3>Không có ID phim!</h3>";
    exit;
}

// Đóng kết nối
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($movie['title']); ?> - Vovies</title>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="./assets/css/mainchitietphim.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Inter:100,200,300,regular,500,600,700,800,900" rel="stylesheet" />

    <!-- Liên kết đến file main.js -->
    <script src="./assets/js/main.js"></script>
</head>

<body>

    <!-- Main container -->
    <div class="container">
        <!-- Header Section -->
        <header>
            <div class="navbar">
                <a href="index.php" class="navbar-brand">
                    <img src="assets/images/logo-van-lang-5-Photoroom-Photoroom.png"alt="">
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <div class="movie-container">
            <div class="movie-details">
                <div class="movie-poster">
                    <img src="./assets/images/movies/<?php echo htmlspecialchars($movie['poster']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>">
                </div>
                <div class="movie-info">
                    <h1><?php echo htmlspecialchars($movie['title']); ?></h1>
                    <p><strong>Trạng thái:</strong> <?php echo htmlspecialchars($movie['status']); ?></p>
                    <p><strong>Đạo diễn:</strong> <?php echo htmlspecialchars($movie['director']); ?></p>
                    <p><strong>Thể loại:</strong> <?php echo htmlspecialchars($movie['genre']); ?></p>
                    <p><strong>Ngôn ngữ:</strong> <?php echo htmlspecialchars($movie['language']); ?></p>
                    <p><strong>Lượt xem:</strong> <?php echo htmlspecialchars($movie['views']); ?></p>
                    <div class="rating">
                        <p><strong>Đánh giá phim:</strong> <?php echo htmlspecialchars($movie['rating']); ?> / 10</p>
                    </div>
                    <!-- Hiển thị Nội dung phim -->
                    <p><strong>Nội dung:</strong></p>
                    <p><?php echo nl2br(htmlspecialchars($movie['description'])); ?></p>

                    <!-- Nút bấm để hiện trailer -->
                    <div class="buttons">
                        <a href="javascript:void(0);" class="watch-btn" id="watchBtn">Xem phim</a>
                    </div>

                    <!-- Trailer Section (ban đầu ẩn đi) -->
                    <div id="trailer-container" style="display: none; margin-top: 20px;">
                        <iframe width="100%" height="400" src="<?php echo htmlspecialchars($movie['trailer_link']); ?>" 
                            title="YouTube video player" frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
