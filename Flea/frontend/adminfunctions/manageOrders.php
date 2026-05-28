<?php
include('../Includes/connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $con; 

echo "<h3 class='text-center'>Manage Orders</h3>";

$userInfoQuery = "SELECT * FROM `users`";
$result_userInfo = mysqli_query($con, $userInfoQuery);
$userUserCount = mysqli_num_rows($result_userInfo);
$rowUser = mysqli_fetch_assoc($result_userInfo);

$username = $rowUser['userName']; 

$select_query = "SELECT * FROM `orders`ORDER BY 
  CASE 
    WHEN orderStatus = 'Awaiting Confirmation' THEN 0
    ELSE 1
  END,
  orderStatus ASC, 
  orderDate DESC;"; 
$result_query = mysqli_query($con, $select_query);
$row_count = mysqli_num_rows($result_query);



$i = 0;
if ($row_count > 0) {
    echo "
    <table class='table table-bordered table-hover'>
        <thead class='thead-dark'>
            <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Order Date</th>
                <th>Total Price (R)</th>
                <th>Payment Method</th>
                <th>Bank</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
    ";

    while ($row = mysqli_fetch_assoc($result_query)) {

        $orderID = $row['orderID'];
        $userID = $row['userID'];
        $orderDate = $row['orderDate'];
        $paymentMethod = $row['paymentMethod'];
        $totalPrice = $row['price'];
        $status = $row['orderStatus'];
        $bank = $row['bank'];

        if ($bank == '') {
                    $bank = 'N/A'; // If no bank is specified, show N/A
                }

        echo "
            <tr>
                <td>$orderID</td>
                <td>$userID</td>
                <td>$orderDate</td>
                <td>$totalPrice</td>
                <td>$paymentMethod</td>
                <td>$bank</td>
                ";
            if ($status == 'Awaiting Confirmation') {
                echo "<td>
                    <a href='admin.php?manageOrders=1&approve=$orderID' 
                       class='btn btn-secondary btn-sm' 
                       onclick=\"return confirm('Are you sure you want to APPROVE this order?');\">Approve</a>
                    <a href='admin.php?manageOrders=1&decline=$orderID' 
                       class='btn btn-danger btn-sm' 
                       onclick=\"return confirm('Are you sure you want to DECLINE this order?');\">Decline</a>
                </td>
            </tr>"; }

            else if ($status == 'Approved') {
                echo "<td>
                    Approved
                </td> </tr>";} 
                else { 
                echo "<td>
                    Declined
                </td> </tr>";
                }
            $i++;
    }

    echo "
        </tbody>
    </table>";
} else {
    echo "<h4 class='text-center'>No orders found.</h4>";
}

if (isset($_GET['approve'])) {
    $approve_id = intval($_GET['approve']);
    $approve_query = "UPDATE `orders` SET orderStatus = 'Approved' WHERE orderID = $approve_id";
    $result_approve = mysqli_query($con, $approve_query);

    if ($result_approve) {
        echo "<script>alert('Order approved successfully.')</script>";
        echo "<script>window.location.href='admin.php?manageOrders=1';</script>"; // reload page
    } else {
        echo "<script>alert('Failed to approve order.')</script>";
    }
}

if (isset($_GET['decline'])) {
    $decline_id = intval($_GET['decline']);
    $decline_query = "UPDATE `orders` SET orderStatus = 'Declined' WHERE orderID = $decline_id";
    $result_decline = mysqli_query($con, $decline_query);

    if ($result_decline) {
        echo "<script>alert('Order declined successfully.')</script>";
        echo "<script>window.location.href='admin.php?manageOrders=1';</script>"; // reload page
    } else {
        echo "<script>alert('Failed to decline order.')</script>";
    }
}

?> 