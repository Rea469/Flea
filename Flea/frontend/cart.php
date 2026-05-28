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
        
        <title>Cart</title> 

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

.cart-image{ 
    width: 50px;
    height: 50px;
    object-fit: contain;
}
</style>
</head> 


<body> 


     <!--navbar-->
<div class = "container-fluid p-0">   
    <nav class="navbar navbar-expand-lg navbar-light bg-info">
  <div class="container-fluid">

    <!--Logo insert-->
    <a class="navbar-brand" href="index.php"><img src = "../frontend/images/logo.png" alt = "eFleaMarketLogo" class = "logo"></a>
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
                    <a class="nav-link active" aria-current="page" href="./adminFunctions/addListing.php">Add Listing</a>
                </li>
                <li class="nav-item"> 
                    <a class="nav-link" href="./adminfunctions/admin.php">Admin Controls</a>
                </li>';
            } else {
                // User is logged in but not admin
            echo '<li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./adminFunctions/addListing.php">Add Listing</a>
                </li>                
                <li>
                    <a class ="nav-link" href="./adminFunctions/managePersonalListings.php">Manage My Listings </a>
                </li>';
            }
        ?>

            
        
        <li class="nav-item">
            <a href = "cart.php" class="nav-link enabled" ><i class="fa fa-shopping-cart" aria-hidden="true"></i><sup> <?php cartCount()?> </sup></a>
        </li>
        <li class="nav-item">
            <a class="nav-link disabled">Total Price: R<?php getTotalCartPrice();?></a>
        </li>
      </ul>
      <form class="d-flex" role="search" action = "" method = "get">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" name = "search_data">
        <input class="btn btn-outline-success" type="submit" value="Search" name = "search_data_product">
      </form>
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
                <a class='nav-link' href='./Includes/UserFunctions/logout.php'>Logout</a>
            </li>";
        } else {
            echo "
            <li class='nav-item'>
                <a class='nav-link' href='#'>Welcome, Guest</a>
            </li>
            <li class='nav-item'>
                <a class='nav-link' href='./Includes/UserFunctions/login.php'>Login</a>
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

<!-- cart details -->
<!-- table --> 
 <div class="container">
    <div class="row">
        <table class="table text-center ">
            
                <!-- fetch dyanmic data from database -->
                <?php
                   global $con; 
          if (isset($_SESSION['userName'])) {        
    $username = $_SESSION['userName'];
    $user_query = "SELECT accountID FROM users WHERE userName='$username'";
    $user_result = mysqli_query($con, $user_query);
    $user_row = mysqli_fetch_assoc($user_result);
    $userID = $user_row['accountID'];
    $_SESSION['userID'] = $userID;

                    $totalPrice=0;
                    $cart_query = "SELECT * FROM `cart` WHERE userID = '$userID'";
                    $result_query = mysqli_query($con, $cart_query);
                    $resultCount = mysqli_num_rows($result_query);
                    if ($resultCount <= 0) {
                        echo "<h2 class='text-center text-danger'>Your cart is empty</h2>";
                        echo "<a href = 'index.php' class = 'btn btn-info px-3 my-3 w-250px align-center'>Continue Shopping</a>";
                        exit();
                    }
                    else {
                        echo "
                            <thead>
                <tr>
                    <th>Listing Title</th>
                    <th>Listing front Image</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Remove</th>
                    <th>Operation</th>
                </tr>
            </thead>
            <tbody>";
                    while ($row = mysqli_fetch_array($result_query)) {
                    $productID = $row['productID'];
                    $select_products = "SELECT * FROM `listings` WHERE listingID = $productID";
                    $result_products = mysqli_query($con, $select_products);
                    
                        while ($row_product_price = mysqli_fetch_array($result_products)) {
                            $productPrice = array($row_product_price['price']);
                            $productID = $row_product_price['listingID'];
                            $priceTable= $row_product_price['price'];
                            $productTitle = $row_product_price['name']; 
                            $productImage = $row_product_price['image1'];
                            $productCategoryID = $row_product_price['categoryID'];

                            $selectCategory = "SELECT * FROM `categories` WHERE categoryID = {$row_product_price['categoryID']}";
                            $resultCategory = mysqli_query($con, $selectCategory);
                            
                            while ($row_category = mysqli_fetch_array($resultCategory)) {
                                $categoryName = $row_category['categoryName'];
                            }
                            $productValues = array_sum($productPrice);
                            // $productValues = $productValues * $row['quantity'];
                            $productValues = round($productValues, 2);            

                            $totalPrice += $productValues; 
                  echo "      
                  

                <tr>
                    <td>$productTitle</td>
                    <td>
                        <img src='./listingImages/$productImage' alt='' style='max-height:150px; max-width:150px;' class='img-fluid'>
                    </td>
                    <td>$priceTable</td>
                    <td class='align-middle text-center'>
                        <p class = 'align-middle text-center'>$categoryName</p> 
                    </td>

                    <td class='align-middle text-center'>
                        <a href='javascript:void(0);' class='text-danger' onclick='confirmRemove($productID)'><i class='fa fa-trash'></i></a>
                    
                    <td>
                        <button class = 'btn btn-info'>Update</button>
                        <a href = 'listingDetails.php?listingID=$productID'><button class = 'btn bg-secondary btn-info'>View Listing</button></a>
                    </td>

                </tr>";
                 
                        }
                }
            
            echo "
            </tbody>
        </table>

        
        <div class='d-flex justify-content-end'>
            
            <h4 class = 'px-3 my-3'>Total: <strong class = 'text-info'> R$totalPrice </strong></h4>
            <a href = './Includes/UserFunctions/checkout.php' class = 'btn btn-info px-3 my-3'>Check Out</a>
            <a href = 'index.php' class = 'btn bg-secondary btn-info px-3 my-3'>Continue Shopping</a>
        </div>
    </div>
 </div>";   
            }   
        } else { 
            echo "<h2 class='text-center text-danger'>Please log in to view your cart</h2>";
            echo "<a href = './Includes/UserFunctions/login.php' class = 'btn btn-info px-3 my-3'>Login</a>";
        }                 
                ?>

<script>
function confirmRemove(productID) {
    if (confirm('Are you sure that you want to remove the item from the cart?')) {
        window.location.href = 'cart.php?remove=' + productID;
    }
}
</script>

                <?php
                function removeItem() { 
                global $con; 

                if(isset($_GET['remove'])) {
                    $removeID = $_GET['remove'];
                    $delete_query = "DELETE FROM `cart` WHERE productID = '$removeID'";
                    $run_delete = mysqli_query($con, $delete_query);
                    if ($run_delete) {
                        echo "<script>alert('Item removed from cart.'); window.location.href='cart.php';</script>";
                        exit();
                    }
                }
            }
            // Call the function to handle removal if needed
            removeItem();
                ?>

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