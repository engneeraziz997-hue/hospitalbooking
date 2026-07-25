<?php
require 'db.php';

header('Content-Type: application/json');

if (!isset($_GET['doctor_id'])) {
    echo json_encode(['error' => 'Doctor ID is required']);
    exit;
}

$doctor_id = $_GET['doctor_id'];

// جلب الأوقات من قاعدة البيانات
$stmt = $pdo->query("SELECT slot_time FROM time_slots ORDER BY slot_time");
$all_slots = $stmt->fetchAll(PDO::FETCH_COLUMN);

// جلب المواعيد المحجوزة لهذا الطبيب
try {
    $stmt = $pdo->prepare("SELECT appointment_time FROM appointments WHERE doctor_id = ? AND status != 'cancelled'");
    $stmt->execute([$doctor_id]);
    $booked_slots = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

// تجهيز النتائج (الموعد وحالته)
$schedule = [];
foreach ($all_slots as $slot) {
    $schedule[] = [
        'time' => $slot,
        'available' => !in_array($slot, $booked_slots)
    ];
}

echo json_encode($schedule);
?>
