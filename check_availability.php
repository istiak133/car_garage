<?php
// check_availability.php
require_once 'config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mechanicId = (int)$_POST['mechanic_id'];
    $appointmentDate = $_POST['appointment_date'];
    $userId = (int)$_POST['user_id'];
    
    $response = ['available' => false, 'message' => '', 'nextAvailableDate' => null];
    
    try {
        // Check if user already has appointment with this mechanic on this date
        $existingUserAppointment = Database::getRow(
            'SELECT appointment_id FROM appointments 
             WHERE user_id = ? AND mechanic_id = ? AND appointment_date = ? AND status != "Cancelled"',
            [$userId, $mechanicId, $appointmentDate]
        );

        if ($existingUserAppointment) {
            $response['message'] = 'You already have an appointment with this mechanic on this date.';
            echo json_encode($response);
            exit;
        }

        // Get mechanic details
        $mechanic = Database::getRow(
            'SELECT name, daily_capacity FROM mechanics WHERE mechanic_id = ?',
            [$mechanicId]
        );

        if (!$mechanic) {
            $response['message'] = 'Mechanic not found.';
            echo json_encode($response);
            exit;
        }

        // Check mechanic's availability (daily capacity)
        $bookedCount = Database::getRow(
            'SELECT COUNT(*) as count FROM appointments 
             WHERE mechanic_id = ? AND appointment_date = ? AND status != "Cancelled"',
            [$mechanicId, $appointmentDate]
        )['count'];

        if ($bookedCount >= $mechanic['daily_capacity']) {
            $response['message'] = $mechanic['name'] . ' is fully booked on this date.';
            
            // Find next available date
            $nextDate = findNextAvailableDate($mechanicId, $mechanic['daily_capacity']);
            if ($nextDate !== 'No available slots in next 30 days') {
                $response['nextAvailableDate'] = date('Y-m-d', strtotime($nextDate));
            }
        } else {
            $response['available'] = true;
            $response['message'] = $mechanic['name'] . ' is available on this date.';
        }

    } catch (Exception $e) {
        $response['message'] = 'Error checking availability: ' . $e->getMessage();
    }
    
    echo json_encode($response);
} else {
    echo json_encode(['available' => false, 'message' => 'Invalid request method']);
}

// Function to find next available date for a mechanic
function findNextAvailableDate($mechanicId, $dailyCapacity) {
    $date = date('Y-m-d', strtotime('+1 day')); // Start from tomorrow
    
    for ($i = 0; $i < 30; $i++) { // Check next 30 days
        $bookedCount = Database::getRow(
            'SELECT COUNT(*) as count FROM appointments 
             WHERE mechanic_id = ? AND appointment_date = ? AND status != "Cancelled"',
            [$mechanicId, $date]
        )['count'];

        if ($bookedCount < $dailyCapacity) {
            return $date;
        }
        $date = date('Y-m-d', strtotime($date . ' +1 day'));
    }
    
    return 'No available slots in next 30 days';
}
?>