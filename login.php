<?php
$error_message = isset($_GET['error']) ? 'Username atau password salah. Silakan coba lagi.' : '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" type="img/png" href="logo.png">
</head>
<body>
    <div class="slideshow-container">
        <div class="slide" style="background-image: url('gambarpertama.jpg');"></div>
        <div class="slide" style="background-image: url('gambardua.jpg');"></div>
        <div class="slide" style="background-image: url('ketiga.jpg');"></div>
        <div class="slide" style="background-image: url('gambarkeempat.jpg');"></div>
        <div class="slide" style="background-image: url('gambarlima.jpg');"></div>
        <div class="slide" style="background-image: url('gambarpertama.jpg');"></div>
    </div>
    <div class="login-container">
        <h2>Silakan Login</h2>
        <?php if ($error_message): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <form action="login_check.php" method="POST">
            <label for="username">Username:</label><br>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required>
            
            <input type="submit" value="Login">
        </form>
    </div>
</body>
</html>