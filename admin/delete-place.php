<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
check_admin();

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM places WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Place deleted successfully!";
    } else {
        $_SESSION['error'] = "Error deleting place: " . $conn->error;
    }
}

header("Location: places.php");
exit();
?>
