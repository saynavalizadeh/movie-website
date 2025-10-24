<?php
$connect = new mysqli("localhost", "root", "", "newsdb");
if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="news.css">
<body>
    <?php session_start(); ?>
                  <!-- navbar and menu -->
              <nav>
                  <ul class="navbar">
                    <li class="logo"><a href="index.php"><img src="images/mainlogo.png" alt="Logo" class="navbar-img"> Home</a></li>
                    <li>
            <a href="#">News</a>
            <ul class="submenu">
              <li><a class="submenu-item" href="movies-news.php">Movies and Series News</a></li>
              <li><a class="submenu-item" href="actors-news.php">Actors News</a></li>
            </ul>
          </li>
                    <li><a href="index.php">Top Series</a></li>
                    <li><a href="index.php">Contact</a></li>
                    <li class="right">
  <?php if(isset($_SESSION['username'])): ?>
      <a href="logout.php">logout</a>
  <?php else: ?>
      <a class="active" href="login.php">Login</a>
  <?php endif; ?>
</li>

                  </ul>
                </nav>

   
<?php
  $result = $connect->query("SELECT * FROM news WHERE category='movies' ORDER BY created_at DESC");
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              echo "<div class='news-card'>";
              if (!empty($row['image'])) {
                  echo "<img class='news-image' src='uploads/" . $row['image'] . "' alt='" . $row['title'] . "' />";
              }
              echo "<div class='news-content'>";
              echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
              echo "<p>" . nl2br(htmlspecialchars(substr($row['content'], 0, 300))) . "...</p>";
              echo "<a href='#' class='read-more'>Read more</a>";
              echo "</div></div>";
          }
      } else {
          echo "<p class='no-news'>فعلا خبری وجود ندارد.</p>";
      }
?>


    <!-- Footer -->
            <footer class="footer-box">
              <div class="footer-content">
                <a href="#home" class="footer-logo"><img class="footer-logo-img" src="images/mainlogo.png" alt="" srcset="">follow us on social media</a>
                <div class="social-icons">
                  <a href="#" aria-label="telegram" class="social-link">📘+98-9377888825</a>
                  <a href="#" aria-label="Twitter" class="social-link">🐦sayimovie</a>
                  <a href="#" aria-label="Instagram" class="social-link">📸sayimovietrend</a>
                </div>
                <p class="footer-copy">&copy; 2025 Your Website. All rights reserved.</p>
              </div>
            </footer>
</body>
</html>