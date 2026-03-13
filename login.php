<?php 
// 1. Start the session so we can create the VIP pass
session_start();
$message = "";

// 2. Connect to the database
$conn = new mysqli('localhost', 'root', '', 'school_db');

// 3. Process the login form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Check if password matches
        if (password_verify($password, $user['password'])) {
            
            // 🔥 THIS IS THE CRITICAL FIX 🔥
            // This creates the session variables that index.php is looking for!
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            
            // Now redirect to index.php
            header("Location: index.php"); 
            exit();
            
        } else {
            $message = "<p style='color: red; text-align: center;'>Incorrect password.</p>";
        }
    } else {
        $message = "<p style='color: red; text-align: center;'>No account found with that email.</p>";
    }
}
?>

<?php include 'header.php'; ?>

<h2>User Login</h2>
<?= $message ?>
<form action="login.php" method="POST" style="max-width: 400px; margin: 0 auto;">
    <label for="email">Email Address:</label>
    <input type="email" id="email" name="email" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
    
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; margin-bottom: 15px;">
    
    <button type="submit" style="background-color: #004080; color: white; padding: 10px; width: 100%; border: none; cursor: pointer;">Login</button>
</form>

<p style="text-align: center; margin-top: 20px;">
    <a href="register.php">Don't have an account? Register here.</a>
</p>

<?php include 'footer.php'; ?>