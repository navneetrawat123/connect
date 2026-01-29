<!DOCTYPE html>
<html>
<head>
    <title>My Website</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2 style="display:inline;">My Website</h2>
    <a href="#home">Home</a>
    <a href="#login">Login</a>
    <a href="#register">Register</a>
    <a href="#contact">Contact</a>  
</div>

<!-- SOCIAL MEDIA -->
<div class="social">
    <a href="https://www.facebook.com" target="_blank">Facebook</a> |
    <a href="https://www.instagram.com" target="_blank">Instagram</a> |
    <a href="https://wa.me/919999999999" target="_blank">WhatsApp</a>
</div>

<!-- HOME -->
<div class="container" id="home">
    <h1>Welcome to Our Website</h1>
    <p>Simple PHP website using one file.</p>

    <h3>Our Location</h3>
    <iframe src="https://www.google.com/maps?q=delhi&output=embed"
            width="100%" height="300"></iframe>
</div>

<!-- LOGIN -->
<div class="container" id="login">
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="login_email" placeholder="Email" required>
        <input type="password" name="login_password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php
    if (isset($_POST['login'])) {
        echo "<p class='msg'>Login Successful (Demo)</p>";
    }
    ?>
</div>

<!-- REGISTER -->
<div class="container" id="register">
    <h2>Register</h2>
    <form method="POST">
        <input type="text" name="reg_name" placeholder="Full Name" required>
        <input type="email" name="reg_email" placeholder="Email" required>
        <input type="password" name="reg_password" placeholder="Password" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option>User</option>
            <option>Admin</option>
        </select>

        <button type="submit" name="register">Register</button>
    </form>

    <?php
    if (isset($_POST['register'])) {
        echo "<p class='msg'>Registration Successful (Demo)</p>";
    }
    ?>
</div>

<!-- CONTACT -->
<div class="container" id="contact">
    <h2>Contact Us</h2>
    <form method="POST">
        <input type="text" name="cname" placeholder="Your Name" required>
        <input type="email" name="cemail" placeholder="Your Email" required>
        <textarea name="message" placeholder="Message"></textarea>
        <button type="submit" name="contact">Send</button>
    </form>

    <p>
        📞 Phone: 9999999999 <br>
        💬 <a href="https://wa.me/919999999999" target="_blank">Chat on WhatsApp</a>
    </p>

    <?php
    if (isset($_POST['contact'])) {
        echo "<p class='msg'>Thank you for contacting us!</p>";
    }
    ?>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>&copy; 2026 My Website</p>
</div>

</body>
</html>
