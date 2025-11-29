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
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Vaccination <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Vaccination</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section bg-light ftco-faqs">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading-section mb-5 mt-5 mt-lg-0">
                    <h2 class="mb-3">Vaccination</h2>
                    <p>Dog vaccination is a crucial aspect of responsible pet ownership as it helps protect dogs from various diseases that can be harmful or even fatal.</p>
                </div>
                <div id="accordion" class="myaccordion w-100" aria-multiselectable="true">
                    <?php
                    // Query to fetch data from the database
                    $sql = "SELECT * FROM vaccine";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<div class="card">';
                            echo '<div class="card-header p-0" id="heading' . $row["id"] . '">';
                            echo '<h2 class="mb-0">';
                            echo '<button href="#collapse' . $row["id"] . '" class="d-flex py-3 px-4 align-items-center justify-content-between btn btn-link" data-parent="#accordion" data-toggle="collapse" aria-expanded="true" aria-controls="collapse' . $row["id"] . '">';
                            echo '<div class="d-flex align-items-center">';
                            echo '<img src="' . $row["image"] . '" alt="' . $row["title"] . '" class="mr-3" style="max-width: 100px;">'; // Assuming your table has a column named "image"
                            echo '<p class="mb-0">' . $row["title"] . '</p>';
                            echo '</div>';
                            echo '<i class="fa" aria-hidden="true"></i>';
                            echo '</button>';
                            echo '</h2>';
                            echo '</div>';
                            echo '<div class="collapse" id="collapse' . $row["id"] . '" role="tabpanel" aria-labelledby="heading' . $row["id"] . '">';
                            echo '<div class="card-body py-3 px-0">';
                            echo $row["description"]; 
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p>No FAQs found.</p>";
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