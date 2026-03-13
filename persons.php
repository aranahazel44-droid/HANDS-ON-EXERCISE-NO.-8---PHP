<?php 
include 'header.php'; 

// SECURITY CHECK: If not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database Connection
$conn = new mysqli('localhost', 'root', '', 'school_db');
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
        $message = "<p style='color: green; text-align:center;'>New person added successfully!</p>";
    } else {
        $message = "<p style='color: red; text-align:center;'>Error: " . $conn->error . "</p>";
    }
}

// Fetch Records
$result = $conn->query("SELECT * FROM persons ORDER BY id DESC");
?>

<h2 style="text-align:center;">Register Person</h2>
<?= $message; ?>

<form method="POST" action="" style="max-width: 500px; margin: 0 auto;">
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name" required>
    <input type="number" name="age" placeholder="Age" required>
    <select name="gender" required style="padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
        <option value="">Select Gender</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
    </select>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="contact_number" placeholder="Contact Number" required>
    <button type="submit">Submit Record</button>
</form>

<hr style="margin: 40px 0;">

<h2 style="text-align:center;">List of Registered Persons</h2>
<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
    <tr style="background-color: #004080; color: white;">
        <th style="padding: 10px; border: 1px solid #ddd;">ID</th>
        <th style="padding: 10px; border: 1px solid #ddd;">Name</th>
        <th style="padding: 10px; border: 1px solid #ddd;">Age</th>
        <th style="padding: 10px; border: 1px solid #ddd;">Gender</th>
        <th style="padding: 10px; border: 1px solid #ddd;">Email</th>
        <th style="padding: 10px; border: 1px solid #ddd;">Contact</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td style="padding: 10px; border: 1px solid #ddd;"><?= $row['id'] ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?= htmlspecialchars($row['age']) ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?= htmlspecialchars($row['gender']) ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?= htmlspecialchars($row['email']) ?></td>
        <td style="padding: 10px; border: 1px solid #ddd;"><?= htmlspecialchars($row['contact_number']) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include 'footer.php'; ?>