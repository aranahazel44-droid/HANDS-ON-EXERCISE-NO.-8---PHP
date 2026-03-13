<?php include 'header.php'; ?>

<h2>Forgot Password</h2>
<p>Enter your email address below and we will send you a link to reset your password.</p>

<form action="#" method="POST">
    <label for="email">Email Address:</label>
    <input type="email" id="email" name="email" required>
    
    <button type="submit">Send Reset Link</button>
</form>

<p style="text-align: center; margin-top: 20px;">
    <a href="login.php">Return to Login</a>
</p>

<?php include 'footer.php'; ?>