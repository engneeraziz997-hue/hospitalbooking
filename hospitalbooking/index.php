<?php
session_start();
require 'db.php';

// Fetch departments for the landing page
$deps = $pdo->query("SELECT * FROM departments")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مستشفى نور الحياة - الرعاية المبتكرة</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.7)), url('modern_hospital_bg_1767134022182.png');
            background-size: cover;
            background-position: center;
            border-radius: 0 0 50px 50px;
            margin-bottom: 4rem;
        }
        .dept-card {
            text-align: center;
            padding: 2.5rem;
        }
        .dept-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
    </style>
</head>
<body>
    <header class="hero animate-fade">
        <div class="container">
            <nav style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
                <div class="logo" style="font-size: 1.5rem; font-weight: 800; color: var(--primary-color);">نور الحياة</div>
                <div class="nav-links" style="display: flex; gap: 1rem; align-items: center;">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span style="font-weight: 600; color: var(--text-muted); margin-left:1rem;">مرحباً، <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="admin.php" class="btn btn-outline" style="padding: 0.5rem 1rem;">لوحة التحكم</a>
                        <?php endif; ?>
                        <a href="logout.php" class="btn btn-outline" style="padding: 0.5rem 1rem; border-color: #ef4444; color: #ef4444;">خروج</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline" style="padding: 0.5rem 1rem;">دخول الموظفين</a>
                    <?php endif; ?>
                </div>
            </nav>
            <h1>رعايتكم هي أولويتنا القصوى</h1>
            <p style="font-size: 1.2rem; color: var(--text-muted); max-width: 600px; margin: 0 auto 2rem;">نقدم لك أحدث التقنيات الطبية مع نخبة من الأطباء الاستشاريين في كافة التخصصات.</p>
            <div class="cta" style="display: flex; justify-content: center; gap: 1rem;">
                <a href="booking.php" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1.1rem;">احجز موعدك الآن</a>
                <a href="status.php" class="btn btn-outline" style="padding: 1rem 2.5rem; font-size: 1.1rem; background: rgba(255,255,255,0.5);">الاستعلام عن حجز</a>
                <a href="schedule.php" class="btn btn-outline" style="padding: 1rem 2.5rem; font-size: 1.1rem;">جدول المواعيد</a>
            </div>
        </div>
    </header>

    <main class="container">
        <h2 style="text-align: center; margin-bottom: 3rem;">أقسامنا المتخصصة</h2>
        <div class="grid grid-cols-4">
            <?php 
            $icons = ['heart' => '❤️', 'baby' => '👶', 'bone' => '🦴', 'sparkles' => '✨'];
            foreach ($deps as $dept): ?>
                <div class="glass-card dept-card">
                    <span class="dept-icon"><?php echo $icons[$dept['icon']] ?? '🏥'; ?></span>
                    <h3><?php echo htmlspecialchars($dept['name']); ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($dept['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <footer style="margin-top: 5rem; padding: 3rem 0; background: var(--white); text-align: center; border-radius: 50px 50px 0 0;">
        <p style="color: var(--text-muted);">© 2025 مستشفى نور الحياة الطبي. جميع الحقوق محفوظة.</p>
    </footer>
</body>
</html>
