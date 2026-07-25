<?php
// إعدادات قاعدة البيانات (MySQL / XAMPP)
$host = 'localhost';
$db_name = 'hospital_db';
$username = 'root';
$password = ''; 

try {
    // الاتصال الأولي لإنشاء قاعدة البيانات
    $temp_pdo = new PDO("mysql:host=$host", $username, $password);
    $temp_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $temp_pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // الاتصال الفعلي بقاعدة البيانات المحددة
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // إنشاء الجداول إذا لم تكن موجودة
    
    // 1. جدول الأقسام (تخصصات المستشفى)
    $pdo->exec("CREATE TABLE IF NOT EXISTS departments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE,
        description TEXT,
        icon VARCHAR(50) 
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // 2. جدول الأطباء المطور
    $pdo->exec("CREATE TABLE IF NOT EXISTS doctors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        department_id INT NOT NULL,
        bio TEXT,
        image_url VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // 3. جدول الحجوزات المطور
    $pdo->exec("CREATE TABLE IF NOT EXISTS appointments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        patient_name VARCHAR(255) NOT NULL,
        patient_phone VARCHAR(20),
        doctor_id INT NOT NULL,
        appointment_time VARCHAR(50) NOT NULL,
        status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_doctor_new FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // 4. جدول الأوقات (المواعيد الثابتة)
    $pdo->exec("CREATE TABLE IF NOT EXISTS time_slots (
        id INT AUTO_INCREMENT PRIMARY KEY,
        slot_time VARCHAR(10) NOT NULL UNIQUE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // 5. جدول المستخدمين (للصلاحيات)
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // بذر البيانات (Seeding)
    
    // المستخدمين الافتراضيين
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    if ($stmt->fetchColumn() == 0) {
        $insert = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        // كلمة المرور الافتراضية: admin123 و user123
        $insert->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
        $insert->execute(['user', password_hash('user123', PASSWORD_DEFAULT), 'user']);
    }
    
    // الأوقات (7 صباحاً إلى 6 مساءً)
    $stmt = $pdo->query("SELECT COUNT(*) FROM time_slots");
    if ($stmt->fetchColumn() == 0) {
        $start = strtotime('07:00');
        $end = strtotime('18:00');
        $insert = $pdo->prepare("INSERT INTO time_slots (slot_time) VALUES (?)");
        for ($t = $start; $t <= $end; $t += 15 * 60) {
            $insert->execute([date('H:i', $t)]);
        }
    }

    // الأقسام
    $stmt = $pdo->query("SELECT COUNT(*) FROM departments");
    if ($stmt->fetchColumn() == 0) {
        $deps = [
            ['قلبية', 'علاج أمراض القلب والأوعية الدموية', 'heart'],
            ['أطفال', 'رعاية صحية شاملة للأطفال', 'baby'],
            ['عظام', 'علاج المشاكل الهيكلية والكسور', 'bone'],
            ['جلدية', 'عناية بالبشرة والأمراض الجلدية', 'sparkles']
        ];
        $insert = $pdo->prepare("INSERT INTO departments (name, description, icon) VALUES (?, ?, ?)");
        foreach ($deps as $d) $insert->execute($d);
    }

    // الأطباء
    $stmt = $pdo->query("SELECT COUNT(*) FROM doctors");
    if ($stmt->fetchColumn() == 0) {
        $docs = [
            ['د. أحمد العمري', 1, 'خبير في جراحة القلب والقسطرة.', 'doctor_avatar_placeholder_1767134433316.png'],
            ['د. سارة خالد', 2, 'أخصائية طب أطفال ببراعة في التعامل مع الرضع.', 'doctor_avatar_placeholder_1767134433316.png'],
            ['د. محمد ناصر', 3, 'استشاري جراحة العظام والمفاصل.', 'doctor_avatar_placeholder_1767134433316.png'],
            ['د. فاطمة علي', 4, 'خبيرة في العلاج التجميلي والجلدي.', 'doctor_avatar_placeholder_1767134433316.png']
        ];
        $insert = $pdo->prepare("INSERT INTO doctors (name, department_id, bio, image_url) VALUES (?, ?, ?, ?)");
        foreach ($docs as $d) $insert->execute($d);
    }

} catch (PDOException $e) {
    die("خطأ في الاتصال: " . $e->getMessage());
}
?>


