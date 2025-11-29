<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - iPortfolio Bootstrap Template</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header dark-background d-flex flex-column">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="profile-img">
      <img src="assets/img/my-profile-img.jpg" alt="" class="img-fluid rounded-circle">
    </div>

    <a href="index.php" class="logo d-flex align-items-center justify-content-center">
      <h1 class="sitename">Alex Smith</h1>
    </a>

    <div class="social-links text-center">
      <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
      <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
      <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
      <a href="#" class="google-plus"><i class="bi bi-skype"></i></a>
      <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
    </div>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="index.php#hero" class="active"><i class="bi bi-house navicon"></i>Home</a></li>
        <li><a href="index.php?page=london"><i class="bi bi-person navicon"></i> London</a></li>
        <li><a href="index.php?page=paris"><i class="bi bi-file-earmark-text navicon"></i> Paris</a></li>
        <li><a href="index.php?page=tokyo"><i class="bi bi-images navicon"></i> Tokyo</a></li>
      </ul>
    </nav>
  </header>

  <!-- ============================= -->
  <!-- MAIN CONTENT WITH SAFE LOADER -->
  <!-- ============================= -->

  <main class="main">

    <?php
    // Allowed modules and safe loader
    $allowedPages = ['london', 'paris', 'tokyo'];

    if (isset($_GET['page'])) {

      // sanitize requested page
      $page = strtolower(preg_replace('/[^a-z0-9_-]+/i', '', $_GET['page']));

      if (!in_array($page, $allowedPages, true)) {

        echo '<section class="section"><div class="container">
                <h2>Page not found</h2>
                <p>Invalid page requested.</p>
              </div></section>';

      } else {

        // Candidate module locations
        $moduleCandidates = [
          __DIR__ . '/modules/' . $page . '.php',
          __DIR__ . '/modular_method/modules/' . $page . '.php',
          __DIR__ . '/../modules/' . $page . '.php',
          __DIR__ . '/modular_method/' . $page . '.php',
        ];

        $loaded = false;
        foreach ($moduleCandidates as $moduleFile) {
          if (is_readable($moduleFile)) {
            include $moduleFile;
            $loaded = true;
            break;
          }
        }

        if (!$loaded) {
          echo '<section class="section"><div class="container">
                  <h2>Page not found</h2>
                  <p>Requested page module is missing.</p>
                </div></section>';
        }
      }

    } else { 
      // Default hero section
      ?>
      <section id="hero" class="hero section dark-background">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <h2>Alex Smith</h2>
          <p>I'm <span class="typed" data-typed-items="Designer, Developer, Freelancer, Photographer">Designer</span></p>
        </div>
      </section>
      <?php
    }
    ?>

    <footer class="footer">
      <div class="container">
        <div class="credits">
          <!-- Licensing: https://bootstrapmade.com/license/ -->
        </div>
      </div>
    </footer>

  </main>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/typed.js/typed.umd.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>
</html>
