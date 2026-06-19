<?php
// استدعاء API للحصول على البيانات
$ch = curl_init('http://example.com/api/user_permissions.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
$data = json_decode($data, true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة صلاحيات المستخدمين</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold">قائمة صلاحيات المستخدمين</h1>
        <ul>
            <?php foreach ($data as $user_permission) { ?>
                <li><?= $user_permission['name']; ?></li>
            <?php } ?>
        </ul>
    </div>
    <script>
        // استدعاء API للحصول على البيانات
        fetch('http://example.com/api/user_permissions.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>