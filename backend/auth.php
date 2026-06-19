<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// تسجيل دخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = "SELECT * FROM user WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // إذا وجد المستخدم، قم بإنشاء جلسة
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        return json_encode(['success' => true, 'message' => 'Logged in successfully']);
    } else {
        return json_encode(['success' => false, 'message' => 'Invalid username or password']);
    }
}

// تسجيل مستخدم
function register($username, $password, $email) {
    // استعلام لإضافة مستخدم جديد
    $query = "INSERT INTO user (username, password, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $username, $password, $email);
    $stmt->execute();
    
    // إذا تم إضافة المستخدم بنجاح، قم بإنشاء جلسة
    if ($stmt->affected_rows > 0) {
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['username'] = $username;
        return json_encode(['success' => true, 'message' => 'Registered successfully']);
    } else {
        return json_encode(['success' => false, 'message' => 'Failed to register']);
    }
}

// تسجيل خروج
function logout() {
    // حذف الجلسة
    session_unset();
    session_destroy();
    return json_encode(['success' => true, 'message' => 'Logged out successfully']);
}

// دوال API
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        echo login($_POST['username'], $_POST['password']);
    } elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        echo register($_POST['username'], $_POST['password'], $_POST['email']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'logout') {
        echo logout();
    }
}
?>