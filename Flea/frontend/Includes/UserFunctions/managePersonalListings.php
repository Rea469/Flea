<!--php connection--> 
<?php 
include('../connection.php');
if (session_status() === PHP_SESSION_NONE) {
    echo "<script>window.open('./Includes/UserFunctions/login.php');</script>";
    session_start();
}

include('../../Function/commonFucntions.php');
?>

<!DOCTYPE html> 
<html lang = "en"> 
    <head>
        <meta charset = "UTF-8"> 
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0"> 
        
        <title>Homepage</title> 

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
.logo {
    height: 100px;
    width: 100px;
    border-radius: 50%;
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
                    <a class="nav-link active" aria-current="page" href="../../adminFunctions/addListing.php">Add Listing</a>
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
                <a class='nav-link' href='logout.php'>Logout</a>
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

<body>
<?php
include('../connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $con;


if (!isset($_SESSION['accountID'])) {
    echo "<h4 class='text-danger text-center'>You must be logged in to view your listings.</h4>";
    exit();
}
$loggedInUser = (int)$_SESSION['accountID']; 


echo "<h3 class= 'text-center'>Manage My Listings</h3>";



// Updated query with JOIN to get poster username and ID
$select_query = "
    SELECT listings.*, users.userName, users.accountID, categories.categoryName 
    FROM listings
    JOIN users ON listings.accountID = users.accountID
    JOIN categories ON listings.categoryID = categories.categoryID
    WHERE listings.accountID = $loggedInUser
    ORDER BY listings.dateAdded DESC
";

$result_query = mysqli_query($con, $select_query);
$row_count = mysqli_num_rows($result_query);

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']); // Sanitize input
    $delete_query = "DELETE FROM `listings` WHERE listingID = $delete_id";
    $result_delete = mysqli_query($con, $delete_query);

    if ($result_delete) {
        echo "<script>alert('Category deleted successfully.')</script>";
        echo "<script>window.location.href='admin.php?ViewListings?delete=$delete_id';</script>"; // reload page
    } else {
        echo "<script>alert('Failed to delete listing.')</script>";
    }
}

if ($row_count > 0) {
    echo "
    <table class='table table-bordered table-hover'>
        <thead class='thead-dark'>
            <tr>
                <th>Poster</th>
                <th>Listing ID</th>
                <th>Title</th>
                <th>Date Posted</th>
                <th>Photo</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
    ";

    while ($row = mysqli_fetch_assoc($result_query)) {
        $listingID = $row['listingID'];
        $productTitle = $row['name'];
        $productDescription = $row['description'];
        $productPrice = number_format($row['price'], 2);
        $productCategory = $row['categoryName'];
        $productImage = $row['image1'];
        $productDate = $row['dateAdded'];
        $posterName = $row['userName'];
        $posterID = $row['accountID'];

        echo "
            <tr>
                <td>$posterName (ID: $posterID)</td>
                <td>$listingID</td>
                <td>$productTitle</td>
                <td>$productDate</td>
                <td><img src= '../../images/$productImage' alt=$productImage style = 'max-height:150px; max-width:150px' ></td>
                <td>R $productPrice</td>                
                <td>$productCategory</td>
                <td>
                    <a href='../listingDetails.php?listingID=$listingID' class='btn btn-secondary btn-sm mb-1'>View</a>
                    <a href='updateListing.php?listingID=$listingID' class='btn btn-info btn-sm mb-1'>Update</a>
                    <a href='admin.php?ViewListings=1&delete=$listingID' 
                       class='btn btn-danger btn-sm' 
                       onclick=\"return confirm('Are you sure you want to delete this listing?');\">Delete</a>

                </td>
            </tr>
        ";
    }

    echo "
        </tbody>
    </table>";
} else {
    echo "<h2 class='text-center text-danger mx-auto'>You dont have any Listings up on the website</h2>";
}
?>

<script>
function confirmRemove(listingID) {
    if (confirm('Are you sure you want to remove this listing?')) {
        window.location.href = '?remove=' + listingID;
    }
}
</script>


<?php
function removeItem() { 
    global $con; 

    if (isset($_GET['remove'])) {
        $listingID = (int)$_GET['remove'];
        $accountID = (int)$_SESSION['accountID']; // Only allow deletion of own listing

        // Ensure the listing belongs to the logged-in user
        $check_stmt = $con->prepare("SELECT listingID FROM listings WHERE listingID = ? AND accountID = ?");
        $check_stmt->bind_param("ii", $listingID, $accountID);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $delete_stmt = $con->prepare("DELETE FROM listings WHERE listingID = ?");
            $delete_stmt->bind_param("i", $listingID);
            if ($delete_stmt->execute()) {
                echo "<script>alert('Item removed from website.'); 
                window.location.href='admin.php?managePersonalListings';</script>";
                exit();
            } else {
                echo "<script>alert('Failed to delete item.');</script>";
            }
        } else {
            echo "<script>alert('Invalid operation. This listing does not belong to you.');</script>";
        }
    }
}

removeItem();
?>

<?php 
include('../footer.php'); 
?>
    




    <!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" 
crossorigin="anonymous"></script>

<script src = "listingAnimation.js"></script> 
</body> 
</html> 
