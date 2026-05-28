<?php
include('../Includes/connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $con;

echo "<h3 class= 'text-center'>Manage User listings</h3>";

// Updated query with JOIN to get poster username and ID
$select_query = "
    SELECT listings.*, users.userName, users.accountID, categories.categoryName 
    FROM listings 
    JOIN users ON listings.accountID = users.accountID
    JOIN categories ON listings.categoryID = categories.categoryID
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
        $productID = $row['listingID'];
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
                <td>$productID</td>
                <td>$productTitle</td>
                <td>$productDate</td>
                <td><img src= '../images/$productImage' alt=$productImage style = 'max-height:150px; max-width:150px' ></td>
                <td>R $productPrice</td>                
                <td>$productCategory</td>
                <td>
                    <a href='../listingDetails.php?listingID=$productID' class='btn btn-secondary btn-sm mb-1'>View</a>
                    <a href='updateListing.php?listingID=$productID' class='btn btn-info btn-sm mb-1'>Update</a>
                     <a href='admin.php?ViewListings=1&delete=$productID' 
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
    echo "<h2 class='text-center text-danger mx-auto'>Sorry. There are no listings in the database.</h2>";
}
?>