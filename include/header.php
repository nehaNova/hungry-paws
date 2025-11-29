<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <nav class="navbar navbar-expand-lg navbar-light ftco_navbar bg-light ftco-navbar-light" id="ftco-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="home.php"><span class="flaticon-pawprint-1 mr-2"></span>Hungry Paws</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="fa fa-bars"></span> Menu
        </button>
        <div class="collapse navbar-collapse" id="ftco-nav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'home.php') echo 'active'; ?>"><a href="home.php" class="nav-link">Home</a></li>
                <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'about.php') echo 'active'; ?>"><a href="about.php" class="nav-link">About</a></li>
                <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'work.php') echo 'active'; ?>"><a href="work.php" class="nav-link">Our Work</a></li>
                <li class="nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'view-gallery.php') echo 'active'; ?>"><a href="view-gallery.php" class="nav-link">Gallery</a></li>
                
                <li class="nav-item dropdown <?php if(basename($_SERVER['PHP_SELF']) == 'view-veterinary.php' || basename($_SERVER['PHP_SELF']) == 'vaccination.php') echo 'active'; ?>">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuPetHealth" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pet Health</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuPetHealth">
                        <a class="dropdown-item" href="view-veterinary.php">Veterinarian</a>
                        <a class="dropdown-item" href="vaccination.php">Vaccination</a>
                    </div>
                </li>

                <li class="nav-item dropdown <?php if(basename($_SERVER['PHP_SELF']) == 'add-rescue.php' || basename($_SERVER['PHP_SELF']) == 'adopt_pet.php') echo 'active'; ?>">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuAdoptRescue" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Pet Adoption & Rescue</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuAdoptRescue">
                        <a class="dropdown-item" href="add-rescue.php">Rescue Request</a>
                        <a class="dropdown-item" href="adopt_pet.php">Adopt Pet</a>
                    </div>
                </li>

                <li class="nav-item dropdown <?php if(basename($_SERVER['PHP_SELF']) == 'donate.php' || basename($_SERVER['PHP_SELF']) == 'add-volunteer.php') echo 'active'; ?>">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuSupportVolunteer" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Support & Volunteer</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuSupportVolunteer">
                        <a class="dropdown-item" href="donate.php">Donate</a>
                        <a class="dropdown-item" href="add-volunteer.php">Be a Volunteer</a>
                    </div>
                </li>
                <li class="nav-item dropdown <?php if(basename($_SERVER['PHP_SELF']) == 'change-password.php' || basename($_SERVER['PHP_SELF']) == 'logout.php.php') echo 'active'; ?>">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuSupportVolunteer" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Settings</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuSupportVolunteer">
                        <a class="dropdown-item" href="change-password.php">Change Password</a>
                        <a class="dropdown-item" href="logout.php">Logout</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

