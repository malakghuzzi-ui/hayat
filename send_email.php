<?php
include 'db.php';

if(isset($_POST['donor_id']) && isset($_POST['donor_email'])) {
    $donor_id = $_POST['donor_id'];
    $donor_email = $_POST['donor_email'];

    //  تغيير حالة المتبرع إلى محجوز
    $update_sql = "UPDATE donors SET status=1 WHERE id=$donor_id";
    $conn->query($update_sql);

    //  فتح Gmail Web للإرسال
    $subject = urlencode("طلب تبرع بالدم");
    $body = urlencode("مرحباً، انا بحاجة للدم ارجو الرد بأسرع وقت ممكن جزاك الله خيراً.");
    $gmail_link = "https://mail.google.com/mail/?view=cm&fs=1&to=$donor_email&su=$subject&body=$body";

    // تحويل المستخدم مباشرة إلى نافذة Gmail Web
    header("Location: $gmail_link");
    exit;
} else {
    echo "<p class='error'> حدث خطأ: البيانات غير مكتملة.</p>";
}
?>
