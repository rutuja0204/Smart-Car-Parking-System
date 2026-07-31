<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $slot_number = $_POST['slot_number'];
    $user_id = $_SESSION['user_id'];

    $sql = "UPDATE slots SET status = 'occupied', last_reserved = NOW() WHERE slot_id = ? AND status = 'available'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $slot_number);
    
    if ($stmt->execute()) {
        $sql = "INSERT INTO reservations (user_id, slot_number) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $slot_number);
        $stmt->execute();
        echo "Slot reserved successfully!";
    } else {
        echo "Slot not available.";
    }
}
?>
