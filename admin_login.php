<?php include 'db.php'; ?>
<form method="post">
Username: <input type="text" name="user"><br>
Password: <input type="password" name="pass"><br>
<button name="login">Login</button>
</form>


<?php
if(isset($_POST['login'])){
$u = $_POST['user'];
$p = $_POST['pass'];


$check = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' AND password='$p'");
if(mysqli_num_rows($check)>0){
header("Location: admin_dashboard.php");
} else {
echo "Invalid Login";
}
}
?>