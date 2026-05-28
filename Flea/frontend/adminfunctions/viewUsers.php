<?php
include('../Includes/connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $con; 

echo"<h3 class = 'text-center'> Manage users</h3>";

$select_query = "SELECT * FROM `users`"; 
$result_query = mysqli_query($con, $select_query);
$row_count = mysqli_num_rows($result_query);

if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']); // Sanitize input
    $delete_query = "DELETE FROM `users` WHERE accountID= $delete_id";
    $result_delete = mysqli_query($con, $delete_query);

    if ($result_delete) {
        echo "<script>alert('Category deleted successfully.')</script>";
        echo "<script>window.location.href='admin.php?viewUsers?delete=$delete_id';</script>"; // reload page
    } else {
        echo "<script>alert('Failed to delete listing.')</script>";
    }
}


if ($row_count > 0) {
    echo "
    <table class='table table-bordered table-hover'>
        <thead class='thead-dark'>
            <tr>
                <th>User ID</th>
                <th>User Image</th>
                <th>Username</th>
                <th>Fullname</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>City</th>
                <th>Admin Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
    ";

    while ($row = mysqli_fetch_assoc($result_query)) {
        $userID = $row['accountID'];
        $userImage = $row['profileImage'];
        $userName = $row['userName'];
        $userFirstname = $row['firstname'];
        $userLastname = $row['surname'];
        $userEmail = $row['email'];
        $userPhoneNumber = $row['phonenumber']; 
        $userCity = $row['city'];       
        $userAdminStatus = $row['adminStatus'];

        if ($userAdminStatus == 1) { 
            $userAdminStatus = "Administrator";
        } else { 
            $userAdminStatus = "Not Admin";
        }

        if ($userID == $_SESSION['accountID']) {
            $userAdminStatus = "You";
        }
        echo "
            <tr>
                <td>$userID</td>
                <td><img src = '../Includes/userImages/$userImage' style = 'max-height:150px; max-width:150px;' alt = 'User profile image'></td>
                <td>$userName</td>
                <td>$userFirstname $userLastname</td>
                <td>$userEmail</td>
                <td>$userPhoneNumber</td>   
                <td>$userCity</td>             
                <td>$userAdminStatus</td>
                <td>
                    <a href='' class='btn btn-secondary btn-sm mb-1'>View</a>
                    <a href='' class='btn btn-info btn-sm mb-1'>Update</a>
                    <a href='admin.php?viewUsers=1&delete=$userID' 
                       class='btn btn-danger btn-sm' 
                       onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a>
                </td>
            </tr>
        ";
    }

    echo "
        </tbody>
    </table>";
} else {
    echo "<h2 class='text-center text-danger mx-auto'>Sorry. There are no users in the database.</h2>";
}


?>