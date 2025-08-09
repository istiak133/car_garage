<?php
// signup.php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($fullName) || empty($email) || empty($phone) || empty($address) || empty($password) || empty($confirmPassword)) {
        echo "<p>All fields are required.</p>";
    } elseif ($password !== $confirmPassword) {
        echo "<p>Passwords do not match.</p>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $pdo = Database::getConnection();
            $sql = "INSERT INTO users (full_name, email, phone, address, password) VALUES (:full_name, :email, :phone, :address, :password)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':full_name', $fullName);
            $stmt->bindValue(':email', $email);
            $stmt->bindValue(':phone', $phone);
            $stmt->bindValue(':address', $address);
            $stmt->bindValue(':password', $hashedPassword);

            if ($stmt->execute()) {
                header('Location: login.php');
                exit;
            } else {
                echo "<p>Error: Could not register user.</p>";
            }
        } catch (Exception $e) {
            echo "<p>Error: " . $e->getMessage() . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
</head>
<body>
    <h1>Signup</h1>
    <form method="POST" action="">
        <label for="full_name">Full Name:</label>
        <input type="text" id="full_name" name="full_name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="phone">Phone:</label>
        <input type="text" id="phone" name="phone" required>

        <label for="address">Address:</label>
        <textarea id="address" name="address" required></textarea>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <button type="submit">Signup</button>
    </form>
</body>
</html>
