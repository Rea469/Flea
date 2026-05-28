<?php
include('../connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//  $username = htmlspecialchars($_SESSION['userName']);
//  $userID = $_SESSION['accountID'];

// // Step 1: Fetch the current listing data
// $query = "SELECT * FROM users WHERE accountID = $userID";
// $result = mysqli_query($con, $query);
// $user = mysqli_fetch_assoc($result);

// if (!$user) {
//     echo "Failed to retrieve account information";
//     exit();
// }


if (!isset($_GET['accountID'])) {
    echo "failed to find account.";
    exit();
}

$userID = intval($_GET['accountID']);

// Step 1: Fetch the current listing data
$query = "SELECT * FROM users WHERE accountID = $userID";
$result = mysqli_query($con, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "user not found.";
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage account information</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Manage account</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label>Username</label>
        <input type="text" name="userName" value="<?= $user['userName'] ?>" class="form-control mb-2" required>

        <label>First Name</label>
        <textarea name="firstname" class="form-control mb-2" required><?= $user['firstname'] ?></textarea>

        <label>Last Name</label>
        <textarea name="lastname" class="form-control mb-2" required><?= $user['lastName'] ?></textarea>

        <label>Email</label>
        <textarea name="email" class="form-control mb-2" required><?= $user['email'] ?></textarea>

        <label>Phone Number </label>
        <textarea name="phonenumber" class="form-control mb-2" required><?= $user['phonenumber'] ?></textarea>

        <label>Location </label>
        <textarea name="city" class="form-control mb-2" required><?= $user['city'] ?></textarea>              

        <label>Current Image</label><br>
        <img src="../../userImages/<?= $user['profileImage'] ?>" width="150"><br>

        <label>Change Image</label>
        <input type="file" name="image1" class="form-control mb-2">

        <button type="submit" name="update" class="btn btn-primary">Update Information</button>
        <a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php
// Step 2: Handle the form submission
if (isset($_POST['update'])) {
    $username = mysqli_real_escape_string($con, $_POST['userName']);
    $firstname = mysqli_real_escape_string($con, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($con, $_POST['lastname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $phonenumber = mysqli_real_escape_string($con, $_POST['phonenumber']);

    
    // If new image is uploaded
    if (!empty($_FILES['profileImage']['name'])) {
        $image = $_FILES['profileImage']['name'];
        $image_tmp = $_FILES['profileImage']['tmp_name'];
        move_uploaded_file($image_tmp, "../userImages/$image");

        $update_query = "UPDATE users SET 
            userName = '$username',
            firstname = '$firstname',
            lastname = '$lastname',
            email = '$email',
            phonenumber = '$phonenumber', 
            profileImage = '$image',
            city = '$city'
            WHERE accountID = $userID";
    } else {
        $update_query = "UPDATE users SET 
            userName = '$username',
            firstname = '$firstname',
            lastname = '$lastname',
            email = '$email',
            phonenumber = '$phonenumber',
            city = '$city'
            WHERE accountID = $userID";
    }

    $update_result = mysqli_query($con, $update_query);
    if ($update_result) {
        echo "<script>alert('Listing updated successfully!');</script>";
        echo "<script>window.location.href = 'admin.php?ViewListings=1';</script>";
    } else {
        echo "<script>alert('Update failed.');</script>";
    }
}
?>
</body>
</html>
