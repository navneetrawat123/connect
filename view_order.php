<?php include 'db.php'; ?>
<h2>Orders</h2>
<?php
$res = mysqli_query($conn, "SELECT * FROM orders");
while($row = mysqli_fetch_assoc($res)){
echo $row['customer_name']." ordered ".$row['food_name'].
" Qty: ".$row['quantity']." Total: Rs.".$row['total_price']."<br>";
}
?>