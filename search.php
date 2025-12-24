<?php include "db.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>البحث عن متبرع</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<a href="index.html" class="fixed-back">⬅ الصفحة الرئيسية</a>

<form method="GET">
    <label>اختر فصيلة الدم:</label>
    <select name="blood_type" required>
        <option value="">اختر الفصيلة</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
    </select>
    <label>المدينة:</label>
    <input type="text" name="city" placeholder="مثال: نابلس" required>
    <button type="submit">بحث</button>
</form>

<?php
//اذا تم الادخال
if (isset($_GET['blood_type']) && isset($_GET['city'])) {

    $blood = $_GET['blood_type'];
    $city  = $_GET['city'];
    $sql = "SELECT * FROM donors
        WHERE blood_type='$blood'
        ORDER BY (city = '$city') DESC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        echo "<h3>المتبرعين بفصيلة $blood:</h3> ";
        echo "<div class='donors-container'>";

        while ($row = $result->fetch_assoc()) {

            $status_text = ($row['status'] == 0) ? "متاح" : "محجوز";
            //عرض البيانات
            echo "<div class='donor'>";
            echo "<strong>الاسم:</strong> {$row['full_name']}<br>";
            echo "<strong>العمر:</strong> {$row['age']}<br>";
            echo "<strong>المدينة:</strong> {$row['city']}<br>";
            echo "<strong>الهاتف:</strong> {$row['phone']}<br>";
            echo "<strong>الإيميل:</strong> {$row['email']}<br>";

            if (!empty($row['notes'])) {
                echo "<strong>ملاحظات:</strong> {$row['notes']}<br>";
            }

            echo "<strong>الحالة:</strong> $status_text<br>";
           //زر مراسلة المتبرع
            if ($row['status'] == 0) {
                echo "<form method='POST' action='send_email.php' target='_blank'>";
                echo "<input type='hidden' name='donor_id' value='{$row['id']}'>";
                echo "<input type='hidden' name='donor_email' value='{$row['email']}'>";
                echo "<button type='submit' class='btn'>راسل المتبرع ✉️</button>";
                echo "</form>";
            } else {
                echo "<button class='btn' disabled>تم الحجز</button>";
            }

            echo "</div>"; // donor
        }

        echo "</div>"; // donors-container

    } else {
        echo "<p class='error'>❌ لا يوجد متبرعين بهذه الفصيلة.</p>";
    }
}
?>

</body>
</html>
