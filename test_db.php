<?php
$conn = mysqli_connect("localhost", "root", "", "ShoppingShoes");
if ($conn) {
    echo "Connected successfully";
} else {
    echo "Connection failed: " . mysqli_connect_error();
}
?>
