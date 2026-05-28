<?php

include('../Includes/connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(isset($_POST ['productSubmission'])) {

if (!isset($_SESSION['userName'])) {
    echo "<script>alert('You must be logged in to post a listing.'); window.location.href='../index.php';</script>";
    exit();
}

$userName = $_SESSION['userName'];

// Fetch user info from database
$userQuery = "SELECT * FROM users WHERE userName = '$userName'";
$userResult = mysqli_query($con, $userQuery);
$userRow = mysqli_fetch_assoc($userResult);

if (!$userRow) {
    echo "<script>alert('User data not found.')</script>";
    exit();
}

$username = $userRow['userName'];
$UserID = $userRow['accountID'];
$userPhone = $userRow['phonenumber'];
$userCity = $userRow['city']; 


$productTitle = mysqli_real_escape_string($con, $_POST['productTitle']);
$productDescription = mysqli_real_escape_string($con, $_POST['productDescription']);
$productCategory = $_POST['productCategory'];
$productPrice = $_POST['productPrice'];

//image insertion
$productImage1 = $_FILES['productImage1']['name'];
$productImage2 = $_FILES['productImage2']['name'];
$productImage3 = $_FILES['productImage3']['name'];
//image temporary name
$productImageTemp1 = $_FILES['productImage1']['tmp_name'];
$productImageTemp2 = $_FILES['productImage2']['tmp_name'];
$productImageTemp3 = $_FILES['productImage3']['tmp_name'];


if ($productTitle == '' or $productDescription == '' or $productCategory == '' or $productPrice == '' or $productImage1 == '' or
 $productImage2 == '' or $productImage3 == '') {
    echo "<script>alert('Please fill all the fields')</script>";
    exit();
} else if ($productPrice < 0 or $productPrice == '') {
    echo "<script>alert('Price field cannot be negative or empty')</script>";
    exit();
} else if ($productImage1 == '' or $productImage2 == '' or $productImage3 == '') {
    echo "<script>alert('Please upload all images')</script>";
    exit();
}
else if ($productDescription == '') {
    echo "<script>alert('Please fill the product Desription')</script>";
    exit();
} else if ($productCategory == '') {
    echo "<script>alert('Please select a category')</script>";
    exit();
}
else {
    
    move_uploaded_file($productImageTemp1, "../listingImages/$productImage1");
    move_uploaded_file($productImageTemp2, "../listingImages/$productImage2");
    move_uploaded_file($productImageTemp3, "../listingImages/$productImage3");
    

    //insert query
    $insert_query = "insert into `listings` (name, description, categoryID, price, image1, image2, image3, dateAdded, userName, AccountID, city, phoneNumber) values ('$productTitle', '$productDescription', 
    '$productCategory', '$productPrice', '$productImage1', '$productImage2', '$productImage3', NOW(), '$username', '$UserID', '$userCity', '$userPhone')";
    $result_query = mysqli_query($con, $insert_query);
    if ($result_query) {
        echo "<script>alert('Listing has been inserted successfully'); window.location.href='../index.php';</script>";
    }
    exit();
}}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Listing</title>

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

</head>
<body>
    
</body class = "bg-light">
    <div class="container mt-3">
        <h1 class="text-center">
            Insert your Listing
        </h1>

        <form action= "" method = "post" enctype = "multipart/form-data"> 
            <!-- Product title -->
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="productTitle" class="form-label">Title</label>
                <input type="text" id="productTitle" name = "productTitle" class="form-control" placeholder = "Enter product title" autocomplete = "off" required>
            </div>
            <!-- Product description -->
              <div class="form-outline mb-4 w-50 m-auto">
                <label for="productDescription" class="form-label">Description</label>
                <input type="text" id="productDescription" name = "productDescription" class="form-control" placeholder = "Enter product Description" autocomplete = "off" required>
            </div>

            <!-- categories --> 
            <div class="form-outline mb-4 w-50 m-auto">
                <select name = "productCategory" id = "" class = "form-select">
                    <option value = "">Select a category</option>
                    <?php
                        $select_query = "Select * from `categories`";
                        $result_query = mysqli_query ($con, $select_query);
                        while($row = mysqli_fetch_assoc($result_query)){ 
                            $category_title = $row['categoryName'];
                            $category_ID = $row['categoryID'];
                            echo " <option value = '$category_ID'>$category_title</option>";
                        }
                    ?>
                    
                </select>                    
            </div>
            
            <!-- Image insert -->
              <div class="form-outline mb-4 w-50 m-auto">
                <label for="productImage1" class="form-label">First image</label>
                <input type="file" id="productImage1" name = "productImage1" class="form-control" required>
            </div>
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="productImage2" class="form-label">Second image</label>
                <input type="file" id="productImage2" name = "productImage2" class="form-control">
            </div>
            <div class="form-outline mb-4 w-50 m-auto">
                <label for="productImage3" class="form-label">Third image</label>
                <input type="file" id="productImage3" name = "productImage3" class="form-control">
            </div>

            <!-- Product price -->
              <div class="form-outline mb-4 w-50 m-auto">
                <label for="productPrice" class="form-label">Price</label>
                <input type="text" id="productPrice" name = "productPrice" class="form-control" placeholder = "Enter product Price" autocomplete = "off" required>
            </div>

            <!-- Product submission -->
              <div class="form-outline mb-4 w-50 m-auto">
                <input type="submit" name = "productSubmission" class="btn btn-info mb-3 p-3" value = "Post Listing">
            </div>



            
        </form>
    </div>
</html>