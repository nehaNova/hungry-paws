<?php
include 'connection.php';

if (isset($_POST['add_submit'])) {
    $name = addslashes(trim($_POST['name']));
    $email = addslashes(trim($_POST['email']));
    $contact = addslashes(trim($_POST['contact']));
    $password = addslashes(trim($_POST['password']));
    
    $insertQuery = "INSERT INTO user (name, email, contact, password, status, created_date) VALUES ('$name', '$email','$contact', '$password', 'Active', NOW())";

    if (mysqli_query($conn, $insertQuery)) {

        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'success',title: 'Success',text: 'You have Registerd successfully',timer: 2000,showConfirmButton: false}).then(function() {window.location.href = 'index.php';});});</script>";
    } else {
        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'error',title: 'Error',text: 'Invalid credentials you have entered'});});</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<?php require_once 'include/header-link.php'; ?>
  <body>
    <section class="ftco-section bg-light">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-md-12">
						<div class="wrapper">
							<div class="row no-gutters">
								<div class="col-md-7">
									<div class="contact-wrap w-100 p-md-5 p-4">
                                    <h3 class="mb-4">Register</h3>
                                        <p>Join our community! Fill in the required information below to create your account.</p>
										<form method="POST" id="contactForm" name="contactForm" class="contactForm">
											<div class="row">
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="name">Name</label>
														<input type="text" class="form-control" name="name" id="name" required placeholder="Enter Name">
													</div>
												</div>
                                                <div class="col-md-12">
													<div class="form-group">
														<label class="label" for="email">Email</label>
														<input type="text" class="form-control" name="email" id="email" required placeholder="Enter Email">
													</div>
												</div>
                                                <div class="col-md-12">
													<div class="form-group">
														<label class="label" for="contact">Contact Number</label>
														<input type="text" class="form-control" name="contact" id="contact" required placeholder="Enter Contact Number">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="password">Password</label>
														<input type="password" class="form-control" name="password" id="password" required placeholder="Enter Password">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<input type="submit" value="REGISTER" name="add_submit" class="btn btn-primary">
														<div class="submitting"></div>
													</div>
												</div>
											</div>
										</form>
										<p>Already have an account? <a href="index.php">Login</a>.</p>
									</div>
								</div>
								<div class="col-md-5 d-flex align-items-stretch">
									<div class="info-wrap w-100 p-5 img" style="background-image: url(images/pexels-pixabay-532310.jpg);">
				          </div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>

  <script src="js/jquery.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery.waypoints.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/jquery.animateNumber.min.js"></script>
  <script src="js/bootstrap-datepicker.js"></script>
  <script src="js/jquery.timepicker.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/scrollax.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>

  <!-- SweetAlert Script -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  </body>
</html>
