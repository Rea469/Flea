<?php
include('../Includes/connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_GET['listingID'])) {
    echo "Listing ID not provided.";
    exit();
}

$listingID = intval($_GET['listingID']);

// Step 1: Fetch the current listing data
$query = "SELECT * FROM listings WHERE listingID = $listingID";
$result = mysqli_query($con, $query);
$listing = mysqli_fetch_assoc($result);

if (!$listing) {
    echo "Listing not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Listing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Update Listing</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <label>Title</label>
        <input type="text" name="name" value="<?= $listing['name'] ?>" class="form-control mb-2" required>

        <label>Description</label>
        <textarea name="description" class="form-control mb-2" required><?= $listing['description'] ?></textarea>

        <label>Price</label>
        <input type="number" step="0.01" name="price" value="<?= $listing['price'] ?>" class="form-control mb-2" required>

               
        <select name = "categoryID" id = "" class = "form-control mb-2">
            <?php
                $select_query = "SELECT * FROM `categories`";
                $result_query = mysqli_query($con, $select_query);
                while ($row = mysqli_fetch_assoc($result_query)) {
                $category_title = $row['categoryName'];
                $category_ID = $row['categoryID'];
                $selected = ($listing['categoryID'] == $category_ID) ? "selected" : "";
                echo "<option value='$category_ID' $selected>$category_title</option>";
                }
            ?>                    
        </select>                    

        <label>Current Image</label><br>
        <img src="../images/<?= $listing['image1'] ?>" width="150"><br>

        <label>Change Image</label>
        <input type="file" name="image1" class="form-control mb-2">

        <button type="submit" name="update" class="btn btn-primary">Update Listing</button>
        <a href="javascript:history.back()" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php
// Step 2: Handle the form submission
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $price = floatval($_POST['price']);
    $categoryID = intval($_POST['categoryID']);

    // If new image is uploaded
    if (!empty($_FILES['image1']['name'])) {
        $image = $_FILES['image1']['name'];
        $image_tmp = $_FILES['image1']['tmp_name'];
        move_uploaded_file($image_tmp, "../images/$image");

        $update_query = "UPDATE listings SET 
            name = '$name',
            description = '$description',
            price = $price,
            categoryID = $categoryID,
            image1 = '$image'
            WHERE listingID = $listingID";
    } else {
        $update_query = "UPDATE listings SET 
            name = '$name',
            description = '$description',
            price = $price,
            categoryID = $categoryID
            WHERE listingID = $listingID";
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
