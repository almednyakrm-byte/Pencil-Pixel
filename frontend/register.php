<?php
// استدعاء API لتسجيل المستخدم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ch = curl_init('http://example.com/api/auth.php');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_POST));
    $data = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($data, true);
    if ($data['success']) {
        // تسجيل المستخدم بنجاح
    } else {
        // خطأ في تسجيل المستخدم
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل المستخدم</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold">تسجيل المستخدم</h1>
        <form method="post">
            <input type="text" name="username" placeholder="اسم المستخدم">
            <input type="email" name="email" placeholder="البريد الإلكتروني">
            <input type="password" name="password" placeholder="كلمة المرور">
            <button type="submit">تسجيل المستخدم</button>
        </form>
    </div>
    <script>
        // استدعاء API لتسجيل المستخدم
        const form = document.querySelector('form');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            fetch('http://example.com/api/auth.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    username: document.querySelector('input[name="username"]').value,
                    email: document.querySelector('input[name="email"]').value,
                    password: document.querySelector('input[name="password"]').value
                })
            })
                .then(response => response.json())
                .then(data => console.log(data));
        });
    </script>
</body>
</html>