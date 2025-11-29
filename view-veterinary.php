<?php 
session_start();
include 'connection.php';
if (empty($_SESSION['isLogin'])) {

    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<?php require_once 'include/header-link.php'; ?>
  <body>

  <?php require_once 'include/header.php'; ?>
    <!-- END nav -->
    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end">
          <div class="col-md-9 ftco-animate pb-5">
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Veterinary <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Veterinary</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section bg-light ftco-faqs">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="heading-section mb-5 mt-5 mt-lg-0">
              <h2 class="mb-3">Near By Veterinary</h2>
            </div>
            <div class="myaccordion w-100">
              <?php
              $sql = "SELECT * FROM veterinary"; 
              $result = mysqli_query($conn, $sql);
              if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  echo '<div class="card mb-4">';
                  echo '<div class="card-body">';
                  echo '<h5 class="card-title">' . $row["name"] . '</h5>';
                  echo '<p class="card-text">' . $row["address"] . '</p>';
                  echo '<div class="row">';
                  echo '<div class="col-6">';
                  echo '<p class="mb-1"><i class="fa fa-phone"></i> <a href="tel:' . $row["contact"] . '">' . $row["contact"] . '</a></p>';
                  echo '<p class="mb-1"><i class="fa fa-map-marker"></i> <a href="https://www.google.com/maps/search/?api=1&query=' . urlencode($row["address"]) . '" target="_blank">View on Map</a></p>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
                  echo '</div>';
                }
              } else {
                echo "<p>No data found.</p>";
              }
              ?>
            </div>
          </div>
        </div>
      </div>
    </section>
    <?php require_once 'include/footer.php'; ?>
  </body>
</html>
