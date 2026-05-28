<!--php connection--> 
<?php
include('../connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../../Function/commonFucntions.php');

?>

<!DOCTYPE html> 
<html lang = "en"> 
    <head>
        <meta charset = "UTF-8"> 
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0"> 
        
        <title>Checkout</title> 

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
        <link rel = "stylesheet" href = "../../style2.css">
        <link rel = "stylesheet" href = "../../style.css"> 

        <style> 
        html, body { 
    height: 100%;
    margin: 0; 
    display: flex;
    flex-direction: column;
}

content-wrapper { 
    flex: 1; 
}

container-fluid { 
    margin-top: auto;
}
</style>
</head> 


<body> 


     <!--navbar-->
<div class = "container-fluid p-0">   
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">

    <!--Logo insert-->
    <a class="navbar-brand" href="../../index.php"><img src = "../../images/logo.png" alt = "eFleaMarketLogo" class = "logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
            <!--placeholder until login is implemented-->
         <?php
            if (!isset($_SESSION['userName'])) {
                echo '<li class="nav-item">
                        <a class="nav-link" href="registration.php">Register</a>
                    </li>';
            } else if (!empty($_SESSION['adminStatus'])) {
            // User is logged in and is an admin
            echo '<li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="../../adminFunctions/addListing.php">Add Listing</a>
                </li>
                <li class="nav-item"> 
                    <a class="nav-link" href="../../adminfunctions/admin.php">Admin Controls</a>
                </li>';
            } else {
                // User is logged in but not admin
            echo '<li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="../../adminFunctions/addListing.php">Add Listing</a>
                </li>                
                <li>
                    <a class ="nav-link" href="managePersonalListings.php">Manage My Listings </a>
                </li>';
            }
        ?>

            
        
        <li class="nav-item">
            <a href = "../../cart.php" class="nav-link enabled" ><i class="fa fa-shopping-cart" aria-hidden="true"></i><sup> <?php cartCount()?> </sup></a>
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
                <a class='nav-link' href='./manageAccount.php'>Welcome, $username</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' href='logout.php'>Logout</a>
            </li>";
        } else {
            echo "
            <li class='nav-item'>
                <a class='nav-link' href='#'>Welcome, Guest</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' href='login.php'>Login</a>
            </li>";
        }
        ?>
    </ul>
</nav>

<!-- Branding name -->

<div class="bg-light">
    <h3 class="text-center">eFleaMarket</h3>
    <p class="text-center">
        Community through trade
    </p>
</div>

<!-- Main content --> 
 <div class="row">
    <!--listing viewing--> 
    <div class="col-md-12">
        <div class="row">
            <?php
             if(!isset($_SESSION['userName'])) { 
                echo "<h2 class='text-center text-danger'>Please login to complete your purchase</h2>";
                include('login.php');
             }
             else { 
                include('../../purchase.php');
             }
             ?>
        <!--row ending-->        
        </div>
    <!--col-md-10 ending-->
    </div>

    
 </div>


<!-- footer -->
<?php 
include('../footer.php'); 
?>
    




    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" 
crossorigin="anonymous"></script>
</body> 
</html> 