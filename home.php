<?php 
session_start();
include 'connection.php';
if (empty($_SESSION['isLogin'])) {

    echo "<script>alert('Kindly login to proceed');location.href='index.php'</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
 <?php require_once 'include/header-link.php'; ?>
  <body>
    <?php require_once 'include/header.php';  ?>
    <!-- END nav -->
    <div class="hero-wrap js-fullheight" style="background-image: url('images/bg_1.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
          <div class="col-md-11 ftco-animate text-center">
          	<h1 class="mb-4">Highest Quality Care For Pets You'll Love </h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section bg-light ftco-no-pt ftco-intro">
    	<div class="container">
    		<div class="row">
          <div class="col-md-4 d-flex align-self-stretch px-4 ftco-animate">
            <div class="d-block services active text-center">
              <div class="icon d-flex align-items-center justify-content-center">
            		<span class="flaticon-blind"></span>
              </div>
              <div class="media-body">
                <h3 class="heading">Dog Walking</h3>
                <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right.</p>
                <a href="#" class="btn-custom d-flex align-items-center justify-content-center"><span class="fa fa-chevron-right"></span><i class="sr-only">Read more</i></a>
              </div>
            </div>      
          </div>
          <div class="col-md-4 d-flex align-self-stretch px-4 ftco-animate">
            <div class="d-block services text-center">
              <div class="icon d-flex align-items-center justify-content-center">
            		<span class="flaticon-dog-eating"></span>
              </div>
              <div class="media-body">
                <h3 class="heading">Pet Daycare</h3>
                <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right.</p>
                <a href="#" class="btn-custom d-flex align-items-center justify-content-center"><span class="fa fa-chevron-right"></span><i class="sr-only">Read more</i></a>
              </div>
            </div>    
          </div>
          <div class="col-md-4 d-flex align-self-stretch px-4 ftco-animate">
            <div class="d-block services text-center">
              <div class="icon d-flex align-items-center justify-content-center">
            		<span class="flaticon-grooming"></span>
              </div>
              <div class="media-body">
                <h3 class="heading">Pet Grooming</h3>
                <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right.</p>
                <a href="#" class="btn-custom d-flex align-items-center justify-content-center"><span class="fa fa-chevron-right"></span><i class="sr-only">Read more</i></a>
              </div>
            </div>      
          </div>
        </div>
    	</div>
    </section>

    <section class="ftco-section ftco-no-pt ftco-no-pb">
    	<div class="container">
    		<div class="row d-flex no-gutters">
    			<div class="col-md-5 d-flex">
    				<div class="img img-video d-flex align-self-stretch align-items-center justify-content-center justify-content-md-center mb-4 mb-sm-0" style="background-image:url(images/about-1.jpg);">
    				</div>
    			</div>
    			<div class="col-md-7 pl-md-5 py-md-5">
    				<div class="heading-section pt-md-5">
	            <h2 class="mb-4">Why Choose Us?</h2>
    				</div>
    				<div class="row">
	    				<div class="col-md-6 services-2 w-100 d-flex">
	    					<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-stethoscope"></span></div>
	    					<div class="text pl-3">
	    						<h4>Care Advices</h4>
	    						<p>Far far away, behind the word mountains, far from the countries.</p>
	    					</div>
	    				</div>
	    				<div class="col-md-6 services-2 w-100 d-flex">
	    					<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-customer-service"></span></div>
	    					<div class="text pl-3">
	    						<h4>Customer Supports</h4>
	    						<p>Far far away, behind the word mountains, far from the countries.</p>
	    					</div>
	    				</div>
	    				<div class="col-md-6 services-2 w-100 d-flex">
	    					<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-emergency-call"></span></div>
	    					<div class="text pl-3">
	    						<h4>Emergency Services</h4>
	    						<p>Far far away, behind the word mountains, far from the countries.</p>
	    					</div>
	    				</div>
	    				<div class="col-md-6 services-2 w-100 d-flex">
	    					<div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-veterinarian"></span></div>
	    					<div class="text pl-3">
	    						<h4>Veterinary Help</h4>
	    						<p>Far far away, behind the word mountains, far from the countries.</p>
	    					</div>
	    				</div>
	    			</div>
	        </div>
        </div>
    	</div>
    </section>


		
    <section class="ftco-section">
    <div class="container">
    <div class="row justify-content-center pb-5 mb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
            <h2>Pets Gallery</h2>
          </div>
        </div>
        <div class="row">
            <?php
            $query = "SELECT * FROM gallery LIMIT 6";
            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="col-md-4 ftco-animate">';
                    echo '<div class="work mb-4 img d-flex align-items-end" style="background-image: url(' . $row["image"] . ');">';
                    echo '<a href="' . $row["image"] . '" class="icon image-popup d-flex justify-content-center align-items-center">';
                    echo '<span class="fa fa-expand"></span>';
                    echo '</a>';
                    echo '<div class="desc w-100 px-4">';
                    echo '<div class="text w-100 mb-3">';
                    echo '<span>' . $row["title"] . '</span>';
                    echo '<h2><a href="work-single.html">' . $row["title"] . '</a></h2>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p>No images found.</p>';
            }
            ?>
        </div>
    </div>
</section>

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
                    $sql = "SELECT * FROM adopt WHERE status='Available'"; 
                    $result = mysqli_query($conn, $sql);
                    // Check if there are any rows returned by the query
                    if (mysqli_num_rows($result) > 0) {
                        // Counter to keep track of cards
                        $card_count = 0;
                        // Loop through each row of data
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Start a new row if the card count is divisible by 3 (for three cards per row)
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
                            // Increment card count
                            $card_count++;
                            // Close the row after displaying 3 cards
                            if ($card_count % 3 == 0) {
                                echo '</div>';
                            }
                        }
                        // Close the row if the number of cards is not a multiple of 3
                        if ($card_count % 3 != 0) {
                            echo '</div>';
                        }
                    } else {
                        // If no rows found, display a message
                        echo "No data found.";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

    <?php require_once 'include/footer.php';  ?>  
  </body>
</html>