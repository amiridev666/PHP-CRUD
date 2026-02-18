<?php
session_start();
session_unset();    // مسح كافة متغيرات الجلسة
session_destroy();  // تدمير الجلسة تماماً
header("location:login.php"); // العودة لصفحة الدخول
exit();
?>