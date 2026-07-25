<?php
session_start();
require 'db.php';
$patient_name_cookie = $_COOKIE['patient_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إلغاء حجز</title>
    <link rel="stylesheet" href="style.css">
    <script>
        // دالة بسيطة لتوليد الأوقات دون الرجوع للشبكة لأننا نريد الإلغاء فقط
        function loadAllTimes() {
            const container = document.getElementById('schedule');
            container.innerHTML = '';
            
            const startHour = 7;
            const endHour = 18;
            
            for (let h = startHour; h < endHour; h++) {
                for (let m = 0; m < 60; m += 15) {
                    let hourStr = h.toString().padStart(2, '0');
                    let minStr = m.toString().padStart(2, '0');
                    let time = `${hourStr}:${minStr}`;
                    
                    const div = document.createElement('div');
                    div.className = 'time-slot';
                    
                    const input = document.createElement('input');
                    input.type = 'radio';
                    input.name = 'appointment_time';
                    input.value = time;
                    input.id = `slot_${time}`;
                    input.required = true;
                    
                    const label = document.createElement('label');
                    label.htmlFor = `slot_${time}`;
                    label.textContent = time;
                    
                    div.appendChild(input);
                    div.appendChild(label);
                    container.appendChild(div);
                }
            }
        }

        window.onload = loadAllTimes;
    </script>
</head>
<body>
    <div class="container">
        <h2>إلغاء موعد سابق</h2>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="message success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php elseif (isset($_SESSION['error'])): ?>
            <div class="message error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form action="process_cancel.php" method="POST">
            <div class="form-group">
                <label for="patient_name">اسم المريض:</label>
                <input type="text" id="patient_name" name="patient_name" value="<?php echo htmlspecialchars($patient_name_cookie); ?>" required>
            </div>

            <div class="form-group">
                <label for="doctor">اختر الطبيب:</label>
                <select id="doctor" name="doctor_id" required>
                    <option value="">-- اختر طبيب --</option>
                    <?php
                    $stmt = $pdo->query("SELECT doctors.*, departments.name as dept_name FROM doctors JOIN departments ON doctors.department_id = departments.id");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='{$row['id']}'>{$row['name']} - {$row['dept_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>وقت الحجز المراد إلغاؤه:</label>
                <div id="schedule" class="time-slots">
                    <!-- سيتم تحميل الأوقات تلقائياً -->
                </div>
            </div>

            <button type="submit" class="btn btn-danger">تأكيد الإلغاء</button>
            <a href="index.php" class="btn btn-primary" style="text-align:center; background-color: gray;">عودة للرئيسية</a>
        </form>
    </div>
</body>
</html>
