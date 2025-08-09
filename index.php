<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// home.php
require_once 'config/db.php';
session_start();
include 'includes/header.php';

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    echo "<h1>Welcome, " . htmlspecialchars($_SESSION['full_name']) . "!</h1>";
} else {
    echo "<h1>Welcome to GARAJ</h1>";
}
?>

<main>
    <section>
        <h2>About Us</h2>
        <p>We offer top-notch car repair and maintenance services. Our team of expert mechanics is here to ensure your vehicle runs smoothly.</p>
    </section>

    <section>
        <h2>Our Services</h2>
        <ul>
            <li>Engine Repair</li>
            <li>Transmission Services</li>
            <li>Electrical Diagnostics</li>
            <li>Body Work & Painting</li>
            <li>General Maintenance</li>
        </ul>
    </section>

    <section>
        <h2>Meet Our Mechanics</h2>
        <div class="mechanics">
            <div class="mechanic">
                <img src="assets/images/mechanic1.jpg" alt="Mechanic 1">
                <p><strong>Mohammad Rahman</strong> - Engine Specialist</p>
            </div>
            <div class="mechanic">
                <img src="assets/images/mechanic2.jpg" alt="Mechanic 2">
                <p><strong>Abdul Karim</strong> - Transmission Expert</p>
            </div>
            <div class="mechanic">
                <img src="assets/images/mechanic3.jpg" alt="Mechanic 3">
                <p><strong>Shahidul Islam</strong> - Electrical Systems</p>
            </div>
            <div class="mechanic">
                <img src="assets/images/mechanic4.jpg" alt="Mechanic 4">
                <p><strong>Rafiqul Alam</strong> - Body Work & Paint</p>
            </div>
            <div class="mechanic">
                <img src="assets/images/mechanic5.jpg" alt="Mechanic 5">
                <p><strong>Nazrul Haque</strong> - General Maintenance</p>
            </div>
        </div>
    </section>

    <section>
        <h2>Brands We Work With</h2>
        <div class="brands">
            <img src="assets/images/brand1.jpg" alt="Brand 1">
            <img src="assets/images/brand2.jpg" alt="Brand 2">
            <img src="assets/images/brand3.jpg" alt="Brand 3">
            <img src="assets/images/brand4.jpg" alt="Brand 4">
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
