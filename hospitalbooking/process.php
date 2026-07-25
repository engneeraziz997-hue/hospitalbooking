<?php
session_start();



$date = date("Y-m-d");
$day  = date("l"); 

function isWithinWorkingHours($time) {
    $t = strtotime($time);

    $morning_start = strtotime("08:00");
    $morning_end   = strtotime("13:00");

    $evening_start = strtotime("16:00");
    $evening_end   = strtotime("20:00");

    return ($t >= $morning_start && $t < $morning_end)
        || ($t >= $evening_start && $t < $evening_end);
}

function isTimeBooked($doctor_id, $date, $time, $bookings) {
    foreach ($bookings as $b) {
        list($d_id, , $d, , $t) = explode("|", $b);
        if ($d_id == $doctor_id && $d == $date && $t == $time) {
            return true;
        }
    }
    return false;
}




// فحص الخمول
if (time() - $_SESSION['last_activity'] > 30) {
    header("Location: timeout.php");
    exit;
}
$_SESSION['last_activity'] = time();

$patient = $_POST['patient'];
$doctor_id = $_POST['doctor_id'];

$start_times = [
    ["08:00", "13:00"],
    ["16:00", "20:00"]
];

// قراءة الحجوزات
$bookings = file("data/bookings.txt", FILE_IGNORE_NEW_LINES);

// حساب الوقت التالي
function getNextAvailableTime($doctor_id, $bookings) {
    $current = strtotime("08:00");

    while (true) {
        $time = date("H:i", $current);

        if (!isWithinWorkingHours($time)) {
            // الانتقال إلى الفترة المسائية
            if ($current < strtotime("13:00")) {
                $current = strtotime("16:00");
                continue;
            } else {
                return null; // انتهى الدوام
            }
        }

    if (!isTimeBooked($doctor_id, $date, $time, $bookings)) {
    return $time;
        }


        $current += 1800; // +30 دقيقة
    }
}


// $time = getNextTime($doctor_id, $bookings);

$time = getNextAvailableTime($doctor_id, $bookings);

if ($time === null) {
    die("❌ لا يوجد مواعيد متاحة لهذا الطبيب اليوم");
}

if (!isWithinWorkingHours($time)) {
    die("❌ الوقت خارج ساعات الدوام");
}


?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تأكيد الحجز</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h3>الوقت المقترح</h3>
    <p>موعدك المقترح: <strong><?php echo $time; ?></strong></p>

    <form method="post">
        <input type="hidden" name="confirm" value="1">
        <button>تأكيد الحجز</button>
    </form>
</div>

<?php
if (isset($_POST['confirm'])) {
    file_put_contents(
    "data/bookings.txt",
    "$doctor_id|$patient|$date|$day|$time\n",
    FILE_APPEND
);

    echo "<p>✅ تم الحجز بنجاح</p>";
}
?>


<p>التاريخ: <strong><?php echo $date; ?></strong></p>
<p>اليوم: <strong><?php echo $day; ?></strong></p>
<p>الوقت: <strong><?php echo $time; ?></strong></p>

</body>
</html>
