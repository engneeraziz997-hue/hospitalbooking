<?php
session_start();
require 'db.php';
$patient_name_cookie = $_COOKIE['patient_name'] ?? '';
$depts = $pdo->query("SELECT * FROM departments")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حجز موعد جديد - مستشفى نور الحياة</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <script>
        let currentDoctors = [];

        function loadDoctors(deptId) {
            const docSelect = document.getElementById('doctor');
            const scheduleContainer = document.getElementById('schedule');
            const profileCard = document.getElementById('doctor-profile');
            docSelect.innerHTML = '<option value="">-- جاري التحميل... --</option>';
            scheduleContainer.innerHTML = '<p style="color: #777;">الرجاء اختيار طبيب لعرض الأوقات المتاحة.</p>';
            profileCard.style.display = 'none';

            if (!deptId) {
                docSelect.innerHTML = '<option value="">-- اختر القسم أولاً --</option>';
                return;
            }

            fetch(`api_doctors.php?dept_id=${deptId}`)
                .then(res => res.json())
                .then(data => {
                    currentDoctors = data;
                    docSelect.innerHTML = '<option value="">-- اختر الطبيب --</option>';
                    data.forEach(doc => {
                        docSelect.innerHTML += `<option value="${doc.id}">${doc.name}</option>`;
                    });
                });
        }

        function loadSchedule(doctorId) {
            const profileCard = document.getElementById('doctor-profile');
            const scheduleContainer = document.getElementById('schedule');
            
            if (!doctorId) {
                scheduleContainer.innerHTML = '';
                profileCard.style.display = 'none';
                return;
            }

            // Show Doctor Profile
            const doc = currentDoctors.find(d => d.id == doctorId);
            if (doc) {
                document.getElementById('doc-name-display').textContent = doc.name;
                document.getElementById('doc-bio-display').textContent = doc.bio || 'لا توجد نبذة متوفرة.';
                document.getElementById('doc-avatar').src = doc.image_url || 'doctor_avatar_placeholder_1767134433316.png';
                profileCard.style.display = 'block';
            }

            fetch(`api.php?doctor_id=${doctorId}`)
                .then(response => response.json())
                .then(data => {
                    scheduleContainer.innerHTML = '';
                    
                    data.forEach(slot => {
                        const div = document.createElement('div');
                        div.className = 'time-slot';
                        div.style = "display: inline-block; margin: 5px;";
                        
                        const input = document.createElement('input');
                        input.type = 'radio';
                        input.name = 'appointment_time';
                        input.value = slot.time;
                        input.id = `slot_${slot.time}`;
                        input.required = true;
                        input.style.display = "none";
                        
                        if (!slot.available) input.disabled = true;

                        const label = document.createElement('label');
                        label.htmlFor = `slot_${slot.time}`;
                        label.textContent = slot.time;
                        label.style = `
                            padding: 10px 20px;
                            border-radius: 10px;
                            border: 2px solid ${slot.available ? 'var(--primary-color)' : '#e2e8f0'};
                            cursor: ${slot.available ? 'pointer' : 'not-allowed'};
                            display: block;
                            background: ${slot.available ? 'transparent' : '#f1f5f9'};
                            color: ${slot.available ? 'var(--primary-color)' : '#94a3b8'};
                            font-weight: bold;
                            transition: var(--transition);
                        `;
                        
                        input.onchange = () => {
                            document.querySelectorAll('#schedule label').forEach(l => l.style.background = 'transparent');
                            label.style.background = 'var(--primary-color)';
                            label.style.color = 'white';
                        };

                        div.appendChild(input);
                        div.appendChild(label);
                        scheduleContainer.appendChild(div);
                    });
                });
        }
    </script>
</head>
<body style="padding: 2rem 0;">
    <div class="container animate-fade" style="max-width: 800px;">
            <nav style="display: flex; justify-content: center; gap: 2rem; margin-bottom: 2rem;">
                <a href="index.php" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">الرئيسية</a>
                <a href="status.php" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">الاستعلام عن حجز</a>
            </nav>

            <h2 style="text-align: center; margin-bottom: 2rem;">حجز موعد طبي</h2>
            
            <!-- Doctor Profile Modal-like card -->
            <div id="doctor-profile" style="display: none; background: #eff6ff; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border: 1px active solid #bfdbfe; animate: fadeIn 0.3s;">
                <div style="display: flex; gap: 1.5rem; align-items: center;">
                    <img id="doc-avatar" src="doctor_avatar_placeholder_1767134433316.png" style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid white; box-shadow: var(--shadow-md);">
                    <div>
                        <h4 id="doc-name-display" style="margin: 0; color: var(--primary-color);">اسم الطبيب</h4>
                        <p id="doc-bio-display" style="margin: 0.5rem 0 0; font-size: 0.9rem; color: var(--text-muted);">نبذة عن الطبيب...</p>
                    </div>
                </div>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; border: 1px solid #bbf7d0;">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; border: 1px solid #fecaca;">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form action="process_booking.php" method="POST">
                <div class="grid grid-cols-2">
                    <div class="form-group">
                        <label>اسم المريض بالكامل</label>
                        <input type="text" name="patient_name" value="<?php echo htmlspecialchars($patient_name_cookie); ?>" placeholder="مثال: أحمد محمد علي" required>
                    </div>
                    <div class="form-group">
                        <label>رقم الهاتف</label>
                        <input type="tel" name="patient_phone" placeholder="05xxxxxxxx" required>
                    </div>
                </div>

                <div class="grid grid-cols-2">
                    <div class="form-group">
                        <label>اختر التخصص (القسم)</label>
                        <select onchange="loadDoctors(this.value)" required>
                            <option value="">-- اختر القسم --</option>
                            <?php foreach ($depts as $d): ?>
                                <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>اختر الطبيب</label>
                        <select id="doctor" name="doctor_id" onchange="loadSchedule(this.value)" required>
                            <option value="">-- اختر القسم أولاً --</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 1rem;">
                    <label>الأوقات المتاحة لهذا اليوم</label>
                    <div id="schedule" style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; min-height: 100px;">
                        <p style="color: #777; text-align: center;">الرجاء تحديد الطبيب أولاً</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>ملاحظات إضافية (اختياري)</label>
                    <textarea name="notes" rows="2" placeholder="اكتب أي معلومات طبية هامة هنا..."></textarea>
                </div>

                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 2;">تأكيد موعد الحجز</button>
                    <a href="index.php" class="btn btn-outline" style="flex: 1;">العودة للرئيسية</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
