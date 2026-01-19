<?php
include("../config/db.php");

$farmer_id = $_POST['farmer_id'];
$name = $_POST['product_name'];
$price = $_POST['price'];
$qty = $_POST['quantity'];

$sql = "INSERT INTO products (farmer_id,product_name,price_per_kg,quantity_available)
        VALUES ('$farmer_id','$name','$price','$qty')";

echo $conn->query($sql) ? "Product Added" : "Error";
?>
<script>
fetch("backend/hotel/place_order.php", {
  method: "POST",
  body: new FormData(document.getElementById("orderForm"))
})
.then(res => res.text())
.then(data => alert(data));
</script>
