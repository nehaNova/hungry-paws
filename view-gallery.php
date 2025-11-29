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

  <?php require_once 'include/header.php';  ?>

    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end">
          <div class="col-md-9 ftco-animate pb-5">
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Gallery <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Gallery</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section">
    <div class="container">
    <div class="row justify-content-center pb-5 mb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
            <h2>Pets Gallery</h2>
          </div>
        </div>
        <div class="row">
            <?php
            $query = "SELECT * FROM gallery";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="col-md-4 ftco-animate">';
                    echo '<div class="work mb-4 img d-flex align-items-end" style="background-image: url(' . $row["image"] . ');">';
                    echo '<a href="' . $row["image"] . '" class="icon image-popup d-flex justify-content-center align-items-center">';
                    echo '<span class="fa fa-expand"></span>';
                    echo '</a>';
                    echo '<div class="desc w-100 px-4">';
                    echo '<div class="text w-100 mb-3">';
                    echo '<span>' . $row["title"] . '</span>';
                    echo '<h2><a href="work-single.html">' . $row["title"] . '</a></h2>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p>No images found.</p>';
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'include/footer.php';  ?>
    
  </body>
</html>