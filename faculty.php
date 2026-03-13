<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'faculty/FacultyController.php';

$controller = new FacultyController();
$controller->handleRequest();
$editRecord = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $editRecord = $controller->getFaculty($_GET['id']);
}
$facultyList = $controller->getFacultyList();

include 'header.php';
?>

<h2 style="text-align:center;">Faculty Management</h2>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <div style="flex: 1; min-width: 300px; background: #f9f9f9; padding: 20px; border-radius: 5px;">
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?= $editRecord['id'] ?? '' ?>">
            
            <label>First Name:</label>
            <input type="text" name="first_name" value="<?= $editRecord['first_name'] ?? '' ?>" required>
            
            <label>Middle Name:</label>
            <input type="text" name="middle_name" value="<?= $editRecord['middle_name'] ?? '' ?>">
            
            <label>Last Name:</label>
            <input type="text" name="last_name" value="<?= $editRecord['last_name'] ?? '' ?>" required>
            
            <label>Age:</label>
            <input type="number" name="age" value="<?= $editRecord['age'] ?? '' ?>" required>
            
            <label>Gender:</label>
            <select name="gender" required style="padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; width: 100%;">
                <option value="Male" <?= (isset($editRecord) && $editRecord['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= (isset($editRecord) && $editRecord['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
            </select>
            
            <label>Address:</label>
            <input type="text" name="address" value="<?= $editRecord['address'] ?? '' ?>" required>
            
            <label>Position:</label>
            <input type="text" name="position" value="<?= $editRecord['position'] ?? '' ?>" required>
            
            <label>Salary (₱):</label>
            <input type="number" step="0.01" name="salary" value="<?= $editRecord['salary'] ?? '' ?>" required>
            
            <button type="submit"><?= isset($editRecord) ? 'Update Faculty' : 'Add Faculty' ?></button>
        </form>
    </div>

    <div style="flex: 2; min-width: 400px; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background-color: #004080; color: white;">
                <th style="padding: 8px; border: 1px solid #ddd;">Name</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Age</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Gender</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Position</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Salary</th>
                <th style="padding: 8px; border: 1px solid #ddd;">Actions</th>
            </tr>
            <?php while($row = $facultyList->fetch_assoc()): ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($row['last_name'] . ', ' . $row['first_name']) ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($row['age']) ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($row['gender']) ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($row['position']) ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($row['salary']) ?></td>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    <a href="?action=edit&id=<?= $row['id'] ?>" style="background: orange; color: white; padding: 5px; text-decoration: none; border-radius: 3px;">Edit</a>
                    <a href="?action=delete&id=<?= $row['id'] ?>" style="background: red; color: white; padding: 5px; text-decoration: none; border-radius: 3px;" onclick="return confirm('Delete this record?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>