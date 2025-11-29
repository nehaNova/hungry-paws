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
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Our Work <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Our Work</h1>
          </div>
        </div>
      </div>
    </section>

<?php
include 'connection.php';
$sql = "SELECT * FROM post";
$result = mysqli_query($conn, $sql);

?>

<section class="ftco-section bg-light">
    <div class="container">
    <div class="row justify-content-center pb-5 mb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
            <h2>Our Work</h2>
          </div>
        </div>
        <div class="row">
            <?php
            if (mysqli_num_rows($result) > 0) {
               
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="col-md-6">
                        <div class="card rounded-0">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $row['title']; ?></h5>
                                <?php if ($row['type'] == 'Image') { ?>
                                    <img src="<?php echo $row['path']; ?>" class="card-img-top img-fluid">
                                <?php } elseif ($row['type'] == 'Video') { ?>
                                    <video src="<?php echo $row['path']; ?>" class="card-video img-fluid" controls></video>
                                <?php } ?>
                                <p class="card-text"><?php echo $row['description']; ?></p>
                                <p class="card-text"><small class="text-muted">Date: <?php echo $row['date']; ?></small></p>
                            </div>
                        </div>
                    </div>
                <?php
                }
            } else {
                echo "No posts found.";
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'include/footer.php'; ?>
  </body>
</html>
