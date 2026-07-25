<?php
session_start();
require 'db.php';

// حماية الصفحة: يسمح فقط للمديرين بالدخول
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle Add Doctor
if (isset($_POST['add_doctor'])) {
    $name = $_POST['name'];
    $dept_id = $_POST['dept_id'];
    $bio = $_POST['bio'];
    $stmt = $pdo->prepare("INSERT INTO doctors (name, department_id, bio) VALUES (?, ?, ?)");
    $stmt->execute([$name, $dept_id, $bio]);
    header("Location: admin.php?success=1");
    exit;
}

// Handle Status Change
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = $_GET['id'];
    $status = ($action == 'confirm') ? 'confirmed' : 'cancelled';
    $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    header("Location: admin.php");
    exit;
}

// Fetch Data
$depts = $pdo->query("SELECT * FROM departments")->fetchAll(PDO::FETCH_ASSOC);
$doctors = $pdo->query("SELECT doctors.*, departments.name as dept_name FROM doctors JOIN departments ON doctors.department_id = departments.id")->fetchAll(PDO::FETCH_ASSOC);
$appts = $pdo->query("SELECT appointments.*, doctors.name as doc_name FROM appointments JOIN doctors ON appointments.doctor_id = doctors.id ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - إدارة المستشفى</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: #f1f5f9;">
    <div class="container">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
            <h2>لوحة إدارة مستشفى نور الحياة</h2>
            <a href="index.php" class="btn btn-outline">العودة للموقع</a>
        </header>

        <div class="grid grid-cols-2">
            <!-- Form Card -->
            <div class="glass-card">
                <h3>إضافة طبيب جديد</h3>
                <form action="admin.php" method="POST">
                    <div class="form-group">
                        <label>اسم الطبيب</label>
                        <input type="text" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>القسم</label>
                        <select name="dept_id" required>
                            <?php foreach ($depts as $d): ?>
                                <option value="<?php echo $d['id']; ?>"><?php echo $d['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>نبذة مختصرة</label>
                        <textarea name="bio" rows="3"></textarea>
                    </div>
                    <button type="submit" name="add_doctor" class="btn btn-primary" style="width: 100%;">حفظ البيانات</button>
                </form>
            </div>

            <!-- Stats/Overview -->
            <div class="glass-card">
                <h3>إحصائيات سريعة</h3>
                <div class="grid grid-cols-2">
                    <div style="background: var(--primary-color); color: white; padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <span style="display: block; font-size: 2rem; font-weight: 800;"><?php echo count($doctors); ?></span>
                        طبيب مسجل
                    </div>
                    <div style="background: var(--accent-color); color: white; padding: 1.5rem; border-radius: 12px; text-align: center;">
                        <span style="display: block; font-size: 2rem; font-weight: 800;"><?php echo count($appts); ?></span>
                        حجز مفعّل
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card" style="margin-top: 2rem;">
            <h3>قائمة الأطباء الممارسين</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th style="padding: 1rem; text-align: right;">الاسم</th>
                        <th style="padding: 1rem; text-align: right;">القسم</th>
                        <th style="padding: 1rem; text-align: right;">النبذة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctors as $doc): ?>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($doc['name']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($doc['dept_name']); ?></td>
                            <td style="padding: 1rem; font-size: 0.9rem; color: var(--text-muted);"><?php echo htmlspecialchars($doc['bio']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="glass-card" style="margin-top: 2rem;">
            <h3>إدارة الحجوزات الأخيرة</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th style="padding: 1rem; text-align: right;">المريض</th>
                        <th style="padding: 1rem; text-align: right;">الطبيب</th>
                        <th style="padding: 1rem; text-align: right;">الوقت</th>
                        <th style="padding: 1rem; text-align: right;">الحالة</th>
                        <th style="padding: 1rem; text-align: right;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appts as $appt): ?>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($appt['patient_name']); ?></td>
                            <td style="padding: 1rem;"><?php echo htmlspecialchars($appt['doc_name']); ?></td>
                            <td style="padding: 1rem;"><?php echo $appt['appointment_time']; ?></td>
                            <td style="padding: 1rem;">
                                <span style="background: <?php echo $appt['status']=='confirmed'?'#dcfce7':'#fef9c3'; ?>; padding: 0.2rem 0.5rem; border-radius: 5px; font-size: 0.8rem;">
                                    <?php echo $appt['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 1rem;">
                                <?php if ($appt['status'] == 'pending'): ?>
                                    <a href="admin.php?action=confirm&id=<?php echo $appt['id']; ?>" class="btn btn-primary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">تأكيد</a>
                                    <a href="admin.php?action=cancel&id=<?php echo $appt['id']; ?>" class="btn btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; border-color: #ef4444; color: #ef4444;">إلغاء</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
