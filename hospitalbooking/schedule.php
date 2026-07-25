<?php
session_start();
require 'db.php';

// 1. جلب قائمة الأطباء مع أقسامهم
$doctors = [];
try {
    $stmt = $pdo->query("SELECT doctors.*, departments.name as dept_name 
                         FROM doctors 
                         JOIN departments ON doctors.department_id = departments.id 
                         ORDER BY doctors.id");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $doctors[$row['id']] = [
            'name' => $row['name'],
            'spec' => $row['dept_name'],
            'bookings' => []
        ];
    }

    // 2. جلب الحجوزات وربطها بالأطباء
    $stmt = $pdo->query("SELECT * FROM appointments WHERE status != 'cancelled' ORDER BY appointment_time");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $doc_id = $row['doctor_id'];
        if (isset($doctors[$doc_id])) {
            $doctors[$doc_id]['bookings'][] = [
                'patient' => $row['patient_name'],
                'time' => $row['appointment_time']
            ];
        }
    }
} catch (PDOException $e) {
    die("خطأ في جلب البيانات: " . $e->getMessage());
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>جدول المواعيد - مستشفى نور الحياة</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .doctor-section {
            background-color: white;
            border: 1px solid #e2e8f0;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-md);
        }
        .doctor-header {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .doctor-title {
            color: var(--primary-color);
            font-size: 1.25rem;
            font-weight: 700;
        }
        .doctor-spec {
            color: var(--text-secondary);
            font-size: 0.9rem;
            background-color: #f1f5f9;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
        }
        .empty-msg {
            text-align: center;
            color: var(--text-secondary);
            font-style: italic;
            padding: 1rem;
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 900px;">
    <h2>جدول المواعيد - عرض حسب الطبيب</h2>

    <?php foreach ($doctors as $doc_id => $docData): ?>
        <div class="doctor-section">
            <div class="doctor-header">
                <span class="doctor-title"><?php echo htmlspecialchars($docData['name']); ?></span>
                <span class="doctor-spec"><?php echo htmlspecialchars($docData['spec']); ?></span>
            </div>

            <?php if (empty($docData['bookings'])): ?>
                <div class="empty-msg">لا توجد مواعيد مسجلة حتى الآن.</div>
            <?php else: ?>
                <?php
                usort($docData['bookings'], function($a, $b) {
                    return strcmp($a['time'], $b['time']);
                });
                ?>
                <table>
                    <thead>
                        <tr>
                            <th style="background-color: #f8fafc;">المريض</th>
                            <th style="background-color: #f8fafc;">الوقت</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($docData['bookings'] as $appt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($appt['patient']); ?></td>
                                <td><span style="font-weight:bold; color:var(--primary-color);"><?php echo $appt['time']; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <div class="nav-links">
        <a href="index.php">عودة للرئيسية</a>
    </div>
</div>

</body>
</html>
