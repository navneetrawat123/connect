<?php
$conn = mysqli_connect("localhost", "root", "saumyababu", "restaurant_db");
if (!$conn) {
    die("Database connection failed");
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Management System</title>
    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            text-align:center;
        }
        .box{
            background:white;
            width:400px;
            margin:30px auto;
            padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px #aaa;
        }
        input, button{
            padding:8px;
            margin:5px;
            width:90%;
        }
        a{
            text-decoration:none;
            color:blue;
        }
    </style>
</head>
<body>
    
<script>
function calculateTotal() {
    let qty = document.getElementById("qty").value;
    let price = document.getElementById("price").value;
    let discount = document.getElementById("discount").value;

    if (qty <= 0) {
        document.getElementById("total").innerHTML = 0;
        return;
    }

    let total = qty * price;
    let discountAmount = (total * discount) / 100;
    let finalAmount = total - discountAmount;

    document.getElementById("total").innerHTML = finalAmount;
}
</script>

<h1>🍽️ Restaurant Management System</h1>
<a href="restaurant.php">Home</a> |
<a href="restaurant.php?page=menu">Menu</a> |
<a href="restaurant.php?page=admin">Admin</a>|  
<a href="restaurant.php?page=offers">Offers</a>

<hr>


<?php
/* ================= HOME ================= */
if ($page == 'home') {
    echo "<div class='box'>
            <h2>Welcome</h2>
            <p>Order delicious food online</p>
          </div>";
}

/* ================= MENU ================= */
if ($page == 'menu') {
    echo "<div class='box'><h2>Food Menu</h2>";
    $res = mysqli_query($conn, "SELECT * FROM food");
    while ($row = mysqli_fetch_assoc($res)) {
        echo $row['food_name']." - Rs.".$row['price'].
        " <a href='restaurant.php?page=order&food=".$row['food_name']."'>Order</a><br><br>";
    }
    echo "</div>";
}

/* ================= ORDER ================= */
if ($page == 'order') {
    $food = $_GET['food'];
    ?>
    <div class="box">
        <h2>Order <?php echo $food; ?></h2>
        <form method="post">
            <input type="text" name="name" placeholder="Customer Name" required>
            <input type="number" name="qty" placeholder="Quantity" required>
            <button name="place">Place Order</button>
        </form>
    </div>
    <?php

    if (isset($_POST['place'])) {
        $name = $_POST['name'];
        $qty  = $_POST['qty'];

        $q = mysqli_query($conn, "SELECT price FROM food WHERE food_name='$food'");
        $row = mysqli_fetch_assoc($q);
        $total = $row['price'] * $qty;

        mysqli_query($conn,
            "INSERT INTO orders(customer_name, food_name, quantity, total_price)
             VALUES('$name','$food','$qty','$total')"
        );

        echo "<div class='box'>Order Placed Successfully ✅</div>";
    }
}

/* ================= ADMIN LOGIN ================= */
if ($page == 'admin') {
    ?>
    <div class="box">
        <h2>Admin Login</h2>
        <form method="post">
            <input type="text" name="user" placeholder="Username">
            <input type="password" name="pass" placeholder="Password">
            <button name="login">Login</button>
       
        </form>
    </div>
    <?php

    if (isset($_POST['login'])) {
        $u = $_POST['user'];
        $p = $_POST['pass'];

        $check = mysqli_query($conn,
            "SELECT * FROM admin WHERE username='$u' AND password='$p'"
        );

        if (mysqli_num_rows($check) > 0) {
            header("Location: restaurant.php?page=dashboard");
        } else {
            echo "<div class='box'>Invalid Login ❌</div>";
        }
    }
}

/* ================= ADMIN DASHBOARD ================= */
if ($page == 'dashboard') {
    ?>
    <div class="box">
        <h2>Admin Dashboard</h2>
        <a href="restaurant.php?page=addfood">Add Food</a><br><br>
        <a href="restaurant.php?page=vieworders">View Orders</a><br><br>    
        <a href="restaurant.php?page=logout" style="color:red">Logout</a>

    </div>
    <?php
}

/* ================= ADD FOOD ================= */
if ($page == 'addfood') {
    ?>
    <div class="box">
        <h2>Add Food</h2>
        <form method="post">
            <input type="text" name="food" placeholder="Food Name">
            <input type="number" name="price" placeholder="Price">
            <button name="add">Add</button>
        </form>
    </div>
    <?php

    if (isset($_POST['add'])) {
        mysqli_query($conn,
            "INSERT INTO food(food_name, price)
             VALUES('$_POST[food]', '$_POST[price]')"
        );
        echo "<div class='box'>Food Added ✅</div>";
    }
}

/* ================= VIEW ORDERS ================= */
if ($page == 'vieworders') {
    echo "<div class='box'><h2>Orders</h2>";
    $res = mysqli_query($conn, "SELECT * FROM orders");
    while ($row = mysqli_fetch_assoc($res)) {
        echo $row['customer_name']." ordered ".
             $row['food_name']." (".$row['quantity'].") - Rs.".
             $row['total_price']."<br><br>";
    }
    echo "</div>";
}
/* ================= LOGOUT ================= */
if ($page == 'logout') {
    session_unset();    
    session_destroy();  

    header("Location: restaurant.php"); // go to home page
    exit();
}
/* ================= OFFERS ================= */
if ($page == 'offers') {
    echo "<div class='box'><h2>🎉 Today's Offers</h2>";

    $res = mysqli_query($conn, "SELECT * FROM offers");

    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<strong>".$row['offer_title']."</strong><br>";
            echo $row['offer_desc']."<br>";
            echo "<b>Discount:</b> ".$row['discount']."%<hr>";
        }
    } else {
        echo "No offers available right now 😔";
    }

    echo "</div>";
}


?>
</body>
</html>

