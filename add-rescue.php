<?php 
session_start();
include 'connection.php';
 
if (empty($_SESSION['isLogin'])) {
    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
    exit;
}

if(!empty($_SESSION['id'])){
    $id = $_SESSION['id'];
}

if (isset($_POST['add_submit'])) {

  $description = $_POST['description'];
  $date = date('Y-m-d H:i:s');

  $imagePath = time() . "." . pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

  if (move_uploaded_file($_FILES['image']['tmp_name'], "starter/rescue/" . $imagePath)) {

      $insertQuery = "INSERT INTO rescue (description, image, date, status, uid) VALUES
       ('$description', '$imagePath', NOW(), 'Active', '$id')";

      if (mysqli_query($conn, $insertQuery)) {
        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'success',title: 'Success',text: 'Your Request sent successfully..!',timer: 1000,showConfirmButton: false}).then(function() {window.location.href = 'add-rescue.php';});});</script>";
    } else {
        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'error',title: 'Error',text: 'Ooops, Unable to submit Request..!'});});</script>";
    }
  } else {
      echo "<script>alert('Unable to upload image on server.');</script>";
  }   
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
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Rescue <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Rescue Requesting</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section bg-light">
			<div class="container">
			<div class="row justify-content-center pb-5 mb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
            <h2>Pet Rescue Requesting</h2>
          </div>
        </div>
				<div class="row justify-content-center">
					<div class="col-md-12">
						<div class="wrapper">
							<div class="row no-gutters">
								<div class="col-md-7">
									<div class="contact-wrap w-100 p-md-5 p-4">
										<h3 class="mb-4">Rescue Dog</h3>
										<form method="POST" id="contactForm" name="contactForm" class="contactForm" enctype="multipart/form-data">
											<div class="row">
												<div class="col-md-12">
                          <div class="form-group">
                            <label class="label" for="#">Upload Image</label>
                            <input type="file" class="form-control" id="image" name="image">
                          </div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="#">description</label>
														<textarea name="description" class="form-control" id="description" cols="30" rows="4" placeholder="Enter description"></textarea>
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<input type="submit" value="SUMBIT" name="add_submit" class="btn btn-primary">
														<div class="submitting"></div>
													</div>
												</div>
											</div>
										</form>
									</div>
								</div>
								<div class="col-md-5 d-flex align-items-stretch">
									<div class="info-wrap w-100 p-5 img" style="background-image: url(images/rescue.jpg);">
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