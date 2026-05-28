<?php 



include('../Includes/connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $con;
include('../Function/commonFucntions.php');
?>

<!DOCTYPE html> 
<html lang = "en"> 
    <head>
        <meta charset = "UTF-8"> 
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0"> 

        <title>Admin Dashboard</title> 

        <!-- Bootstrap CSS --> 
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" 
        rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" 
        crossorigin="anonymous">

        <!-- awesome font link -->
         <link rel="stylesheet" 
         href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" 
         integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" 
         crossorigin="anonymous" 
         referrerpolicy="no-referrer" />


         <!--My  CSS-->
        <link rel = "stylesheet" href = "../style2.css">
        <link rel = "stylesheet" href = "../style.css"> 
        
        <style> 
        .admin_image { 
            width: 100px; 
            object-fit: contain;
            border-radius: 50%;
            margin-left: 20px;
            margin-right: 20px;
        }

        .footer { 
            position: absloute;
            bottom: 0;
        }
        </style> 
</head> 

    <body> 
        
     <!--navbar-->
<div class = "container-fluid p-0">   
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">

    <!--Logo insert-->
    <a class="navbar-brand" href="../index.php"><img src = "../images/logo.png" alt = "eFleaMarketLogo" class = "logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
            <!--placeholder until login is implemented-->
         <?php
            if (!isset($_SESSION['userName'])) {
                echo '<li class="nav-item">
                        <a class="nav-link" href="./Includes/UserFunctions/registration.php">Register</a>
                    </li>';
            } else if (!empty($_SESSION['adminStatus'])) {
            // User is logged in and is an admin
            echo '<li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./addListing.php">Add Listing</a>
                </li>';
            } else {
                // User is logged in but not admin
            echo '<li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./addListing.php">Add Listing</a>
                </li>                
                ';
            }
        ?>

            
        
        <li class="nav-item">
            <a href = "../cart.php" class="nav-link enabled" ><i class="fa fa-shopping-cart" aria-hidden="true"></i><sup> <?php cartCount()?> </sup></a>
        </li>
        <li class="nav-item">
            <a class="nav-link disabled">Total Price: R<?php getTotalCartPrice();?></a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- calling cart function -->
<?php
cart(); 
?>

<!--Login status display-->

<nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <ul class="navbar-nav me-auto">
        <?php 
        if (isset($_SESSION['userName'])) {
            $username = htmlspecialchars($_SESSION['userName']); // prevent XSS
            echo "
            <li class='nav-item'>
                <a class='nav-link' href='#'>Welcome, $username</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' href='../Includes/UserFunctions/logout.php'>Logout</a>
            </li>";
        } else {
            echo "
            <li class='nav-item'>
                <a class='nav-link' href='#'>Welcome, Guest</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' href='../Includes/UserFunctions/login.php'>Login</a>
            </li>";
        }
        ?>
    </ul>
</nav>
            
            <!-- Detail heading -->
            <div class="bg-light">
                <h3 class="text-center p-2">Manage details</h3>
            </div>

            <!--Action buttons-->
            <div class="row">
                <div class="col-md-12 bg-secondary p-3 d-flex align-items-center">
                    <div>                         

                        <?php 
                        if (isset($_SESSION['userName'])){ 
                            $username = htmlspecialchars($_SESSION['userName']); 
                            $Select_image = "Select * from `users` where userName = '$username'";
                            $result_image = mysqli_query($con, $Select_image);
                            $row_image = mysqli_fetch_assoc($result_image);
                            $user_image = $row_image['profileImage'];
                            echo "<img src = '../Includes/userImages/$user_image' alt = 'userImage' class = 'admin_image'>"; 
                            echo "<p class = 'text-light text-center'> $username </p>";
                        }
                        ?>
                    </div>
                    <div class="button text-center">
                        <button class = "my-3"><a href="admin.php?insertCategories" class="nav-link text-light bg-info my-1">Insert categories</a></button>
                        <button class = "my-3"><a href="admin.php?ViewListings" class="nav-link text-light bg-info my-1">Manage listings</a></button>
                        <button class = "my-3"><a href="admin.php?ViewCategories" class="nav-link text-light bg-info my-1">View categories</a></button>
                        <button class = "my-3"><a href="admin.php?viewUsers" class="nav-link text-light bg-info my-1">Manage users</a></button>
                        <button class = "my-3"><a href="admin.php?manageOrders" class="nav-link text-light bg-info my-1">Manage Orders</a></button>
                        <button class = "my-3"><a href="admin.php?managePersonalListings" class="nav-link text-light bg-info my-1">Manage my listings</a></button>
                        <button class = "my-3"><a href="../Includes/UserFunctions/logout.php" class="nav-link text-light bg-info my-1">Log Out</a></button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container my-5">
            <?php
                if(isset($_GET['insertCategories'])) {
                    include('insertCategories.php');
                }
                
                if(isset($_GET['ViewListings'])) {
                    include('ViewListings.php');
                }  

                if(isset($_GET['ViewCategories'])) {
                    include('viewCategories.php');
                }

                if(isset($_GET['viewUsers'])) {
                    include('viewUsers.php');
                }
                
                if(isset($_GET['managePersonalListings'])) { 
                    include('managePersonalListings.php');
                }
                if(isset($_GET['manageOrders'])) {
                    include('manageOrders.php');
                }
            ?> 
        </div>
        
<!-- footer -->
<?php include('../Includes/footer.php'); ?>

        <!--bootstrap js--> 
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" 
crossorigin="anonymous"></script>

    </body> 
<html> 