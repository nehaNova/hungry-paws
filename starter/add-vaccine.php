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
        $path = "starter/vaccine/".$_FILES["file"]["name"];
        $title = $_POST['title'];
        $description = $_POST['description'];

       
        if(move_uploaded_file($_FILES["file"]["tmp_name"],"vaccine/".$_FILES["file"]["name"]))
        {
            if(mysqli_query($conn, "insert into vaccine(title, description, image, status)values('$title', '$description', '$path', true)"))
            {
                echo "<script>alert('Vaccine added successfully..!');</script>";
            }
            else
            {
                echo "<script>alert('Unable to add vaccine..!');</script>";
            }
        }
        else
        {
            echo "<script>alert('Unable to upload file on server..!');</script>";
        }
    }
 

    ?>
    
  <div class="main-content">
    <div class="container-fluid content-top-gap">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Vaccine</li>
            </ol>
        </nav>
        
        <div class="cards__heading">
          <h3>Vaccine</h3>
        </div>

        <div class="card card_border p-lg-5 p-3 mb-4">
          <div class="card-body py-3 p-0">
            <div class="row">
              <div class="col-lg-6 align-self pr-lg-4">

            <form class="row g-3" method="post" enctype="multipart/form-data">
              
              <div class="col-md-12">
                <label for="validationDefault01" class="form-label">Title</label>
                <input type="text" class="form-control input-style" name="title" id="validationDefault01" required>
              </div>

              <div class="form-group col-md-12 mt-3">
                <label for="validationDefault02" class="input__label">Description</label>
                <textarea class="form-control input-style" name="description" id="validationDefault02" required></textarea>
              </div>

              <div class="form-group col-md-12 mt-3">
                <label for="validationDefault02" class="input__label">File</label>
                <input type="file" class="form-control input-style" id="validatedCustomFile" name="file" accept="image/*" >
              </div>

              <div class="col-12">
                <button class="btn btn-primary" type="submit" name="submit">Submit form</button>
              </div>
            </form>
            </div>
              <div class="col-lg-6 pl-lg-4 mt-lg-0 mt-4">
                <img src="image/vaccine.jpg" alt="" class="img-fluid rounded" />
              </div>
            </div>
          </div>
        </div>

        
    </div>
</div>

<?php
    include 'footer.php';
  ?>
  