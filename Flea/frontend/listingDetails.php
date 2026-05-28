<!--php connection--> 
<?php 


include('./Includes/connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('./Function/commonFucntions.php');
?>

<!DOCTYPE html> 
<html lang = "en"> 
    <head>
        <meta charset = "UTF-8"> 
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0"> 
        
        <title>View Listing</title> 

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
        <link rel = "stylesheet" href = "style2.css">
        <link rel = "stylesheet" href = "style.css"> 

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

<?php 
cart() 
?>

<body> 

     <!--navbar-->
<div class = "container-fluid p-0">   
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">

    <!--Logo insert-->
    <a class="navbar-brand" href="index.php"><img src = "./images/logo.png" alt = "eFleaMarketLogo" class = "logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="./Includes/userFunctions/registration.php">Register</a>
        </li>
        <li class="nav-item">
           <a href = "cart.php" class="nav-link enabled" ><i class="fa fa-shopping-cart" aria-hidden="true"></i><sup> <?php cartCount()?> </sup></a>
        </li>
        </li>
        <li class="nav-item">
            <a class="nav-link disabled">Total Price: R<?php getTotalCartPrice();?></a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-light" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<!--Login status display-->

<nav class = "navbar navbar-expand-lg navbar-dark bg-secondary">
    <ul class="navbar-nav me-auto">
        <a class = "nav-link" href = "#">Welcome guest</a>
        <li> 
            <li class = "nav-item">
                <a class = "nav-link " href = "#">Login</a>
    </ul>
</nav>

<!-- Branding name -->

<div class="bg-light">
    <h3 class="text-center">Details Page</h3>
    <p class="text-center">
        eFleaMarket
    </p>
</div>

<!-- Main content --> 
 <div class="row">
    <!--listing viewing--> 
    <div class="col-md-10">
        <div class="row">
            <!-- listing display -->
             <?php
             
             viewMoreInformation(); 
             
            ?>
        <!--row ending-->        
        </div>
    <!--col-md-10 ending-->
    </div>

    <!--category exploration--> 
    <div class="col-md-2 bg-secondary p-0">
        <ul class = "navbar-bar me-auto text-center"> 
            <!--categories display-->
            <li class = "nav-item bg-info">
                    <a href = "#" class = "nav-link text-light">
                        <h4>Categories</h4>
                    </a>
            </li>

            <?php 
            getCategories();    
            ?>

        </ul> 
    </div>
 </div>


<!-- footer -->
<?php 
include('./Includes/footer.php'); 
?>
    




    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" 
crossorigin="anonymous"></script>
</body> 
</html> 