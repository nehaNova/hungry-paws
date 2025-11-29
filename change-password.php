<?php 
session_start();
include 'connection.php';
if (empty($_SESSION['isLogin'])) {
    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
}

if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_new_password = $_POST['confirm_new_password'];
    $name = $_SESSION['name'];


    $sql = "SELECT password FROM user WHERE name = '$name'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    $actual_password = $row['password'];

    if ($current_password !== $actual_password) {
        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'error',title: 'Error',text: 'Incorrect current password. Please try again.'});});</script>";
    } elseif ($new_password !== $confirm_new_password) {
        echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'error',title: 'Error',text: 'New password and confirm new password do not match.'});});</script>";
    } else {
        $sql = "UPDATE user SET password = '$new_password' WHERE name = '$name'";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'success',title: 'Success',text: 'Password changed successfully.',timer: 1000,showConfirmButton: false}).then(function() {window.location.href = 'change-password.php';});});</script>";
        } else {
            echo "<script>document.addEventListener('DOMContentLoaded', function() {Swal.fire({icon: 'error',title: 'Error',text: 'Unable to change password. Please try again.'});});</script>";
        }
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
            <p class="breadcrumbs mb-2"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Change Password <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-0 bread">Change Password</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section bg-light">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-7">
            <div class="contact-wrap w-100 p-md-5 p-4">
              <h3 class="mb-4">Change Password</h3>
              <form method="POST" id="contactForm" name="contactForm" class="contactForm">
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="current_password" class="form-label">Current Password</label>
                      <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="new_password" class="form-label">New Password</label>
                      <input type="password" class="form-control" id="new_password" name="new_password" required>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label for="confirm_new_password" class="form-label">Confirm New Password</label>
                      <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" required>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <button type="submit" name="change_password" class="btn btn-primary">Submit</button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="col-md-5 d-flex align-items-stretch">
            <div class="info-wrap w-100 p-5 img" style="background-image: url(images/change.jpg);">
            </div>
          </div>
        </div>
      </div>
    </section>

    <?php require_once 'include/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  </body>
</html>
