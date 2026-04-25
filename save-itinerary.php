<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/auth.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['places'])) {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'] ?: "My Trip Plan (" . date('Y-m-d') . ")";
    $places = json_decode($_POST['places'], true);

    if (!empty($places)) {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare("INSERT INTO itineraries (user_id, title, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
            $stmt->bind_param("is", $user_id, $title);
            $stmt->execute();
            $itinerary_id = $conn->insert_id;

            $stmt_item = $conn->prepare("INSERT INTO itinerary_items (itinerary_id, place_id, day_number) VALUES (?, ?, ?)");
            foreach ($places as $index => $place_id) {
                $day_number = $index + 1;
                $stmt_item->bind_param("iii", $itinerary_id, $place_id, $day_number);
                $stmt_item->execute();
            }

            $conn->commit();
            $_SESSION['success'] = "Itinerary saved successfully!";
            header("Location: my-plans.php");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $_SESSION['error'] = "Failed to save itinerary: " . $e->getMessage();
            header("Location: planner.php");
            exit();
        }
    }
}

header("Location: planner.php");
exit();
?>
