<?php
// profile.php
require_once 'config/db.php';
include 'includes/header.php';

startSecureSession();
if (!isLoggedIn()) {
    redirect('login.php');
}

$userId = $_SESSION['user_id'];
$user = Database::getRow('SELECT full_name, email, phone, address FROM users WHERE user_id = ?', [$userId]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_info'])) {
        // Update personal information
        $fullName = sanitizeInput($_POST['full_name']);
        $email = sanitizeInput($_POST['email']);
        $phone = sanitizeInput($_POST['phone']);
        $address = sanitizeInput($_POST['address']);

        try {
            Database::execute('UPDATE users SET full_name = ?, email = ?, phone = ?, address = ? WHERE user_id = ?', [$fullName, $email, $phone, $address, $userId]);
            setSuccessMessage('Personal information updated successfully!');
            redirect('profile.php');
        } catch (Exception $e) {
            setErrorMessage('An error occurred: ' . $e->getMessage());
        }
    } elseif (isset($_POST['change_password'])) {
        // Change password
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];

        $userPassword = Database::getRow('SELECT password FROM users WHERE user_id = ?', [$userId])['password'];

        if (!verifyPassword($currentPassword, $userPassword)) {
            setErrorMessage('Current password is incorrect.');
        } elseif ($newPassword !== $confirmPassword) {
            setErrorMessage('New passwords do not match.');
        } elseif (strlen($newPassword) < 6) {
            setErrorMessage('Password must be at least 6 characters long.');
        } else {
            try {
                $hashedPassword = hashPassword($newPassword);
                Database::execute('UPDATE users SET password = ? WHERE user_id = ?', [$hashedPassword, $userId]);
                setSuccessMessage('Password changed successfully!');
                redirect('profile.php');
            } catch (Exception $e) {
                setErrorMessage('An error occurred: ' . $e->getMessage());
            }
        }
    }
}
?>

<main>
    <h2>User Profile</h2>
    <?php displayMessage(); ?>

    <form method="POST" action="">
        <h3>Update Personal Information</h3>
        <label for="full_name">Full Name:</label>
        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

        <label for="address">Address:</label>
        <textarea id="address" name="address" required><?php echo htmlspecialchars($user['address']); ?></textarea>

        <button type="submit" name="update_info">Update Information</button>
    </form>

    <form method="POST" action="">
        <h3>Change Password</h3>
        <label for="current_password">Current Password:</label>
        <input type="password" id="current_password" name="current_password" required>

        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required>

        <label for="confirm_password">Confirm New Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit" name="change_password">Change Password</button>
    </form>

    <a href="logout.php">Logout</a>
</main>

<?php include 'includes/footer.php'; ?>
