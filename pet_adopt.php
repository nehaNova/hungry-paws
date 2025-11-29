<?php 
session_start();
include 'connection.php';
if (empty($_SESSION['isLogin'])) {

    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
}
if(!empty($_SESSION['id'])){
  $uid = $_SESSION['id'];
}
    $id = $_GET['id'];

    if (isset($_POST['add_submit'])) {
      $user_id = $uid;
      $pet_id = $id;
      $status = 'True';
  
      $insertQuery = "INSERT INTO adopt_request (user_id, pet_id, status, date) VALUES ('$user_id', '$pet_id', '$status', NOW())";
  
      if (mysqli_query($conn, $insertQuery)) {
          echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'success',title: 'Success',text: 'Your Request sent successfully..!',timer: 1000,showConfirmButton: false}).then(function() {window.location.href = 'adopt_pet.php';});});</script>";
      } else {
          echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'error',title: 'Error',text: 'Ooops, Unable to submit Request..!'});});</script>";
      }
  }
    $sql = "SELECT * FROM adopt WHERE id = '$id'";

    $result = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($result);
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
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Adopt Pet <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Adopt Pet</h1>
          </div>
        </div>
      </div>
    </section>


    <section class="ftco-section bg-light ftco-faqs text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="heading-section mb-5 mt-5 mt-lg-0">
                    <h2 class="mb-3">Pet Details</h2>
                </div>
                <div class="card card-animate">
                    <div class="row no-gutters">
                        <div class="col-md-6 d-flex align-items-center justify-content-center">
                            <img src="<?php echo $row['image']; ?>" class="card-img" alt="Pet Image">
                        </div>
                        <div class="col-md-6">
                            <div class="card-body">
                                <h5 class="card-title mt-3">Pet Name: <?php echo $row['animal_name']; ?></h5>
                                <p class="card-text">Breed: <?php echo $row['breed_name']; ?></p>
                                <p class="card-text">Color: <?php echo $row['color']; ?></p>
                                <p class="card-text">Age: <?php echo $row['age']; ?></p>
                                <p class="card-text">Location: <?php echo $row['city']; ?></p>
                                <p class="card-text">Gender: <?php echo $row['gender']; ?></p>
                                <p class="card-text">Status: <?php echo $row['status']; ?></p>
                                <p class="card-text">Health Condition: <?php echo $row['helth_condition']; ?></p>
                                <p class="card-text">Description: <?php echo $row['description']; ?></p>
                                <form method="POST" action="">
                                    <div class="form-group">
                                        <input type="submit" value="ADOPT NOW" name="add_submit" class="btn btn-primary">
                                        <div class="submitting"></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>



<?php require_once 'include/footer.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  </body>
</html>