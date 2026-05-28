<?php
include('../Includes/connection.php');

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
                <td><img src= '../images/$productImage' alt=$productImage style = 'max-height:150px; max-width:150px' ></td>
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
