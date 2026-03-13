<?php
require_once 'FacultyController.php';

$controller = new FacultyController();
$controller->handleRequest();

$editRecord = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $editRecord = $controller->getFaculty($_GET['id']);
}

$facultyList = $controller->getFacultyList();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Faculty</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { display: flex; gap: 20px; }
        .form-section { flex: 1; max-width: 400px; background: #f9f9f9; padding: 20px; border-radius: 5px; }
        .table-section { flex: 2; }
        input, select, button { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #004080; color: white; }
        .btn-edit { background: orange; color: white; text-decoration: none; padding: 5px; border-radius: 3px; }
        .btn-delete { background: red; color: white; text-decoration: none; padding: 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <h2>Faculty Management</h2>
    <div class="container">
        <div class="form-section">
            <form method="POST" action="index.php">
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
                <select name="gender" required>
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

        <div class="table-section">
            <table>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Actions</th>
                </tr>
                <?php while($row = $facultyList->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['last_name'] . ', ' . $row['first_name']) ?></td>
                    <td><?= htmlspecialchars($row['age']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td><?= htmlspecialchars($row['position']) ?></td>
                    <td><?= htmlspecialchars($row['salary']) ?></td>
                    <td>
                        <a href="?action=edit&id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                        <a href="?action=delete&id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Delete this record?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>