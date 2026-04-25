<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

require_login();

if (!isset($_GET['id'])) {
    header("Location: my-plans.php");
    exit();
}

$plan_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch plan details and verify ownership
$query = "SELECT * FROM itineraries WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $plan_id, $user_id);
$stmt->execute();
$plan = $stmt->get_result()->fetch_assoc();

if (!$plan) {
    $_SESSION['error'] = "Plan not found or access denied.";
    header("Location: my-plans.php");
    exit();
}

// Fetch items for this plan
$query_items = "SELECT p.*, ii.day_number 
               FROM itinerary_items ii 
               JOIN places p ON ii.place_id = p.id 
               WHERE ii.itinerary_id = ? 
               ORDER BY ii.day_number ASC";
$stmt_items = $conn->prepare($query_items);
$stmt_items->bind_param("i", $plan_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();
$selectedPlaces = [];
$totalDistance = 0;
$visitTime = 0;

while($row = $items_result->fetch_assoc()) {
    $selectedPlaces[] = $row;
    $totalDistance += $row['approximate_distance'];
    $visitTime += $row['estimated_visit_time'];
}

$stopCount = count($selectedPlaces);
$bufferTime = ($stopCount > 1) ? ($stopCount - 1) * 15 : 0;
$totalDuration = $visitTime + $bufferTime;

$pageTitle = $plan['title'];
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <a href="my-plans.php" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fa-solid fa-arrow-left me-2"></i> Back to Plans
        </a>
        <h1 class="fw-bold mb-0 text-center flex-grow-1"><?php echo htmlspecialchars($plan['title']); ?></h1>
        <button class="btn btn-primary rounded-pill px-4" onclick="window.print()">
            <i class="fa-solid fa-print me-2"></i> Print
        </button>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <h4 class="mb-4 fw-bold">Order of Visit</h4>
            
            <div class="timeline ps-4 border-start border-3 border-primary position-relative">
                <?php foreach($selectedPlaces as $index => $place): ?>
                    <div class="mb-5 position-relative">
                        <span class="position-absolute translate-middle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 35px; height: 35px; left: -25px; top: 20px;">
                            <?php echo $index + 1; ?>
                        </span>
                        <div class="card shadow-sm border-0 ms-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="<?php echo $place['image'] ?: 'https://via.placeholder.com/300'; ?>" class="img-fluid rounded-start h-100" style="object-fit: cover; min-height: 180px;" alt="...">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold"><?php echo htmlspecialchars($place['name']); ?></h5>
                                        <p class="card-text text-muted mb-2"><?php echo htmlspecialchars($place['short_description'] ?: substr($place['description'], 0, 70)); ?></p>
                                        
                                        <div class="d-flex flex-wrap gap-2 mt-3">
                                            <span class="badge bg-light text-dark border"><i class="fa-regular fa-clock text-primary"></i> <?php echo $place['estimated_visit_time']; ?> mins</span>
                                            <span class="badge bg-light text-dark border"><i class="fa-solid fa-location-arrow text-primary"></i> <?php echo $place['approximate_distance']; ?> km</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow border-0 position-sticky" style="top: 100px;">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Plan Summary</h4>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Stop Count:</span>
                        <span class="fw-bold"><?php echo count($selectedPlaces); ?></span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Visit Time:</span>
                        <span class="fw-bold"><?php echo floor($visitTime/60); ?>h <?php echo $visitTime%60; ?>m</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-2 border-primary-subtle border-opacity-25">
                        <span class="text-muted">Travel Buffer:</span>
                        <span class="fw-bold">+ <?php echo floor($bufferTime/60); ?>h <?php echo $bufferTime%60; ?>m</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-3 mt-3 pt-2">
                        <span class="text-dark fw-bold">Total Duration:</span>
                        <span class="fw-bold fs-4 text-primary"><?php echo floor($totalDuration/60); ?>h <?php echo $totalDuration%60; ?>m</span>
                    </div>

                    <div class="d-flex justify-content-between mb-4 border-top pt-3">
                        <span class="text-muted">Est. Distance:</span>
                        <span class="fw-bold text-end">~<?php echo number_format($totalDistance, 2); ?> km</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
