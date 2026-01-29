<?php include 'db.php'; ?>
<h2>Food Menu</h2>
<?php
$result = mysqli_query($conn, "SELECT * FROM food");
while($row = mysqli_fetch_assoc($result)){
echo $row['food_name']." - Rs.".$row['price'];
echo " <a href='order.php?food=".$row['food_name']."'>Order</a><br>";
}
?>