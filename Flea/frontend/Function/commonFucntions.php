<?php 


include(__DIR__ . '/../Includes/connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//homepage products
function getAllListings() { 
    global $con;

    if(!isset($_GET['categories'])) {
        

        $select_query = "Select * from `listings` order by rand()";
        $result_query = mysqli_query($con,$select_query);
        while ($row = mysqli_fetch_assoc($result_query)) { 
        $productID = $row['listingID'];
        $productTitle = $row ['name']; 
        $productDescription = $row ['description'];
        $productPrice = $row ['price'];
        $productImage1 = $row ['image1'];
        $productImage2 = $row ['image2'];
        $productImage3 = $row ['image3'];
        $productCategory = $row ['categoryID'];
        $productDate = $row ['dateAdded'];
        echo "<div class='col-md-4 mb-2'>
                <div class='card' style='width: 25rem; height: 30rem;'>
                    <img src='./listingImages/$productImage1' class='card-img-top' alt='...'>
                    <div class='card-body'>
                        <h5 class='card-title'>$productTitle</h5>
                        <p class='card-text'>$productDescription</p>
                        <br/> 
                        <p class='card-text'>Price:R$productPrice</p>
                       <a href='listingDetails.php?listingID=$productID' class='btn btn-primary by-5'>More information</a>
                       <a href='index.php?add_to_cart=$productID' class='btn btn-secondary by-5'>Add to cart</a>
                    </div>
                </div>
            </div> "; 
                }   
        }    
}


//homepage categories
function getCategories(){
    global $con;
    $select_category = "Select *from `categories`";
    $result_category = mysqli_query($con, $select_category);
    $row_data = mysqli_fetch_assoc($result_category);
         
    $category_title = $row_data['categoryName'];
        $category_id = $row_data['categoryID'];
        echo "<li class = 'nav-item'> 
        <a href = 'index.php' class = 'nav-link text-light'>View All listings</a>";
        echo " <li class = 'nav-item mx-5'>
        <a href = 'index.php?category=$category_id' class = 'nav-link text-light'>$category_title</a>
        </li>";

    while ($row_data = mysqli_fetch_assoc($result_category)) {
        $category_title = $row_data['categoryName'];
        $category_id = $row_data['categoryID'];
        echo " <li class = 'nav-item mx-5'>
        <a href = 'index.php?category=$category_id' class = 'nav-link text-light'>$category_title</a>
        </li>";
    } 
}

//filtered category

function getAllListedCategoryItems (){
   global $con;

    if(isset($_GET['category'])) {

        $category_id = $_GET['category'];
        $select_query = "Select * from `listings` where categoryID = $category_id order by rand()"; ;
        $row_count = mysqli_num_rows(mysqli_query($con, $select_query));
        if($row_count > 0) {
        
            $result_query = mysqli_query($con,$select_query);
            while ($row = mysqli_fetch_assoc($result_query)) { 
                $productID = $row['listingID'];
                $productTitle = $row ['name']; 
                $productDescription = $row ['description'];
                $productPrice = $row ['price'];
                $productImage1 = $row ['image1'];
                $productImage2 = $row ['image2'];
                $productImage3 = $row ['image3'];
                $productCategory = $row ['categoryID'];
                $productDate = $row ['dateAdded'];
                echo "<div class='col-md-4 mb-2'>
                        <div class='card' style='width: 18rem;'>
                            <img src='./listingImages/$productImage1' class='card-img-top' alt='...'>
                            <div class='card-body'>
                                <h5 class='card-title'>$productTitle</h5>
                                <p class='card-text'>$productDescription</p>
                                <br/> 
                                <p class='card-text'>Price:R$productPrice</p>
                                <a href='listingDetails.php?productID=$productID' class='btn btn-primary'>More information</a>
                                <a href='index.php?add_to_cart=$productID' class='btn btn-secondary'>Add to cart</a>
                            </div>
                        </div>
                    </div> "; 
            }   
        }  else { 
            echo "<h2 class='text-center text-danger mx-auto'>Sorry. There are no products in this category</h2>";
        }
    }
}

//comeback and ensure that it works
function viewMoreInformation() { 
    global $con; 

    if(isset($_GET['listingID']) && is_numeric($_GET['listingID'])) {
    $listingID = $_GET['listingID'];

    $stmt = $con -> prepare ("SELECT * FROM `listings` WHERE listingID = ?");
    $stmt -> bind_param ("i", $listingID);
    $stmt -> execute(); 
    $result = $stmt -> get_result(); 

            while ($row = $result -> fetch_assoc()) { 
                $productID = $row['listingID'];
                $productTitle = $row ['name']; 
                $productDescription = $row ['description'];
                $productPrice = $row ['price'];
                $productImage1 = $row ['image1'];
                $productImage2 = $row ['image2'];
                $productImage3 = $row ['image3'];
                $productCategory = $row ['categoryID'];
                $productDate = $row ['dateAdded'];
                $userName = $row ['userName'];
                $userLocation = $row ['city'];
                $userPhoneNumber = $row ['phoneNumber'];

                $fetchQuery = "SELECT * FROM `categories` WHERE categoryID = $productCategory";
                $resultQuery = mysqli_query($con, $fetchQuery);
                $rowCategory = mysqli_fetch_assoc($resultQuery);
                $categoryName = $rowCategory['categoryName'];
                echo "<div class='col-md-12 mb-2'>
                        <div class='card' style='width: 50rem;'>
                            <img src='./listingImages/$productImage1' class='card-img-top' alt='...'>
                            <img src='./listingImages/$productImage2' class='card-img-top' alt='...'>
                            <img src='./listingImages/$productImage3' class='card-img-top' alt='...'>
                            <div class='card-body'>
                                <h5 class='card-title'>$productTitle</h5>
                                <p class='card-text'>$productDescription</p>
                                <br/> 
                                <p class='card-text'>Price:R$productPrice</p>
                                <p class='card-text'>Category: $categoryName</p>
                                <p class='card-text'>Date added: $productDate</p>
                                <p class='card-text'>Seller name: $userName</p>
                                <p class='card-text'>Seller location: $userLocation</p>
                                <p class='card-text'>Seller phoneNumber: $userPhoneNumber</p>
                                <a href='index.php?add_to_cart=$productID' class='btn btn-secondary by-5'>Add to cart</a>
                                <a href='index.php' class='btn btn-primary by-5'>Back to explore</a>
                            </div>
                        </div>
                    </div> "; 
        }
    $stmt -> close(); 
    }else { 
    echo "<h2 class='text-center text-danger mx-auto'>Sorry something went wrong on our end.</h2>"; 
    }  
} 
//get search result 

function search() { 
    global $con; 

    
    if(isset($_GET['search_data_product'])) {

        
        $searchDataValue = $_GET['search_data'];
        $search_query = "Select * from `listings` where name like '%$searchDataValue%'";
        $result_query = mysqli_query($con,$search_query);
        $row_count = mysqli_num_rows(mysqli_query($con, $search_query));
        if($row_count <= 0) {
            echo "<h2 class='text-center text-danger mx-auto'>Sorry. There are no products with this name</h2>
            <p class = 'text-center text-danger mx-auto'>Please try again with different keywords</p>";
        } else {
            while ($row = mysqli_fetch_assoc($result_query)) { 
            $productID = $row['listingID'];
            $productTitle = $row ['name']; 
            $productDescription = $row ['description'];
            $productPrice = $row ['price'];
            $productImage1 = $row ['image1'];
            $productImage2 = $row ['image2'];
            $productImage3 = $row ['image3'];
            $productCategory = $row ['categoryID'];
            $productDate = $row ['dateAdded'];
            echo "<div class='col-md-4 mb-2'>
                    <div class='card' style='width: 25rem; height: 30rem;'>
                        <img src='./listingImages/$productImage1' class='card-img-top' alt='...'>
                        <div class='card-body'>
                            <h5 class='card-title'>$productTitle</h5>
                            <p class='card-text'>$productDescription</p>
                            <br/> 
                            <p class='card-text'>Price:R$productPrice</p>
                            <a href='listingDetails.php?productID = $productID' class='btn btn-primary by-5'>More information</a>
                            <a href='' class='btn btn-secondary by-5'>Add to cart</a>
                        </div>
                    </div>
                </div> "; 
            }   
        } 
    }
}

//get ip address
function getIPAddress() { 
    //checks whether the ip is from the share internet
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }

    //whether the ip is from the proxy
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { 
        $IP = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }

    //whether ip is from the remote address
    else { 
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

//cart function 
function cart() {
    if (isset($_GET['add_to_cart'])) {
        global $con; 

    if(isset($_SESSION['userName'])) {   
    $username = $_SESSION['userName'];
    $user_query = "SELECT accountID FROM users WHERE userName='$username'";
    $user_result = mysqli_query($con, $user_query);
    $user_row = mysqli_fetch_assoc($user_result);
    $userID = $user_row['accountID'];
    $_SESSION['userID'] = $userID;

        $get_listingID = $_GET['add_to_cart'];
        $select_query = "SELECT * FROM `cart` WHERE userID = '$userID' AND productID = $get_listingID";
        $result_query = mysqli_query($con, $select_query);
        
        $row_count = mysqli_num_rows(mysqli_query($con, $select_query));
        if($row_count > 0) {
            echo "<script>alert('This item is already available in your cart') </script>";
            echo "<script>window.open('index.php','_self') </script>";
        }
        else { 
            $insert_query = "INSERT INTO `cart` (productID, quantity, userID) VALUES ($get_listingID, 1, $userID)";
            $result_query = mysqli_query($con, $insert_query);
            echo "<script>alert('Item has been added to the cart') </script>";
            echo "<script>window.open('index.php','_self') </script>";
        }
    }}
}

//get cart item count
function cartCount () { 
        global $con; 

        if (isset ($_SESSION['userName'])) {
        
    $username = $_SESSION['userName'];
    $user_query = "SELECT accountID FROM users WHERE userName='$username'";
    $user_result = mysqli_query($con, $user_query);
    $user_row = mysqli_fetch_assoc($user_result);
    $userID = $user_row['accountID'];
    $_SESSION['userID'] = $userID;

        $select_query = "SELECT * FROM `cart` WHERE userID = '$userID'";
        $result_query = mysqli_query($con, $select_query);        
        $cartItems = mysqli_num_rows(mysqli_query($con, $select_query));      
        
    
    echo $cartItems;
        }
        else { 
            echo "Please log in to view your cart items";
        }
}

//total price 
function getTotalCartPrice () {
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
    while ($row = mysqli_fetch_array($result_query)) {
        $productID = $row['productID'];
        $select_products = "SELECT * FROM `listings` WHERE listingID = $productID";
        $result_products = mysqli_query($con, $select_products);
        while ($row_product_price = mysqli_fetch_array($result_products)) {
            $productPrice = array($row_product_price['price']);
            $productValues = array_sum($productPrice);
            $productValues = round($productValues, 2);
            

            $totalPrice += $productValues; 


        }

    }
    echo $totalPrice;
    return $totalPrice;
}
    else { 
        echo "0";
    }
}

function adminViewListings() {
    global $con;
    $select_query = "SELECT * FROM `listings`";
    $result_query = mysqli_query($con, $select_query);
    $row_count = mysqli_num_rows(mysqli_query($con, $select_query));
    if($row_count > 0) {
        while ($row = mysqli_fetch_assoc($result_query)) { 
            $productID = $row['listingID'];
            $productTitle = $row ['name']; 
            $productDescription = $row ['description'];
            $productPrice = $row ['price'];
            $productImage1 = $row ['image1'];
            $productImage2 = $row ['image2'];
            $productImage3 = $row ['image3'];
            $productCategory = $row ['categoryID'];
            $productDate = $row ['dateAdded'];
             echo "
                            <thead>
                <tr>
                    <th>Listing Title</th>
                    <th>Date Posted</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Remove</th>
                    <th>Operation</th>
                </tr>
            </thead>
            <tbody>";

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
                        <a href = 'listingDetails.php?listingID=<?php echo $productID; ?>'><button class = 'btn bg-secondary btn-info'>View Listing</button></a>
                    </td>

                </tr>";
                 
                        }
                
            
            echo "
            </tbody>
        </table>"; 
        } else { 
            echo "<h2 class='text-center text-danger mx-auto'>Sorry. There are no products in the database</h2>";
        }

}
?> 