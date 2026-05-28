<?php
include('../Includes/connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $con; 

echo"<h3 class = 'text-center'> Manage Categories</h3>";

$select_query = "SELECT * FROM `categories`"; 
$result_query = mysqli_query($con, $select_query);
$row_count = mysqli_num_rows($result_query);

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']); // Sanitize input
    $delete_query = "DELETE FROM `categories` WHERE categoryID = $delete_id";
    $result_delete = mysqli_query($con, $delete_query);

    if ($result_delete) {
        echo "<script>alert('Category deleted successfully.')</script>";
        echo "<script>window.location.href='admin.php?ViewCategories?delete=$delete_id';</script>"; // reload page
    } else {
        echo "<script>alert('Failed to delete category.')</script>";
    }
}

if ($row_count > 0) {
    echo "
    <table class='table table-bordered table-hover'>
        <thead class='thead-dark'>
            <tr>
                <th>Category ID</th>
                <th>Category Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
    ";

    while ($row = mysqli_fetch_assoc($result_query)) {
        $categoryID = $row['categoryID'];
        $categoryName = $row['categoryName'];
        

        echo "
            <tr>
                <td>$categoryID</td>
                <td>$categoryName</td>
                <td>
                    <a href='admin.php?ViewCategories=1&delete=$categoryID' 
                       class='btn btn-danger btn-sm' 
                       onclick=\"return confirm('Are you sure you want to delete this category?');\">Delete</a>
                </td>
            </tr>
        ";
    }

    echo "
        </tbody>
    </table>";
} else {
    echo "<h2 class='text-center text-danger mx-auto'>Sorry. There are no categories in the database.</h2>";
}


?>