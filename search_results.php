<?php
// Kết nối với cơ sở dữ liệu
$conn = new mysqli("localhost", "root", "", "log");
if ($conn->connect_error) {
    throw new Exception("Kết nối thất bại: " . $conn->connect_error);
}

// Kiểm tra xem có từ khóa tìm kiếm hay không
$searchQuery = isset($_GET['q']) ? $_GET['q'] : '';

// Hàm để lấy phim theo từ khóa
function getMoviesBySearch($searchQuery) {
    global $conn;
    $searchQuery = "%" . $searchQuery . "%"; // Dùng '%' để tìm kiếm chứa từ khóa
    $SQL = "SELECT * FROM movie WHERE title LIKE ? OR genre LIKE ?";
    $stmt = $conn->prepare($SQL);
    $stmt->bind_param("ss", $searchQuery, $searchQuery);
    $stmt->execute();
    $result = $stmt->get_result();
    $movies = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $movies[] = $row;
        }
    }
    return $movies;
}

// Lấy kết quả tìm kiếm
$movies = getMoviesBySearch($searchQuery);
?>
      <nav class="">
        <ul class="navbar-nav">
          <li class="logo-and-reset">
            <img src="./assets/images/logo-van-lang-5-Photoroom-Photoroom.png" alt="Logo" style="max-width: 150px; height: auto;" id="logo">

          </li>
          <li><a href="index.php" class="navbar-brand">HOME</a></li>
          <li><a href="#category" class="navbar-link">Category</a></li>
        </ul>
      </nav>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kết quả tìm kiếm</title>
  <link rel="stylesheet" href="path/to/your/maintimkiem.css"> <!-- Liên kết CSS -->
  <link rel="stylesheet" href="./assets/css/main.css">
  <link rel="stylesheet" href="./assets/css/media_query.css">
</head>
<body>

  <div class="movies-grid">
    <?php if (!empty($movies)): ?>
      <?php foreach ($movies as $row): ?>
        <div class="movie-card">
          <a href="chitiet_phim.php?id=<?php echo urlencode($row['id']); ?>" class="card-link">
            <div class="card-head">
              <img src="./assets/images/movies/<?php echo htmlspecialchars($row['poster']); ?>" alt="" class="card-img">
              <div class="card-overlay">
                <div class="bookmark">
                  <ion-icon name="bookmark-outline"></ion-icon>
                </div>
                <div class="rating">
                  <ion-icon name="star-outline"></ion-icon>
                  <span><?php echo htmlspecialchars($row['rating']); ?></span>
                </div>
                <div class="play">
                  <ion-icon name="play-circle-outline"></ion-icon>
                </div>
              </div>
            </div>
            <div class="card-body">
              <h3 class="card-title" style="text-align:left"><span><?php echo htmlspecialchars($row['title']); ?></span></h3>
              <div class="card-info">
                <h4 class="genre" style="text-align:left"><span><?php echo htmlspecialchars($row['genre']); ?></span></h4>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="no-results">
        <p>Không có kết quả phù hợp cho từ khóa "<?php echo htmlspecialchars($searchQuery); ?>"</p>
      </div>
    <?php endif; ?>
  </div>

  <footer>

<!-- Phần chứa nội dung của footer -->
<div class="footer-content">

  <!-- Phần thông tin về thương hiệu (logo và slogan) -->
  <div class="footer-brand">
    <!-- Logo của thương hiệu -->
    <img src="./assets/images/logo van lang.png" alt="" class="footer-logo">
    <!-- Slogan của thương hiệu -->
    <p class="slogan">Movies & TV Shows, Online cinema, Movie database HTML Template.</p>

    <!-- Liên kết đến các mạng xã hội -->
    <div class="social-link">

      <!-- Liên kết Facebook -->
      <a href="#">
        <ion-icon name="logo-facebook"></ion-icon>
      </a>
      <!-- Liên kết Twitter -->
      <a href="#">
        <ion-icon name="logo-twitter"></ion-icon>
      </a>
      <!-- Liên kết Instagram -->
      <a href="#">
        <ion-icon name="logo-instagram"></ion-icon>
      </a>
      <!-- Liên kết TikTok -->
      <a href="#">
        <ion-icon name="logo-tiktok"></ion-icon>
      </a>
      <!-- Liên kết YouTube -->
      <a href="#">
        <ion-icon name="logo-youtube"></ion-icon>
      </a>

    </div>
  </div>

  <!-- Phần liên kết các mục thông tin (liên kết trang web) -->
  <div class="footer-links">
    <ul>
      <!-- Tiêu đề phần Vovies -->
      <h4 class="link-heading">Vovies</h4>
    </ul>




  </div>

</div>

<!-- Phần bản quyền và các liên kết pháp lý -->
<div class="footer-copyright">

  <!-- Phần thông tin bản quyền -->
  <div class="copyright">
    <p>&copy; 2024 Vovies</p>
  </div>




</div>

</footer>

</div>

<!--
- custom js link
-->
<script src="./assets/js/main.js"></script>

<!--
- ionicon link (Để sử dụng biểu tượng Ionicons)
-->
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body> 
</body>
</html>
