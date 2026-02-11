'use strict';

document.addEventListener('DOMContentLoaded', function () {
  // Chức năng Navbar và các phần tử khác
  const header = document.querySelector('header');
  const nav = document.querySelector('nav');
  const navbarMenuBtn = document.querySelector('.navbar-menu-btn');
  const navbarForm = document.querySelector('.navbar-form');
  const navbarFormCloseBtn = document.querySelector('.navbar-form-close');
  const navbarSearchBtn = document.querySelector('.navbar-search-btn');
  const genreDropdown = document.getElementById("genreDropdown");
  const logo = document.getElementById('logo');
  const trailerContainer = document.getElementById('trailer-container');
  const watchBtn = document.querySelector('.watch-btn');

  // Chức năng chuyển đổi menu Navbar
  if (navbarMenuBtn) {
    navbarMenuBtn.addEventListener('click', function () {
      header?.classList.toggle('active');
      nav?.classList.toggle('active');
      navbarMenuBtn?.classList.toggle('active');
    });
  }

  // Chức năng tìm kiếm Navbar
  if (navbarSearchBtn && navbarFormCloseBtn) {
    const toggleSearchBar = () => navbarForm?.classList.toggle('active');
    navbarSearchBtn.addEventListener('click', toggleSearchBar);
    navbarFormCloseBtn.addEventListener('click', toggleSearchBar);
  }

  // Chức năng cuộn trang khi người dùng chọn thể loại
  if (genreDropdown) {
    genreDropdown.addEventListener("change", function () {
      const selectedValue = this.value;
      if (selectedValue && selectedValue !== "all genres") {
        const targetElement = document.getElementById(selectedValue);
        if (targetElement) {
          targetElement.scrollIntoView({ behavior: "smooth", block: "start" });
          targetElement.style.display = "block";
        }
      }
    });
  }

  // Chức năng tải lại trang khi nhấn vào logo
  if (logo) {
    logo.addEventListener('click', function () {
      console.log('Logo clicked!');
      location.reload();
    });
  }

  // Cuộn lên đầu khi tải trang
  window.scrollTo({ top: 0, behavior: "smooth" });

  // Chức năng hiển thị trailer khi nhấn nút "Xem phim"
  if (watchBtn && trailerContainer) {
    // Kiểm tra xem trailer container có hiển thị không khi tải trang
    console.log('Trailer container:', trailerContainer);
    console.log('Watch button:', watchBtn);

    // Đảm bảo trailer ban đầu ẩn
    trailerContainer.style.display = 'none';

    // Sự kiện click vào nút "Xem phim"
    watchBtn.addEventListener('click', function () {
      // Kiểm tra và thay đổi trạng thái hiển thị trailer
      if (trailerContainer.style.display === 'none' || trailerContainer.style.display === '') {
        trailerContainer.style.display = 'block';
        watchBtn.textContent = 'Ẩn Trailer'; // Đổi văn bản nút
      } else {
        trailerContainer.style.display = 'none';
        watchBtn.textContent = 'Xem phim'; // Đổi văn bản nút
      }
    });
  }
});
