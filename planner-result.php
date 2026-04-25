<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['places']) || !is_array($_POST['places'])) {
    header("Location: planner.php");
    exit();
}

$pageTitle = "Your Itinerary";

$selectedIds = array_map('intval', $_POST['places']);
$idsString = implode(',', $selectedIds);

// Fetch selected places, sorted by distance
$query = "SELECT * FROM places WHERE id IN ($idsString) ORDER BY approximate_distance ASC";
$result = $conn->query($query);

$selectedPlaces = [];
$totalDistance = 0;
$visitTime = 0;

while($row = $result->fetch_assoc()) {
    $selectedPlaces[] = $row;
    $totalDistance += $row['approximate_distance'];
    $visitTime += $row['estimated_visit_time'];
}

$stopCount = count($selectedPlaces);
$bufferTime = ($stopCount > 1) ? ($stopCount - 1) * 15 : 0;
$totalDuration = $visitTime + $bufferTime;
$isExceeding = $totalDuration > 480; // 8 hours

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold"><i class="fa-solid fa-route text-success"></i> Your One-Day Itinerary</h1>
        <p class="lead text-muted">Here is your organized and realistic travel plan for the day.</p>
    </div>

    <?php if($isExceeding): ?>
        <div class="alert alert-warning shadow-sm border-start border-4 border-warning">
            <h5 class="alert-heading fw-bold"><i class="fa-solid fa-triangle-exclamation"></i> Time Warning</h5>
            You have selected places that take approximately <strong><?php echo floor($totalDuration/60); ?> hours and <?php echo $totalDuration%60; ?> minutes</strong> in total visit time. This exceeds a highly comfortable one-day trip (8 hours). Consider removing some locations to avoid rushing.
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <h4 class="mb-4 fw-bold">Suggested Order of Visit based on Distance</h4>
            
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
                                        <h5 class="card-title fw-bold"><a href="place-details.php?id=<?php echo $place['id']; ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($place['name']); ?></a></h5>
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
                    <h4 class="fw-bold mb-4">Trip Summary</h4>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Avg. Stop Count:</span>
                        <span class="fw-bold"><?php echo count($selectedPlaces); ?></span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Visit Time:</span>
                        <span class="fw-bold"><?php echo floor($visitTime/60); ?>h <?php echo $visitTime%60; ?>m</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-2 border-primary-subtle border-opacity-25">
                        <span class="text-muted">Travel Buffer: <i class="fa-solid fa-circle-question small" title="15 mins per stop transition"></i></span>
                        <span class="fw-bold">+ <?php echo floor($bufferTime/60); ?>h <?php echo $bufferTime%60; ?>m</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-3 mt-3 pt-2">
                        <span class="text-dark fw-bold">Total Duration:</span>
                        <span class="fw-bold fs-4 text-primary"><?php echo floor($totalDuration/60); ?>h <?php echo $totalDuration%60; ?>m</span>
                    </div>

                    <div class="d-flex justify-content-between mb-4 border-top pt-3">
                        <span class="text-muted">Est. Distance:</span>
                        <span class="fw-bold text-end">~<?php echo number_format($totalDistance, 2); ?> km <br><small class="text-muted fs-6">one-way from center</small></span>
                    </div>

                    <div class="d-grid gap-2">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form action="save-itinerary.php" method="POST" class="d-grid gap-2">
                                <input type="hidden" name="places" value='<?php echo json_encode($selectedIds); ?>'>
                                <div class="mb-2">
                                    <input type="text" name="title" class="form-control form-control-sm" placeholder="Name your plan (optional)">
                                </div>
                                <button type="submit" class="btn btn-success mb-2 shadow-sm fw-bold"><i class="fa-solid fa-bookmark me-2"></i> Save to My Plans</button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-info py-2 small mb-2 border-0">
                                <a href="auth/login.php" class="fw-bold">Log in</a> to save this plan.
                            </div>
                        <?php endif; ?>
                        
                        <button class="btn btn-outline-primary mb-2" onclick="window.print()"><i class="fa-solid fa-print"></i> Print Itinerary</button>
                        <a href="planner.php" class="btn btn-secondary"><i class="fa-solid fa-rotate-left"></i> Modify Selection</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
