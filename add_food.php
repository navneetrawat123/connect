<?php include 'db.php'; ?>
<form method="post">
Food Name: <input type="text" name="food"><br>
Price: <input type="number" name="price"><br>
<button name="add">Add</button>
</form>


<?php
if(isset($_POST['add'])){
mysqli_query($conn, "INSERT INTO food(food_name,price) VALUES('$_POST[food]','$_POST[price]')");
echo "Food Added";
}
?>