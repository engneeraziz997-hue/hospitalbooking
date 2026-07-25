<?php
session_start();
require 'db.php';

$search_results = null;
if (isset($_GET['query'])) {
    $q = "%" . $_GET['query'] . "%";
    $stmt = $pdo->prepare("SELECT appointments.*, doctors.name as doc_name, departments.name as dept_name 
                           FROM appointments 
                           JOIN doctors ON appointments.doctor_id = doctors.id 
                           JOIN departments ON doctors.department_id = departments.id
                           WHERE patient_name LIKE ? OR patient_phone LIKE ? 
                           ORDER BY created_at DESC");
    $stmt->execute([$q, $q]);
    $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الاستعلام عن حجز - مستشفى نور الحياة</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container animate-fade" style="max-width: 800px; padding-top: 4rem;">
        <div class="glass-card">
            <h2 style="text-align: center;">الاستعلام عن موعدك</h2>
            <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">أدخل اسمك أو رقم هاتفك للبحث عن تفاصيل حجزك</p>
            
            <form method="GET" style="display: flex; gap: 1rem; margin-bottom: 3rem;">
                <input type="text" name="query" placeholder="بحث بالاسم أو رقم الهاتف..." required style="flex: 1;">
                <button type="submit" class="btn btn-primary">بحث الآن</button>
            </form>

            <?php if ($search_results !== null): ?>
                <?php if (count($search_results) > 0): ?>
                    <div class="results">
                        <?php foreach ($search_results as $res): ?>
                            <div style="border: 1px solid #e2e8f0; padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; background: #f8fafc;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                    <span style="font-weight: 800; color: var(--primary-color);">حجز رقم #<?php echo $res['id']; ?></span>
                                    <span class="status-badge" style="background: <?php echo $res['status']=='confirmed'?'#dcfce7':'#fef9c3'; ?>; color: <?php echo $res['status']=='confirmed'?'#166534':'#854d0e'; ?>; padding: 0.2rem 0.8rem; border-radius: 20px; font-size: 0.8rem;">
                                        <?php echo $res['status'] == 'pending' ? 'بانتظار التأكيد' : ($res['status'] == 'confirmed' ? 'تم التأكيد' : 'ملغي'); ?>
                                    </span>
                                </div>
                                <p><strong>المريض:</strong> <?php echo htmlspecialchars($res['patient_name']); ?></p>
                                <p><strong>الطبيب:</strong> <?php echo htmlspecialchars($res['doc_name']); ?> (<?php echo htmlspecialchars($res['dept_name']); ?>)</p>
                                <p><strong>الوقت:</strong> <span style="color: var(--primary-color); font-weight: 700;"><?php echo $res['appointment_time']; ?></span></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: #ef4444;">عذراً، لم يتم العثور على أي حجوزات تطابق بحثك.</p>
                <?php endif; ?>
            <?php endif; ?>

            <div style="text-align: center; margin-top: 2rem;">
                <a href="index.php" class="btn btn-outline">العودة للرئيسية</a>
            </div>
        </div>
    </div>
</body>
</html>
