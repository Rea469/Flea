<?php

global $con;

include('../connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$username = $_SESSION['userName'];
?>


<!DOCTYPE html> 
<html lang = "en"> 
    <head>
        <meta charset = "UTF-8"> 
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0"> 
        
        <title>Checkout</title> 

        <!-- Bootstrap CSS --> 
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" 
        rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" 
        crossorigin="anonymous">

        <!-- awesome font link -->
         <link rel="stylesheet" 
         href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" 
         integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" 
         crossorigin="anonymous" 
         referrerpolicy="no-referrer" />

         <!--My  CSS-->
        <link rel = "stylesheet" href = "style2.css">
        <link rel = "stylesheet" href = "style.css"> 

        <style> 
        html, body { 
    height: 100%;
    margin: 0; 
    display: flex;
    flex-direction: column;
}

content-wrapper { 
    flex: 1; 
}

container-fluid { 
    margin-top: auto;
}

.payment { 
    height: 75px; 
    max - width: 100px; 
    margin-bottom: 12px; 
    margin-right: 10px; 
}

</style>
</head> 

<body>

  <div class="container">
    <?php
    echo "<h2> Total Cart Price:</h2>";
    echo "<h2> R"; 
    getTotalCartPrice();
    echo "</h2>";
    ?>
   <h2 class="text-center theme">Choose a Payment Method</h2>

   <!--paypal-->
   <?php
   echo '
    <div class="col-md-6 payment-option offline-pay">
        <form method="POST" action="">

        <h2> PayPal </h2>
      <input type="hidden" name="PayPal" value="PayPal">
        <div class="col-md-6 payment-option text-center">
        <button type="submit" name="Paypal" class="btn btn-success mt-3 mb-12">
          <img src="../../images/paypal.png" alt="PayPal" class = "payment">
        </button>
        </form> 
        
        <form method="POST" action="">
      </div>
            <h2>Bank Transfer</h2>
            <input type="hidden" name="Cash" value="Bank Transfer">

            <div class="form-group">
            <label for="bank_name" class="form-label">Choose Bank:</label>
                <select name="bank_name" id="bank_name" class="form-select mt-1">
                    <option value="Capitec">Capitec</option>
                    <option value="ABSA">ABSA</option>
                    <option value="FNB">FNB</option>
                    <option value="Standard Bank">Standard Bank</option>
                </select>
            </div>
            <button type="submit" name="EFT_payment" class="btn btn-success mt-3 mb-12">Confirm EFT Payment</button>
            <h2 class="text-center theme">Cash on Delivery</h2>
            
        </form>

        <form method="POST" action="">
            <p>Pay in cash when your order arrives.</p>
            <button type="submit" name="Cash" class="btn btn-success mt-3 mb-12">Confirm Cash on Delivery</button>
        </form> 
      </div>
    </div>
  </div>';
    if ($_SERVER['REQUEST_METHOD'] ==='POST') {
        completeOrder();
    }
  ?>

  <?php
  function completeOrder() { 
    global $con;

    // Get the user's cart items

    $username = $_SESSION['userName'];
    $user_query = "SELECT accountID FROM users WHERE userName='$username'";
    $user_result = mysqli_query($con, $user_query);
    $user_row = mysqli_fetch_assoc($user_result);
    $userID = $user_row['accountID'];
    $_SESSION['userID'] = $userID;

    $cart_query = "SELECT * FROM cart WHERE userID='$userID'";
    $cart_result = mysqli_query($con, $cart_query);
    

    if (isset($_POST['Cash']) && mysqli_num_rows($cart_result) > 0) {
        
        $order_price = getTotalCartPrice();
        $payment_method = 'Cash';

        // Insert into orders table
        $insert_order_query = "INSERT INTO orders (userID, price, paymentMethod) VALUES ('$userID', '$order_price', '$payment_method')"; ;
        mysqli_query($con, $insert_order_query);
        

        // Clear the cart after placing the order
        $clear_cart_query = "DELETE FROM cart WHERE userID='$userID'";
        mysqli_query($con, $clear_cart_query);

        echo "<script>alert('Order placed successfully!');</script>";
        echo "<script>window.location.href = '../../index.php';</script>";
    } 
    else if (isset($_POST['EFT_payment']) && mysqli_num_rows($cart_result) > 0) {
        
        $order_price = getTotalCartPrice();
        $payment_method = 'EFT';
        $bank_name = $_POST['bank_name'];

        // Insert into orders table
        $insert_order_query = "INSERT INTO orders (userID, price, paymentMethod, bank) VALUES ('$userID', '$order_price', '$payment_method', '$bank_name')"; ;
        mysqli_query($con, $insert_order_query);
        

        // Clear the cart after placing the order
        $clear_cart_query = "DELETE FROM cart WHERE userID='$userID'";
        mysqli_query($con, $clear_cart_query);

        echo "<script>alert('Order placed successfully!');</script>";        
        echo "<script>window.location.href = '../../index.php';</script>";
    } 
    else if (isset($_POST['PayPal']) && mysqli_num_rows($cart_result) > 0) {
        
        $order_price = getTotalCartPrice();
        $payment_method = 'PayPal';

        // Insert into orders table
        $insert_order_query = "INSERT INTO orders (userID, price, paymentMethod) VALUES ('$userID', '$order_price', '$payment_method')"; ;
        mysqli_query($con, $insert_order_query);
        

        // Clear the cart after placing the order
        $clear_cart_query = "DELETE FROM cart WHERE userID='$userID'";
        mysqli_query($con, $clear_cart_query);

        echo "<script>alert('Order placed successfully!');</script>";
        echo "<script>window.location.href = '../../index.php';</script>";
    } else {
        echo "<script>alert('Your cart is empty.');</script>";
    }
  }
  ?> 

 
</body>
</html>