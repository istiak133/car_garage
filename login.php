<?php
// login.php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        setErrorMessage('Email and password are required.');
    } else {
        try {
            $pdo = Database::getConnection();
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':email', $email);
            $stmt->execute();
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                startSecureSession();
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                setSuccessMessage('Login successful! Welcome back.');
                header('Location: index.php');
                exit;
            } else {
                setErrorMessage('Invalid email or password.');
            }
        } catch (Exception $e) {
            setErrorMessage('An error occurred: ' . $e->getMessage());
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<main>
    <?php displayMessage(); ?>
    <h2>Login</h2>
    <form method="POST" action="">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <p><a href="signup.php">Don't have an account? Sign up</a></p>
</main>

<?php
// Debugging: Log before rendering the signup link
error_log('Rendering signup link.');
?>

<?php include 'includes/footer.php'; ?>