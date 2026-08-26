<?php
// جلب المسار الحالي للطلب (مثل /login.php أو /movie.php?id=5)
$request_uri = $_SERVER['REQUEST_URI'];

// التوجيه المباشر إلى الموقع الجديد مع الحفاظ على المسار
header("HTTP/1.1 301 Moved Permanently");
header("Location: https://kyou.online/yuki" . $request_uri);
exit();
?>