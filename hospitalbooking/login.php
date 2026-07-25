<?php
session_start();
require 'db.php';

// إذا كان مسجل دخول بالفعل، حوله للرئيسية
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - مستشفى نور الحياة</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1rem;">
    <div class="glass-card animate-fade" style="max-width: 400px; width: 100%;">
        <h2 style="text-align: center; margin-bottom: 2rem;">تسجيل الدخول</h2>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 0.8rem; border-radius: 8px; margin-bottom: 1.5rem; text-align: center; font-size: 0.9rem;">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="process_login.php" method="POST">
            <div class="form-group">
                <label>اسم المستخدم</label>
                <input type="text" name="username" placeholder="أدخل اسم المستخدم" required>
            </div>
            <div class="form-group">
                <label>كلمة المرور</label>
                <input type="password" name="password" placeholder="أدخل كلمة المرور" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">دخول</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="index.php" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;">العودة للرئيسية</a>
        </div>
    </div>
</body>
</html>
