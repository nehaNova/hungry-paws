<?php 
session_start();
include 'connection.php';
if (empty($_SESSION['isLogin'])) {

    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
}
if(!empty($_SESSION['id'])){
    $id = $_SESSION['id'];
}

if (isset($_POST['add_submit'])) {
    $amount = addslashes(trim($_POST['amount']));
    $description = addslashes(trim($_POST['description']));
    
    $insertQuery = "INSERT INTO donation (userid,amount, description, status, date) VALUES ('$id','$amount', '$description', 'Active', NOW())";

    if (mysqli_query($conn, $insertQuery)) {

        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'success',title: 'Success',text: 'Donation has been submitted successfully..!',timer: 1000,showConfirmButton: false}).then(function() {window.location.href = 'donate.php';});});</script>";
    } else {
        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'error',title: 'Error',text: 'Ooops, Unable to submit donation..!'});});</script>";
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
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Donate <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Donate Us</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section bg-light">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-md-12">
						<div class="wrapper">
							<div class="row no-gutters">
								<div class="col-md-7">
									<div class="contact-wrap w-100 p-md-5 p-4">
										<h3 class="mb-4">Donate Us</h3>
										<form method="POST" id="contactForm" name="contactForm" class="contactForm">
											<div class="row">
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="amount">Amount</label>
														<input type="text" class="form-control" name="amount" id="amount" placeholder="Enter Total Amount">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="#">Description</label>
														<textarea name="description" class="form-control" id="description" cols="30" rows="4" placeholder="Enter Description"></textarea>
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<input type="submit" value="DONATE NOW" name="add_submit" class="btn btn-primary">
														<div class="submitting"></div>
													</div>
												</div>
											</div>
										</form>
									</div>
								</div>
								<div class="col-md-5 d-flex align-items-stretch">
									<div class="info-wrap w-100 p-5 img" style="background-image: url(images/img.jpg);">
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