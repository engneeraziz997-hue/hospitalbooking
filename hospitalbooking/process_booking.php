<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = $_POST['patient_name'] ?? '';
    $patient_phone = $_POST['patient_phone'] ?? '';
    $doctor_id = $_POST['doctor_id'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if (empty($patient_name) || empty($doctor_id) || empty($appointment_time)) {
        $_SESSION['error'] = "الرجاء تعبئة جميع الحقول الإجبارية";
        header("Location: booking.php");
        exit;
    }

    setcookie('patient_name', $patient_name, time() + (86400 * 30), "/");

    try {
        // التحقق من أن الموعد متاح
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_time = ? AND status != 'cancelled'");
        $stmt->execute([$doctor_id, $appointment_time]);
        if ($stmt->fetchColumn() > 0) {
            $_SESSION['error'] = "عذراً، هذا الموعد تم حجزه للتو. الرجاء اختيار وقت آخر.";
            header("Location: booking.php");
            exit;
        }

        // إدخال الحجز المطور
        $stmt = $pdo->prepare("INSERT INTO appointments (patient_name, patient_phone, doctor_id, appointment_time, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$patient_name, $patient_phone, $doctor_id, $appointment_time, $notes]);

        $_SESSION['success'] = "تم حجز موعدك بنجاح! ننتظرك في الموعد المحدد.";
        header("Location: booking.php");
        exit;

    } catch (PDOException $e) {
        $_SESSION['error'] = "حدث خطأ: " . $e->getMessage();
        header("Location: booking.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
