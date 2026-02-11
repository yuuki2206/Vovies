<?php
session_start(); // Bắt đầu session
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="assets/images/logo van lang.png" type="image/png">
  <title>Vovies</title>

  <!-- Custom CSS Links -->
  <link rel="stylesheet" href="./assets/css/main.css">
  <link rel="stylesheet" href="./assets/css/media_query.css">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css?family=Inter:100,200,300,regular,500,600,700,800,900" rel="stylesheet" />
</head>

<body>

  <div class="container">

    <!-- HEADER SECTION -->
    <header>
      <div class="navbar">
        <button class="navbar-menu-btn">
          <span class="one"></span>
          <span class="two"></span>
          <span class="three"></span>
        </button>

        <a href="#" class="navbar-brand">
          <img src="assets/images/logo-van-lang-5-Photoroom-Photoroom.png" alt="">
        </a>
        <nav>
          <ul class="navbar-nav">
            <li><a href="#HànhĐộng" class="navbar-link">Hành Động</a></li>
            <li><a href="#HoạtHình" class="navbar-link">Hoạt Hình</a></li>
            <li><a href="#HàiHước" class="navbar-link">Hài Hước</a></li>
            <li><a href="#KinhDị" class="navbar-link">Kinh Dị</a></li>
            <li> <a href="#category" class="navbar-link">Category</a> </li>
          </ul>
        </nav>

        <div class="navbar-actions">
          <form action="search_results.php" method="GET" class="navbar-form">
            <input type="text" name="q" placeholder="Tìm kiếm" class="navbar-form-search">
            <button type="submit" class="navbar-form-btn">
              <ion-icon name="search-outline"></ion-icon>
            </button>
            <button class="navbar-form-close">
              <ion-icon name="close-circle-outline"></ion-icon>
            </button>
          </form>

          <button class="navbar-search-btn">
            <ion-icon name="search-outline"></ion-icon>
          </button>

          <?php
          // Kiểm tra nếu người dùng đã đăng nhập
          if (isset($_SESSION['user'])) {
            // Nếu đã đăng nhập, hiển thị nút Đăng xuất
            echo '<a href="logout.php" class="navbar-signin">Đăng xuất</a>';
          } else {
            // Nếu chưa đăng nhập, hiển thị nút Đăng nhập
            echo '<a href="login.php" class="navbar-signin">Đăng nhập</a>';
          }
          ?>
        </div>
      </div>
    </header>
  </div>

</body>
</html>



    <!-- MAIN SECTION -->
    <main>

      <!-- BANNER SECTION -->
      <div class="slider">
        <div class="list">
          <div class="item active">
            <video src="assets/images/hanhdong/y2mate.com - Official Trailer Lồng Tiếng TRANSFORMERS ONE  KHỞI CHIẾU 20092024_1080p.mp4" autoplay muted loop></video>
            <div class="content">
              <p>Design</p>
              <h2>Vovies</h2>
              <p>
                Chào mừng bạn đến với trang web của chúng tôi 
              </p>

            </div>
          </div>
        </div>
      </div>

      <!-- MOVIES SECTION -->
      <section class="movies">
        <div class="filter-bar">
          <div class="filter-dropdowns">

              <option value="biography">Nổi bật</option>
            </select>

          </div>


        </div>

        <?php
        // Kết nối với cơ sở dữ liệu
        $conn = new mysqli("localhost", "root", "", "log");
        if ($conn->connect_error) {
            throw new Exception("Kết nối thất bại: " . $conn->connect_error);
        }

        // Hàm để lấy dữ liệu phim theo thể loại
        function getMoviesByGenre($genre) {
            global $conn;
            $SQL = "SELECT * FROM movie WHERE genre = ?";
            $stmt = $conn->prepare($SQL);
            $stmt->bind_param("s", $genre);
            $stmt->execute();
            $result = $stmt->get_result();
            $rows = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                }
            }
            return $rows;
        }

        // Lấy tất cả các thể loại
        $allMovies = getMoviesByGenre('Nổi Bật');
        $actionMovies = getMoviesByGenre('Hành Động');
        $adventureMovies = getMoviesByGenre('Hoạt Hình');
        $comedyMovies = getMoviesByGenre('Hài Hước');
        $horrorMovies = getMoviesByGenre('Kinh Dị');
        ?>

        <!-- MOVIE CARDS -->
        <div class="movies-grid">
          <?php if (!empty($allMovies)): ?>
            <?php foreach($allMovies as $row): ?>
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
                    <h3 class="card-title"><span><?php echo htmlspecialchars($row['title']); ?></span></h3>
                    <h4 class="genre"><span><?php echo htmlspecialchars($row['genre']); ?></span></h4>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="3">Không có dữ liệu</td>
            </tr>
          <?php endif; ?>
        </div>

<!-- CÁC MỤC THEO THỂ LOẠI -->
<?php 
  $genres = ['Hành Động', 'Hoạt Hình', 'Hài Hước', 'Kinh Dị'];
  foreach ($genres as $genre): 
    $movies = getMoviesByGenre($genre);
?>
<div id="<?php echo str_replace(' ', '', $genre); ?>" class="filter-bar">
  <div class="filter-dropdowns" >
    <div class="target-element"><?php echo $genre; ?></div>
  </div>
</div>

<div class="movies-grid">

  <?php if (!empty($movies)): ?>
    <?php foreach ($movies as $row): ?><!-- Tạo thẻ (card) cho từng phim -->
      <div class="movie-card"> <!-- Link tới trang chi tiết phim (chitiet_phim.php) với ID của phim được truyền qua URL -->
        <a href="chitiet_phim.php?id=<?php echo urlencode($row['id']); ?>" class="card-link">
          <div class="card-head"> <!-- Hiển thị ảnh của phim -->
            <img src="./assets/images/movies/<?php echo htmlspecialchars($row['poster']); ?>" alt="" class="card-img"> <!-- Lớp phủ (overlay) hiển thị khi di chuột vào thẻ -->
            <div class="card-overlay"><!-- Icon đánh dấu bookmark -->
              <div class="bookmark"><ion-icon name="bookmark-outline"></ion-icon></div>
              <div class="rating"><ion-icon name="star-outline"></ion-icon><span><?php echo htmlspecialchars($row['rating']); ?></span></div><!-- Xếp hạng của phim với icon ngôi sao -->
              <div class="play"><ion-icon name="play-circle-outline"></ion-icon></div><!-- Icon nút play (để gợi ý người dùng có thể nhấn để xem) -->
            </div>
          </div>
          <div class="card-body"><!-- Phần thân của thẻ (chứa tiêu đề và thể loại) -->
            <h3 class="card-title"><span><?php echo htmlspecialchars($row['title']); ?></span></h3>
            <h4 class="genre"><span><?php echo htmlspecialchars($row['genre']); ?></span></h4>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Không có phim thuộc thể loại này.</p>
  <?php endif; ?>
</div>
<?php endforeach; ?>


      </section>

    </main>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/ionicons@5.4.0/dist/ionicons.js"></script>
</body>

</html>

<footer>

<div class="footer-content">
  <div class="footer-brand">
    <img src="./assets/images/logo van lang.png" alt="" class="footer-logo">
    <p class="slogan">Movies & TV Shows, Online cinema .</p>
    </div>
  </div>
  <div class="footer-links">
    <ul>
      <h4 class="link-heading">Vovies</h4>
    </ul>
  </div>

</div>

<div class="footer-copyright">
  <div class="copyright">
    <p>&copy; 2024 Vovies</p>
  </div>
</div>

</footer>
</div>

<script src="./assets/js/main.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>
