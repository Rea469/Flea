<?php 

include('../connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../../Function/commonFucntions.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>

     <!-- Bootstrap CSS --> 
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" 
        rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" 
        crossorigin="anonymous">

    
</head>

<body>
    <div class="container-fluid mx-auto">
        <h2 class="text-center">
            Registration Page
        </h2>

        <div class="row align-items-center justify-content-center d-flex">
            <div class="lg012 col-xl-6">
                <form action="" method = "post" enctype = "multipart/form-data" class = "mx-auto">
                    <div class="form-outline ">

                        <label for="Userfirstname" class =" form-label ">First name</label>
                        <input type="text" name="user_firstname" id="Userfirstname" class="form-control mb-4" required placeholder="Enter first name">

                        <label for="Userlastname" class="form-label">Last name</label>
                        <input type="text" class="form-control mb-4" name = "user_surname" id="Userlastname" required placeholder="Enter last name">

                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control mb-4" name = "user_username" id="username" required placeholder="Enter username">

                        <label for="userEmail" class="form-label ">Email</label>
                        <input type="text" class="form-control mb-4" name = "user_email" id="userEmail" required placeholder="Enter email (example@email.com)"
                        pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}">

                        <label for="userPhonenumber" class="form-label">Phonenumber</label>
                        <input type="text" class="form-control mb-4" name = "user_phonenumber" id="userPhonenumber" required placeholder="Enter phone number">

                        <label for="userCity" class="form-label">City</label>
                        <input type="text" class="form-control mb-4" name = "user_city" id="userCity" required placeholder="Enter city">

                        <label for="userPassword" class="form-label">Password</label>
                        <input type="password" class="form-control mb-4" name = "user_password" id="userPassword" required placeholder="Password must be 8 characters minimum, with at least one uppercase letter, one lowercase letter, one number, and one special character"
                        pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$">

                        <label for="confirm-userPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control mb-4" name = "confirm_user_password" id="confirm-userPassword" required placeholder="Confirm password">

                        <label for="userImage" class="form-label">Insert Image</label>
                        <input type="file" class="form-control mb-4" name = "user_image" id="userImage" required>

                        <input type="submit" class="btn btn-info my-3 px-5" name = "user_registration" value="Register">
                        <p class="small">Already have an account? <a href="login.php">Login</a></p>

                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>

<?php 
if(isset($_POST['user_registration'])) {
    $userFirstname = mysqli_real_escape_string($con, $_POST['user_firstname']);
    $userSurname =  mysqli_real_escape_string($con, $_POST['user_surname']);
    $userName =  mysqli_real_escape_string($con, $_POST['user_username']);
    $email =  mysqli_real_escape_string($con, $_POST['user_email']);
    $phonenumber = $_POST['user_phonenumber'];
    $city =  $_POST['user_city'];
    $password = $_POST['user_password'];
    $hash_password = password_hash($password, PASSWORD_DEFAULT); // Hashing the password
    $confirm_password = $_POST['confirm_user_password'];
    $user_image = $_FILES['user_image']['name'];
    $user_image_tmp = $_FILES['user_image']['tmp_name'];
    $user_ip = getIPAddress();

    $selectEmail_query = "SELECT * FROM `users` WHERE email = '$email'";
    $selectUsername_query = "SELECT * FROM `users` WHERE  userName = '$userName'";
    $selectPhone_query = "SELECT * FROM `users` WHERE phoneNumber = '$phonenumber'";
    $resultEmail_select = mysqli_query($con, $selectEmail_query);
    $resultUsername_select = mysqli_query($con, $selectUsername_query);
    $resultPhone_select = mysqli_query($con, $selectPhone_query);
    $numberEmail = mysqli_num_rows($resultEmail_select);
    $numberUsername = mysqli_num_rows($resultUsername_select);
    $numberPhone = mysqli_num_rows($resultPhone_select);
    if ($numberPhone > 0) {
        echo "<script>alert('There is already an account with this phone number. Please try again.')</script>";
        exit();        
    } 
    else if ($numberEmail > 0) { 
        echo "<script>alert('This email is already registered. Please try logging in or use a different email.')</script>";
        exit();
    }
    else if ($numberUsername > 0) {
        echo "<script>alert('This username already exists. Please try a different username or logging in.')</script>";
        exit();
    }
    else if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match. Please try again.')</script>";
        exit();
    }
    else{

        move_uploaded_file($user_image_tmp, "../userImages/$user_image");
        $insert_query = "INSERT INTO `users` (firstname, surname, userName, email, phoneNumber, city, password, profileImage, userIP) 
        VALUES ('$userFirstname', '$userSurname', '$userName', '$email', '$phonenumber', '$city', '$hash_password', '$user_image', '$user_ip')";

        $sqlExecute = mysqli_query($con, $insert_query);
        if ($sqlExecute) {
            echo "<script>alert('Registration successful!')</script>";
            echo "<script>window.open('login.php', '_self')</script>";
        } else {
            echo "<script>alert('Registration failed. Please try again.')</script>";
        }
    }

    //selecting cart items
    //get user ID function
    //$userID = $_row ['userID'];

    $selectCartItems = "SELECT * FROM `cart` WHERE userID = '$userID'";
    $resultCartItems = mysqli_query($con, $selectCartItems);
    $count = mysqli_num_rows($resultCartItems);
    if ($count > 0) { 
        $_SESSION['userName'] = $userName; 
        echo "<script>alert('You have items in your cart. Please proceed to checkout.')</script>";
        echo "<script>window.open('checkout.php', '_self')</script>";
    }
    else { 
        echo "<script>window.open('../index.php', '_self')</script>";
    }


}
?> 