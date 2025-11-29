<?php 
session_start();
include 'connection.php';
if (empty($_SESSION['isLogin'])) {

    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
}
?>
<?php
if (isset($_POST['add_submit'])) {
    $name = addslashes(trim($_POST['name']));
    $contact = addslashes(trim($_POST['contact']));
    $email = addslashes(trim($_POST['email']));
    $gender = addslashes(trim($_POST['gender']));   
    $date_of_birth = addslashes(trim($_POST['date_of_birth']));
    $address = addslashes(trim($_POST['address']));   
    $profession = addslashes(trim($_POST['profession']));
    $reason = addslashes(trim($_POST['reason']));
    $insertQuery = "INSERT INTO volunteer (name, contact, email, gender, date_of_birth, address, profession, reason, date) VALUES ('$name', '$contact', '$email', '$gender', '$date_of_birth', '$address', '$profession', '$reason', NOW())";

    if (mysqli_query($conn, $insertQuery)) {

      echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'success',title: 'Success',text: 'Your Request sent successfully..!',timer: 1000,showConfirmButton: false}).then(function() {window.location.href = 'add-volunteer.php';});});</script>";
    } else {
        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'error',title: 'Error',text: 'Ooops, Unable to submit Request..!'});});</script>";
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
          	<p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Volunteer <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Volunteer</h1>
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
										<h3 class="mb-4">Volunteer</h3>
										<form method="POST" id="contactForm" name="contactForm" class="contactForm">
											<div class="row">
												<div class="col-md-12">
													<div class="form-group">
														<label class="label" for="name">name</label>
														<input type="text" class="form-control" name="name" id="name" placeholder="Enter Your name">
													</div>
												</div>
                                                <div class="col-md-12">
													<div class="form-group">
														<label class="label" for="contact">Contact</label>
														<input type="text" class="form-control" name="contact" id="contact" placeholder="Enter Contact Number">
													</div>
												</div>
                                                <div class="col-md-12">
													<div class="form-group">
														<label class="label" for="email">Email</label>
														<input type="email" class="form-control" name="email" id="email" placeholder="Enter Your Email Id">
													</div>
												</div>
                        <div class="col-md-12">
                          <div class="form-group">
                              <label class="label" for="date_of_birth">Date Of Birth</label>
                              <input type="date" class="form-control" name="date_of_birth" id="date_of_birth" placeholder="Enter Your DOB" max="<?php echo date('Y-m-d'); ?>">
                          </div>
                      </div>

                        <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="label" for="gender">Gender</label>
                                                        <select class="form-control" name="gender" id="gender">
                                                            <option value="">Choose Gender</option>
                                                            <option value="male">Male</option>
                                                            <option value="female">Female</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                  <div class="form-group">
                                                    <label class="label" for="address">Address</label>
                                                    <textarea name="address" class="form-control" id="address" cols="30" rows="4" placeholder="Enter Address"></textarea>
                                                  
                                                  </div>
                                                </div>
                                                
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="label" for="profession">Profession</label>
                                                        <select class="form-control" name="profession" id="profession">
                                                            <option value="">Choose Profession</option>
                                                            <option value="veterinarian">Veterinarian</option>
                                                            <option value="pet groomer">Pet Groomer</option>
                                                            <option value="pet trainer">Pet Trainer</option>
                                                            <option value="pet sitter">Pet Sitter</option>
                                                            <!-- Add more options as needed -->
                                                        </select>
                                                    </div>
                                                </div>                       
                                                <div class="col-md-12">
                                                  <div class="form-group">
                                                    <label class="label" for="#">Reason</label>
                                                    <textarea name="reason" class="form-control" id="reason" cols="30" rows="4" placeholder="Enter Reason"></textarea>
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
									<div class="info-wrap w-100 p-5 img" style="background-image: url(images/pexels-mikhail-nilov-7474571.jpg);">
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