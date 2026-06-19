<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// جلب جميع الأدوات
function getDesignTools() {
    $query = "SELECT * FROM design_tool";
    $result = $conn->query($query);
    $designTools = array();
    while ($row = $result->fetch_assoc()) {
        $designTools[] = $row;
    }
    return json_encode($designTools);
}

// إضافة أداة جديدة
function addDesignTool($name, $description) {
    $query = "INSERT INTO design_tool (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $name, $description);
    $stmt->execute();
    return json_encode(['success' => true, 'message' => 'Design tool added successfully']);
}

// تحديث أداة
function updateDesignTool($id, $name, $description) {
    $query = "UPDATE design_tool SET name = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $name, $description, $id);
    $stmt->execute();
    return json_encode(['success' => true, 'message' => 'Design tool updated successfully']);
}

// حذف أداة
function deleteDesignTool($id) {
    $query = "DELETE FROM design_tool WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return json_encode(['success' => true, 'message' => 'Design tool deleted successfully']);
}

// دوال API
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo getDesignTools();
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        echo addDesignTool($_POST['name'], $_POST['description']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    if (isset($_PUT['action']) && $_PUT['action'] == 'update') {
        parse_str(file_get_contents('php://input'), $_PUT);
        echo updateDesignTool($_PUT['id'], $_PUT['name'], $_PUT['description']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    if (isset($_DELETE['action']) && $_DELETE['action'] == 'delete') {
        parse_str(file_get_contents('php://input'), $_DELETE);
        echo deleteDesignTool($_DELETE['id']);
    }
}
?>