<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mareview</title>
    <link rel="icon" href="images/ico.ico" type="image/png">
    <link rel="stylesheet" href="style.css">
    <script src="/scriot.js"></script>
    <style>
        .body{
            font-family: Georgia, 'Times New Roman', Times, serif;
        }
    </style>
</head>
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
                    <li><a href="#top-series">Top Series</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li class="right">
  <?php if(isset($_SESSION['username'])): ?>
      <a href="logout.php">logout</a>
  <?php else: ?>
      <a class="active" href="login.php">Login</a>
  <?php endif; ?>
</li>

                  </ul>
                </nav>


              <!-- main section -->
              <div id="home" class="container">
          <div class="section1">
            <div class="text-and-logo">
              <img src="images/friends.jpg" alt="Logo" class="hero-logo" />
              <div class="text-content">
                <h2>More than 1000 movies and series to explore!</h2>
                <p>
                  Lorem ipsum dolor sit amet consectetur adipisicing elit. Quia exercitationem aliquam est, quos obcaecati nam hic dignissimos deleniti porro nobis modi expedita provident dolorum maiores.
                </p>
                <button class="search-btn">Search</button>
              </div>
            </div>
          </div>
        </div>


                <!-- start boxes -->
     <section class="second-section"  id="top-series">
            <article class="main-content">
         <?php
  include "db.php";

$result = $connect->query("SELECT * FROM top_series ORDER BY created_at DESC");
// if (!$result) {
//     die("SQL Error: " . $connect->error);
// }
while ($row = $result->fetch_assoc()) {
    echo "<div class='movie-box'>";
    if (!empty($row['image'])) {
        echo "<img class='movie-img' src='uploads/" . $row['image'] . "' alt='" . htmlspecialchars($row['title']) . "' />";
    }
    echo "<div class='movie-info'>";
    echo "<h3>" . htmlspecialchars($row['title']) . "</h3>";
    echo "<p class='movie-description'>" . htmlspecialchars(substr($row['description'], 0, 100)) . "...</p>";
    echo "<a href='series_detail.php?id=" . $row['id'] . "' class='btn-more'>Read More</a>";
    echo "</div></div>";
  }
?>      
        </article>
    </section>

              <!-- Message Form Section -->
            <section id="contact" class="message-form-section">
            <div class="form-container">
              <h2>Send Us a Message</h2>
              <form action="contact_process.php" method="POST" class="message-form">
                <input type="text" name="name" placeholder="Your Name" required />
                <input type="email" name="email" placeholder="Your Email" required />
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
              </form>
            </div>
          </section>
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