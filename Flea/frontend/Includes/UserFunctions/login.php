<?php
include('../connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['userName'])) {
    header('Location: index.php');
    exit();
}


include('../../Function/commonFucntions.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

     <!-- Bootstrap CSS --> 
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" 
        rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" 
        crossorigin="anonymous">

        <style> 
        body {
        overflow-x:hidden;
        }
        </style>
</head>

<body>
    <div class="container-fluid mx-auto">
        <h2 class="text-center">
            User Login
        </h2>

        <div class="row align-items-center justify-content-center d-flex">
            <div class="lg012 col-xl-6">
                <form action="" method = "post" enctype = "multipart/form-data" class = "mx-auto">
                    <div class="form-outline ">

                        <label for="UserIdentifier" class =" form-label ">Identification</label>
                        <input type="text" name="user_useridentifier" id="UserIdentifier" class="form-control mb-4" required placeholder="Enter username, email address or phone number">

                        <label for="userPassword" class="form-label">Password</label>
                        <input type="password" class="form-control mb-4" name = "user_password" id="userPassword" required placeholder="Enter password">

                        <input type="submit" class="btn btn-info my-3 px-5" name = "user_login" value="Login">
                        <p class="small">Don't have an account? <a href="registration.php">Register</a></p>

                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>

<?php 
if (isset($_POST['user_login'])) {
    $userIdentifier = $_POST['user_useridentifier'];
    $password = $_POST['user_password'];
    $user_ip = getIPAddress();

    // Attempt login by matching userIdentifier to email, username, or phone
    $queries = [
        "SELECT * FROM `users` WHERE email = '$userIdentifier'",
        "SELECT * FROM `users` WHERE userName = '$userIdentifier'",
        "SELECT * FROM `users` WHERE phonenumber = '$userIdentifier'"
    ];

    $userRow = null;

    foreach ($queries as $query) {
        $result = mysqli_query($con, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $userRow = mysqli_fetch_assoc($result);
            break; // Found a match, exit loop
        }
    }

    if (!$userRow) {
        echo "<script>alert('No matching user found. Please check your credentials.')</script>";
    } else {
        if (isset($userRow['password']) && password_verify($password, $userRow['password'])) {
            $_SESSION['userName'] = $userRow['userName'];
            $_SESSION['accountID'] = $userRow['accountID'];
            $_SESSION['adminStatus'] = $userRow['adminStatus'];
            $_SESSION['profileImage'] = $userRow['profileImage'];
            echo "<script>alert('Successfully logged in');</script>";
            echo "<script>window.open('../../index.php', '_self');</script>";
            
        } else {
            echo "<script>alert('Incorrect password.')</script>";
        }
    }
}
?>
