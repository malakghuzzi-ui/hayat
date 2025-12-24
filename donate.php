<?php include "db.php"; ?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل متبرع</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<a href="index.html" class="fixed-back">⬅ الصفحة الرئيسية</a>
<?php
$showThankYou = false;
 //التحقق من ارسال الفورم
if (isset($_POST['submit'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $age = (int)$_POST['age'];
    $blood_type = $_POST['blood_type'];
    $phone = $_POST['phone'];
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
//فحص اذا الشخص مسحل سابقا
    $check_sql = "SELECT * FROM donors WHERE full_name='$full_name' AND blood_type='$blood_type' AND email='$email'" ;
    $result = $conn->query($check_sql);

    if($result->num_rows > 0) {
        echo "<p class='error'> هذا المتبرع مسجل مسبقًا!</p>";
    } else {
        //التحقق من نجاح ادخال البيانات
        $sql = "INSERT INTO donors (full_name, email, age, blood_type, phone, city, notes)
                VALUES ('$full_name', '$email', '$age', '$blood_type', '$phone', '$city', '$notes')";
        if ($conn->query($sql) === TRUE) {
            $showThankYou = true;
        } else {
            echo "<p class='error'> حدث خطأ: " . $conn->error . "</p>";
        }
    }
}
?>


<form method="POST">
    <label>الاسم الكامل:</label>
    <input type="text" name="full_name" placeholder="أدخل اسمك الكامل" required>

    <label>العمر:</label>
    <input type="number" name="age" placeholder="أدخل عمرك" required>

    <label>فصيلة الدم:</label>
    <select name="blood_type" required>
        <option value="">اختر فصيلة الدم</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
    </select>

    <label>رقم الهاتف:</label>
    <input type="text" name="phone" placeholder="أدخل رقم الهاتف" required>

    <label>المدينة:</label>
    <input type="text" name="city" placeholder="أدخل اسم المدينة" required>

    <label>البريد الإلكتروني:</label>
    <input type="email" name="email" placeholder="example@email.com" required>

    <label>ملاحظات (اختياري):</label>
    <textarea name="notes" placeholder="يمكنك إضافة أي ملاحظات"></textarea>

    <button type="submit" name="submit">تسجيل</button>
</form>

<!-- رسالة الشكر -->
 <div id="thankYouOverlay"></div>
<div id="thankYouMessage">شكراً لمساهمتك في إنقاذ حياة ❤️</div>

<script>
//عرض رسالة الشكر
function showThankYou() {
    const msg = document.getElementById("thankYouMessage");
    const overlay = document.getElementById("thankYouOverlay");

    overlay.style.display = "block"; // عرض الخلفية
    msg.classList.add("show");

    setTimeout(() => {
        msg.classList.remove("show");
        overlay.style.display = "none"; // اخفاء الخلفية بعد 3 ثواني
    }, 3000);
}

// إذا تم التسجيل بنجاح يتم تنفيذ الدالة 
<?php if($showThankYou): ?>
showThankYou();
<?php endif; ?>
</script>

</body>
</html>
