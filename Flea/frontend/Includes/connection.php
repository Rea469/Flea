<?php
    
    $con=mysqli_connect("localhost","root","","efleamarket");
    if(!$con){
        die("Database Connection failed".mysqli_error($con));        
    }
    
?> 