<?php
    session_start();
    include '../connection.php';

    if(!isset($_SESSION['login']))
    {
        header("Location: login.php");
    }
   
    include 'link.php';
    include 'sidebar.php';
    include 'header.php';

    if(isset($_POST['submit']))
    {
        $name = $_POST['name'];
        $address = $_POST['address'];
        $contact = $_POST['contact'];
        $latitude = $_POST['latitude'];
        $longitude = $_POST['longitude'];

       
        if(mysqli_query($conn, "insert into veterinary(name, address, contact, latitude, longitude, status)values('$name', '$address', '$contact','$latitude', '$longitude', true)"))
        {
            echo "<script>alert('Veterinary added successfully..!');</script>";
        }
        else
        {
            echo "<script>alert('Unable to add veterinary..!');</script>";
        }
    }
 

    ?>
    
  <div class="main-content">
    <div class="container-fluid content-top-gap">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Vaterinary</li>
            </ol>
        </nav>
        
        <div class="cards__heading">
          <h3>Vaterinary</h3>
        </div>

        <div class="card card_border p-lg-5 p-3 mb-4">
          <div class="card-body py-3 p-0">
            <div class="row">
              <div class="col-lg-6 align-self pr-lg-4">

            <form class="row g-3" method="post" enctype="multipart/form-data">
              
              <div class="col-md-12">
                <label for="validationDefault01" class="form-label">Doctor Name</label>
                <input type="text" class="form-control input-style" name="name" id="validationDefault01" required>
              </div>

              <div class="form-group col-md-12 mt-3">
                <label for="validationDefault02" class="input__label">Address</label>
                <textarea class="form-control input-style" name="address" id="validationDefault02" required></textarea>
              </div>

              <div class="col-md-12">
                <label for="validationDefault01" class="form-label">Contact Number</label>
                <input type="text" title="Please enter 10 digit valid number" name="contact" pattern="[6789][0-9]{9}" class="form-control input-style" name="name" id="validationDefault01" required>
              </div>

              <div class="col-md-12">
                <label for="validationDefault01" class="form-label">Latitude</label>
                <input type="text" class="form-control input-style" name="latitude" id="validationDefault01" required>
              </div>

              <div class="col-md-12">
                <label for="validationDefault01" class="form-label">Longitude</label>
                <input type="text" class="form-control input-style" name="longitude" id="validationDefault01" required>
              </div>

              <div class="col-12 mt-3">
                <button class="btn btn-primary" type="submit" name="submit">Submit form</button>
              </div>
            </form>
            </div>
              <div class="col-lg-6 pl-lg-4 mt-lg-0 mt-4">
                <img src="image/veterinary.jpg" alt="" class="img-fluid rounded" />
              </div>
            </div>
          </div>
        </div>

        
    </div>
</div>

<?php
    include 'footer.php';
  ?>
  