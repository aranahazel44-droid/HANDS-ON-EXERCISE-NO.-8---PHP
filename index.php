<?php 
// 1. THIS MUST BE THE VERY FIRST THING IN THE FILE
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'header.php'; 
?>

<?php if(isset($_SESSION['user_id'])): ?>
    <h2>Welcome back, <?= htmlspecialchars($_SESSION['fullname']); ?>!</h2>
    <p>You are successfully logged into the system. What would you like to manage today?</p>
    
    <div style="display: flex; gap: 15px; margin: 25px 0;">
        <a href="persons.php" style="text-decoration: none;">
            <button type="button" style="background-color: #004080; color: white; padding: 12px 20px; font-size: 16px; border: none; border-radius: 4px; cursor: pointer;">
                + Add / Manage Persons
            </button>
        </a>
        
        <a href="faculty.php" style="text-decoration: none;">
            <button type="button" style="background-color: #28a745; color: white; padding: 12px 20px; font-size: 16px; border: none; border-radius: 4px; cursor: pointer;">
                + Add / Manage Faculty
            </button>
        </a>
    </div>

    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #ddd;">

    
<?php else: ?>
    <h2>Welcome to the Home Page</h2>
    <p>This is the main landing page of our web application. Use the navigation bar above to log into your account or register as a new user.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>