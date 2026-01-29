<?php include 'db.php'; ?>
<form method="post">
Customer Name: <input type="text" name="name" required><br>
Quantity: <input type="number" name="qty" required><br>
<button name="order">Place Order</button>
</form>


<?php
if(isset($_POST['order'])){
$name = $_POST['name'];
$qty = $_POST['qty'];
$food = $_GET['food'];


$priceQuery = mysqli_query($conn, "SELECT price FROM food WHERE food_name='$food'");
$priceRow = mysqli_fetch_assoc($priceQuery);
$total = $priceRow['price'] * $qty;


mysqli_query($conn, "INSERT INTO orders(customer_name, food_name, quantity, total_price)
VALUES('$name','$food','$qty','$total')");


echo "Order Placed Successfully";
}
?>