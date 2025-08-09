<?php
// dashboard.php
require_once 'config/db.php';
include 'includes/header.php';

startSecureSession();
if (!isLoggedIn()) {
    redirect('login.php');
}

$userId = $_SESSION['user_id'];

// Fetch user details
$user = Database::getRow('SELECT full_name, email, phone FROM users WHERE user_id = ?', [$userId]);

// Fetch upcoming appointments
$appointments = Database::getRows('SELECT * FROM appointments WHERE user_id = ? AND appointment_date >= CURDATE() ORDER BY appointment_date ASC', [$userId]);

if (!$appointments) {
    $appointments = [];
}

// Fetch old service history
$serviceHistory = Database::getRows('SELECT * FROM services WHERE user_id = ? ORDER BY service_date DESC', [$userId]);
?>

<main>
    <h2>Dashboard</h2>

    <section>
        <h3>User Details</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
    </section>

    <section>
        <h3>My Appointments</h3>
        <?php if (count($appointments) > 0): ?>
            <ul>
                <?php foreach ($appointments as $appointment): ?>
                    <li>
                        <strong>Date:</strong> <?php echo htmlspecialchars($appointment['appointment_date']); ?>,
                        <strong>Service:</strong> <?php echo htmlspecialchars($appointment['service_type']); ?>,
                        <strong>Estimated Price:</strong> <?php echo htmlspecialchars($appointment['estimated_cost']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No upcoming appointments.</p>
        <?php endif; ?>
    </section>

    <section>
        <h3>Service History</h3>
        <?php if (count($serviceHistory) > 0): ?>
            <ul>
                <?php foreach ($serviceHistory as $service): ?>
                    <li>
                        <strong>Date:</strong> <?php echo htmlspecialchars($service['service_date']); ?>,
                        <strong>Service:</strong> <?php echo htmlspecialchars($service['details']); ?>,
                        <strong>Amount Paid:</strong> <?php echo htmlspecialchars($service['actual_cost']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No service history available.</p>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>