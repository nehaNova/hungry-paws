<?php 
session_start();
include 'connection.php';
if (empty($_SESSION['isLogin'])) {

    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
}

$sql = "SELECT * FROM adopt WHERE status='Available'"; 
$result = mysqli_query($conn, $sql);

?>
<!DOCTYPE html>
<html lang="en">
<?php require_once 'include/header-link.php'; ?>
  
  <body>
  <style>
        .card-animate {
            animation: slide-in 0.5s ease;
        }

        @keyframes slide-in {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
 <?php require_once 'include/header.php'; ?>
    <!-- END nav -->
    <section class="hero-wrap hero-wrap-2" style="background-image: url('images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text align-items-end">
          <div class="col-md-9 ftco-animate pb-5">
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Adopt Pet <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Adopt Pet</h1>
          </div>
        </div>
      </div>
    </section>

    <style>
    .card-animate {
        transition: transform 0.3s ease;
    }

    .card-animate:hover {
        transform: translateY(-10px);
    }
</style>

<section class="ftco-section bg-light ftco-faqs">
    <div class="container">
    <div class="row justify-content-center pb-5 mb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
            <h2> Adopt Pet</h2>
          </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                
                <div class="myaccordion w-100">
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        $card_count = 0;
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($card_count % 3 == 0) {
                                echo '<div class="row">';
                            }
                    ?>
                        <div class="col-md-4 mb-4">
                            <a href="pet_adopt.php?id=<?php echo $row['id']; ?>" class="card-link">
                                <div class="card card-animate">
                                    <div class="card-body">
                                        <img src="<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['animal_name']; ?>" style="width: 100%; height: 400px;">
                                        <h5 class="card-title"><?php echo $row['animal_name']; ?></h5>
                                        <p class="card-text"><?php echo $row['city']; ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php 
                            $card_count++;
                            if ($card_count % 3 == 0) {
                                echo '</div>';
                            }
                        }
                        if ($card_count % 3 != 0) {
                            echo '</div>';
                        }
                    } else {
                        echo "No data found.";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'include/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    
  </body>
</html>