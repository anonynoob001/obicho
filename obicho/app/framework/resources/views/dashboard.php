      <?php
        if (!isset($_SESSION['logged'])) {
                include_once 'partials/header_nologin.php';
        } else {
                include_once 'partials/header.php';
        }
        ?>
      <!--Nav End-->
      <?php echo $this->load(); ?>
      <!-- Footer Section Start -->
      <?php include_once 'partials/footer.php'; ?>