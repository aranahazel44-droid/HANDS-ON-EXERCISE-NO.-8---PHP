<?php 
$message = "";

// Database connection
$conn = new mysqli('localhost', 'root', '', 'school_db');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    // Hash the password for security
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    // Check if email already exists
    $check_email = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($check_email->num_rows > 0) {
        $message = "<p style='color: red; text-align: center;'>Email already registered!</p>";
    } else {
        $sql = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$password')";
        if ($conn->query($sql) === TRUE) {
            $message = "<p style='color: green; text-align: center;'>Registration successful! You can now login.</p>";
        } else {
            $message = "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
        }
    }
}
?>

<?php include 'header.php'; ?>

<h2>Create an Account</h2>
<?= $message ?>
<form action="" method="POST">
    <label for="fullname">Full Name:</label>
    <input type="text" id="fullname" name="fullname" required>

    <label for="email">Email Address:</label>
    <input type="email" id="email" name="email" required>
    
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
    
    <button type="submit">Register</button>
</form>

<?php include 'footer.php'; ?>