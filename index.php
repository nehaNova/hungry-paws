<?php 
session_start();
include 'connection.php';

if(isset($_POST['login'])){
    $name = $_POST['name'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE name = '$name' AND password = '$password' AND status = 'Active'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        $_SESSION['isLogin'] = true;
        $_SESSION['name'] = $name;
        $_SESSION['id'] = $row['id'];

        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'success',title: 'Success',text: 'You have logged in successfully',timer: 2000,showConfirmButton: false}).then(function() {window.location.href = 'home.php';});});</script>";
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
                                    <h3 class="mb-4">Login</h3>
                                        <p>Welcome back! Please enter your credentials to access your account.</p>
										<form method="POST" id="contactForm" name="contactForm" class="contactForm">
											<div class="row">
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="name">name</label>
														<input type="text" class="form-control" name="name" id="name" required placeholder="Enter name">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="#">Password</label>
														<input type="password" class="form-control" name="password" required id="password" placeholder="Enter Password">
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<input type="submit" value="LOGIN" name="login" class="btn btn-primary">
														<div class="submitting"></div>
													</div>
												</div>
											</div>
										</form>
										<p>Don't have an account? <a href="registration.php">Register here</a>.</p>
                            
									</div>
								</div>
								<div class="col-md-5 d-flex align-items-stretch">
									<div class="info-wrap w-100 p-5 img" style="background-image: url(images/about-1.jpg);">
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
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="js/google-map.js"></script>
  <script src="js/main.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    
  </body>
</html>