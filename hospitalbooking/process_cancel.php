<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = $_POST['patient_name'] ?? '';
    $doctor_id = $_POST['doctor_id'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';

    if (empty($patient_name) || empty($doctor_id) || empty($appointment_time)) {
        $_SESSION['error'] = "الرجاء تعبئة جميع الحقول";
        header("Location: cancel.php");
        exit;
    }

    try {
        // التحقق من وجود الحجز ومطابقة البيانات
        $stmt = $pdo->prepare("SELECT id FROM appointments WHERE patient_name = ? AND doctor_id = ? AND appointment_time = ?");
        $stmt->execute([$patient_name, $doctor_id, $appointment_time]);
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($appointment) {
            // الحذف
            $deleteStmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
            $deleteStmt->execute([$appointment['id']]);
            $_SESSION['success'] = "تم حذف الحجز بنجاح";
            header("Location: cancel.php");
            exit;
        } else {
            $_SESSION['error'] = "لا يوجد حجز لهذه البيانات";
            header("Location: cancel.php");
            exit;
        }

    } catch (PDOException $e) {
        $_SESSION['error'] = "حدث خطأ: " . $e->getMessage();
        header("Location: cancel.php");
        exit;
    }
} else {
    header("Location: cancel.php");
    exit;
}
?>
