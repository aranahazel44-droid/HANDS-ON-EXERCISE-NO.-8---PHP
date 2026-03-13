<?php include 'header.php'; ?>

<h2>User Login</h2>
<form action="#" method="POST">
    <label for="username">Username / Email:</label>
    <input type="text" id="username" name="username" required>
    
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    
    <button type="submit">Login</button>
</form>

<p style="text-align: center; margin-top: 20px;">
    <a href="forgot_password.php">Forgot your password?</a>
</p>

<?php include 'footer.php'; ?>