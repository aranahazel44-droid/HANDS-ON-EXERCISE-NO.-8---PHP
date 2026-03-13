<?php
// Database Connection
$host = 'localhost';
$user = 'root';
$pass = ''; // Leave blank if default XAMPP
$db   = 'school_db';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Form Submission Handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $age = (int)$_POST['age'];
    $gender = $conn->real_escape_string($_POST['gender']);
    $email = $conn->real_escape_string($_POST['email']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact_number = $conn->real_escape_string($_POST['contact_number']);

    $sql = "INSERT INTO persons (first_name, last_name, age, gender, email, address, contact_number) 
            VALUES ('$first_name', '$last_name', $age, '$gender', '$email', '$address', '$contact_number')";

    if ($conn->query($sql) === TRUE) {
        $message = "<p style='color: green;'>New record created successfully!</p>";
    } else {
        $message = "<p style='color: red;'>Error: " . $conn->error . "</p>";
    }
}

// Fetch Records
$result = $conn->query("SELECT * FROM persons ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Output 3 & 4 - Registration</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        form, table { width: 100%; max-width: 600px; margin-bottom: 20px; border-collapse: collapse;}
        input, select, button { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #004080; color: white; }
    </style>
</head>
<body>
    <h2>Register Person</h2>
    <?= $message; ?>
    <form method="POST" action="">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="contact_number" placeholder="Contact Number" required>
        <button type="submit">Submit Record</button>
    </form>

    <h2>List of Registered Persons</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Email</th>
            <th>Contact</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
            <td><?= htmlspecialchars($row['age']) ?></td>
            <td><?= htmlspecialchars($row['gender']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['contact_number']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
<?php $conn->close(); ?>