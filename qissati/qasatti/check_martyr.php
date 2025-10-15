<?php
include 'db.php'; // الاتصال بقاعدة البيانات

if (isset($_POST['name'])) {
    $name = trim($_POST['name']);
    
    $stmt = $conn->prepare("SELECT martyr_id FROM martyrs WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["exists" => true]);
    } else {
        echo json_encode(["exists" => false]);
    }
}
?>
