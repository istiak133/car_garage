<?php
// booking.php
require_once 'config/db.php';
include 'includes/header.php';

startSecureSession();
if (!isLoggedIn()) {
    redirect('login.php');
}

$userId = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['book_appointment'])) {
        $serviceId = (int)$_POST['service_id'];
        $mechanicId = (int)$_POST['mechanic_id'];
        $appointmentDate = $_POST['appointment_date'];
        $appointmentTime = $_POST['appointment_time'];
        $carLicense = sanitizeInput($_POST['car_license']);
        $carEngine = sanitizeInput($_POST['car_engine']);
        $notes = sanitizeInput($_POST['notes']);

        // Validation
        if (empty($serviceId) || empty($mechanicId) || empty($appointmentDate) || 
            empty($appointmentTime) || empty($carLicense) || empty($carEngine)) {
            setErrorMessage('Please fill in all required fields.');
        } else {
            // Check if the selected date is not in the past
            if (strtotime($appointmentDate) < strtotime(date('Y-m-d'))) {
                setErrorMessage('Cannot book appointments for past dates.');
            } else {
                // Check if user already has appointment with this mechanic on this date
                $existingAppointment = Database::getRow(
                    'SELECT appointment_id FROM appointments 
                     WHERE user_id = ? AND mechanic_id = ? AND appointment_date = ? AND status != "Cancelled"',
                    [$userId, $mechanicId, $appointmentDate]
                );

                if ($existingAppointment) {
                    setErrorMessage('You already have an appointment with this mechanic on this date. Please choose a different date or mechanic.');
                } else {
                    // Check if mechanic is available on this date (daily capacity check)
                    $mechanicCapacity = Database::getRow(
                        'SELECT daily_capacity FROM mechanics WHERE mechanic_id = ?',
                        [$mechanicId]
                    )['daily_capacity'];

                    $bookedCount = Database::getRow(
                        'SELECT COUNT(*) as count FROM appointments 
                         WHERE mechanic_id = ? AND appointment_date = ? AND status != "Cancelled"',
                        [$mechanicId, $appointmentDate]
                    )['count'];

                    if ($bookedCount >= $mechanicCapacity) {
                        // Find next available date for this mechanic
                        $nextAvailableDate = findNextAvailableDate($mechanicId);
                        
                        $mechanicName = Database::getRow(
                            'SELECT name FROM mechanics WHERE mechanic_id = ?',
                            [$mechanicId]
                        )['name'];

                        setErrorMessage("$mechanicName is fully booked on $appointmentDate. Next available date: $nextAvailableDate. Please choose this date or select another mechanic.");
                    } else {
                        // Get service details
                        $service = Database::getRow(
                            'SELECT service_name, estimated_cost FROM services WHERE service_id = ?',
                            [$serviceId]
                        );

                        try {
                            // Insert the appointment
                            $appointmentId = Database::insert(
                                'INSERT INTO appointments (user_id, mechanic_id, car_license_number, car_engine_number, 
                                 appointment_date, appointment_time, service_type, estimated_cost, notes) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                                [$userId, $mechanicId, $carLicense, $carEngine, $appointmentDate, 
                                 $appointmentTime, $service['service_name'], $service['estimated_cost'], $notes]
                            );

                            if ($appointmentId) {
                                setSuccessMessage('Appointment booked successfully! Your appointment ID is: ' . $appointmentId);
                                redirect('appointments.php');
                            } else {
                                setErrorMessage('Failed to book appointment. Please try again.');
                            }
                        } catch (Exception $e) {
                            setErrorMessage('Error booking appointment: ' . $e->getMessage());
                        }
                    }
                }
            }
        }
    }
}

// Function to find next available date for a mechanic
function findNextAvailableDate($mechanicId) {
    $mechanicCapacity = Database::getRow(
        'SELECT daily_capacity FROM mechanics WHERE mechanic_id = ?',
        [$mechanicId]
    )['daily_capacity'];

    $date = date('Y-m-d', strtotime('+1 day')); // Start from tomorrow
    
    for ($i = 0; $i < 30; $i++) { // Check next 30 days
        $bookedCount = Database::getRow(
            'SELECT COUNT(*) as count FROM appointments 
             WHERE mechanic_id = ? AND appointment_date = ? AND status != "Cancelled"',
            [$mechanicId, $date]
        )['count'];

        if ($bookedCount < $mechanicCapacity) {
            return $date;
        }
        $date = date('Y-m-d', strtotime($date . ' +1 day'));
    }
    
    return 'No available slots in next 30 days';
}

// Get all services
$services = Database::getRows('SELECT * FROM services ORDER BY service_name');

// Update mechanics query to fetch all mechanics associated with the selected service
$mechanics = Database::getRows(
    'SELECT m.mechanic_id, m.name, m.specialization, m.daily_capacity FROM mechanics m 
     JOIN services s ON m.mechanic_id = s.mechanic_id WHERE s.service_id = ? AND m.status = "Active"',
    [$serviceId]
);

// Organize mechanics by service for JavaScript
$mechanicsByService = [];
foreach ($mechanics as $mechanic) {
    $mechanicsByService[$serviceId][] = [
        'mechanic_id' => $mechanic['mechanic_id'],
        'name' => $mechanic['name'],
        'specialization' => $mechanic['specialization'],
        'daily_capacity' => $mechanic['daily_capacity']
    ];
}

// Debugging: Log mechanicsByService data
error_log('Mechanics by Service: ' . print_r($mechanicsByService, true));
?>

<main>
    <h2>Book Appointment</h2>
    <?php displayMessage(); ?>

    <form method="POST" action="" id="bookingForm">
        <div class="form-section">
            <h3>Service Information</h3>
            
            <label for="service_id">Select Service:</label>
            <select id="service_id" name="service_id" required onchange="updateMechanics()">
                <option value="">-- Choose a Service --</option>
                <?php foreach ($services as $service): ?>
                    <option value="<?php echo $service['service_id']; ?>" 
                            data-cost="<?php echo $service['estimated_cost']; ?>">
                        <?php echo htmlspecialchars($service['service_name']); ?> 
                        (৳<?php echo number_format($service['estimated_cost'], 2); ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="mechanic_id">Select Mechanic:</label>
            <select id="mechanic_id" name="mechanic_id" required onchange="checkAvailability()">
                <option value="">-- Choose a Service First --</option>
            </select>

            <div id="mechanic_info" style="display: none;">
                <p><strong>Mechanic Details:</strong></p>
                <div id="mechanic_details"></div>
            </div>
        </div>

        <div class="form-section">
            <h3>Appointment Details</h3>
            
            <label for="appointment_date">Preferred Date:</label>
            <input type="date" id="appointment_date" name="appointment_date" 
                   min="<?php echo date('Y-m-d'); ?>" required onchange="checkAvailability()">

            <label for="appointment_time">Preferred Time:</label>
            <select id="appointment_time" name="appointment_time" required>
                <option value="">-- Select Time --</option>
                <option value="09:00:00">9:00 AM</option>
                <option value="10:00:00">10:00 AM</option>
                <option value="11:00:00">11:00 AM</option>
                <option value="14:00:00">2:00 PM</option>
                <option value="15:00:00">3:00 PM</option>
                <option value="16:00:00">4:00 PM</option>
            </select>

            <div id="availability_status" style="margin: 10px 0;"></div>
        </div>

        <div class="form-section">
            <h3>Car Information</h3>
            
            <label for="car_license">Car License Number:</label>
            <input type="text" id="car_license" name="car_license" 
                   placeholder="e.g., DHAKA-GA-11-2024" required>

            <label for="car_engine">Car Engine Number:</label>
            <input type="text" id="car_engine" name="car_engine" 
                   placeholder="e.g., ENG123456789" required>

            <label for="notes">Additional Notes (Optional):</label>
            <textarea id="notes" name="notes" rows="3" 
                      placeholder="Any specific issues or requests..."></textarea>
        </div>

        <div class="form-section">
            <h3>Cost Summary</h3>
            <div id="cost_summary">
                <p><strong>Estimated Cost:</strong> <span id="estimated_cost">৳0.00</span></p>
            </div>
        </div>

        <button type="submit" name="book_appointment" id="submit_btn" disabled>
            Book Appointment
        </button>
    </form>

    <div class="existing-appointments">
        <h3>Your Upcoming Appointments</h3>
        <?php
        $upcomingAppointments = Database::getRows(
            'SELECT a.*, m.name as mechanic_name, m.specialization 
             FROM appointments a 
             JOIN mechanics m ON a.mechanic_id = m.mechanic_id 
             WHERE a.user_id = ? AND a.appointment_date >= CURDATE() AND a.status != "Cancelled"
             ORDER BY a.appointment_date ASC',
            [$userId]
        );

        if (empty($upcomingAppointments)): ?>
            <p>No upcoming appointments.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                        <th>Mechanic</th>
                        <th>Status</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($upcomingAppointments as $appointment): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?></td>
                            <td><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></td>
                            <td><?php echo htmlspecialchars($appointment['service_type']); ?></td>
                            <td><?php echo htmlspecialchars($appointment['mechanic_name']); ?></td>
                            <td><?php echo $appointment['status']; ?></td>
                            <td>৳<?php echo number_format($appointment['estimated_cost'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>

<script>
// JavaScript data
const mechanicsByService = <?php echo json_encode($mechanicsByService); ?>;
const userId = <?php echo $userId; ?>;

function updateMechanics() {
    const serviceSelect = document.getElementById('service_id');
    const mechanicSelect = document.getElementById('mechanic_id');
    const mechanicInfo = document.getElementById('mechanic_info');
    const costElement = document.getElementById('estimated_cost');
    
    const serviceId = serviceSelect.value;
    const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
    
    // Clear mechanic selection
    mechanicSelect.innerHTML = '<option value="">-- Choose a Mechanic --</option>';
    mechanicInfo.style.display = 'none';
    
    // Update cost
    if (selectedOption && selectedOption.dataset.cost) {
        costElement.textContent = '৳' + parseFloat(selectedOption.dataset.cost).toLocaleString('en-US', {minimumFractionDigits: 2});
    } else {
        costElement.textContent = '৳0.00';
    }
    
    // Populate mechanics for selected service
    if (serviceId && mechanicsByService[serviceId]) {
        mechanicsByService[serviceId].forEach(function(mechanic) {
            const option = document.createElement('option');
            option.value = mechanic.mechanic_id;
            option.textContent = mechanic.name + ' (' + mechanic.experience_years + ' years exp.)';
            option.dataset.name = mechanic.name;
            option.dataset.specialization = mechanic.specialization;
            option.dataset.experience = mechanic.experience_years;
            mechanicSelect.appendChild(option);
        });
    }
    
    checkFormValidity();
}

function showMechanicInfo() {
    const mechanicSelect = document.getElementById('mechanic_id');
    const mechanicInfo = document.getElementById('mechanic_info');
    const mechanicDetails = document.getElementById('mechanic_details');
    
    if (mechanicSelect.value) {
        const selectedOption = mechanicSelect.options[mechanicSelect.selectedIndex];
        mechanicDetails.innerHTML = `
            <p><strong>Name:</strong> ${selectedOption.dataset.name}</p>
            <p><strong>Specialization:</strong> ${selectedOption.dataset.specialization}</p>
            <p><strong>Experience:</strong> ${selectedOption.dataset.experience} years</p>
        `;
        mechanicInfo.style.display = 'block';
    } else {
        mechanicInfo.style.display = 'none';
    }
}

function checkAvailability() {
    const mechanicId = document.getElementById('mechanic_id').value;
    const appointmentDate = document.getElementById('appointment_date').value;
    const statusDiv = document.getElementById('availability_status');
    
    showMechanicInfo();
    
    if (mechanicId && appointmentDate) {
        // AJAX call to check availability
        fetch('check_availability.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `mechanic_id=${mechanicId}&appointment_date=${appointmentDate}&user_id=${userId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.available) {
                statusDiv.innerHTML = '<p style="color: green;">✓ This mechanic is available on the selected date</p>';
                statusDiv.className = 'success-message';
            } else {
                statusDiv.innerHTML = `<p style="color: red;">✗ ${data.message}</p>`;
                if (data.nextAvailableDate) {
                    statusDiv.innerHTML += `<p style="color: blue;">Next available date: ${data.nextAvailableDate}</p>`;
                    statusDiv.innerHTML += `<button type="button" onclick="setDate('${data.nextAvailableDate}')">Use This Date</button>`;
                }
                statusDiv.className = 'error-message';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            statusDiv.innerHTML = '<p style="color: red;">Error checking availability</p>';
        });
    } else {
        statusDiv.innerHTML = '';
    }
    
    checkFormValidity();
}

function setDate(date) {
    document.getElementById('appointment_date').value = date;
    checkAvailability();
}

function checkFormValidity() {
    const serviceId = document.getElementById('service_id').value;
    const mechanicId = document.getElementById('mechanic_id').value;
    const appointmentDate = document.getElementById('appointment_date').value;
    const appointmentTime = document.getElementById('appointment_time').value;
    const carLicense = document.getElementById('car_license').value;
    const carEngine = document.getElementById('car_engine').value;
    
    const submitBtn = document.getElementById('submit_btn');
    
    if (serviceId && mechanicId && appointmentDate && appointmentTime && carLicense && carEngine) {
        submitBtn.disabled = false;
    } else {
        submitBtn.disabled = true;
    }
}

// Debugging: Log selected service ID
error_log('Selected Service ID: ' . $serviceId);

// Add event listeners
document.getElementById('mechanic_id').addEventListener('change', checkAvailability);
document.getElementById('appointment_time').addEventListener('change', checkFormValidity);
document.getElementById('car_license').addEventListener('input', checkFormValidity);
document.getElementById('car_engine').addEventListener('input', checkFormValidity);
</script>

<?php include 'includes/footer.php'; ?>