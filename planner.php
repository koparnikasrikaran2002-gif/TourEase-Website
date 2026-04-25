<?php
require_once 'includes/db.php';

$pageTitle = "Trip Planner";

// Fetch all places for selection
$query = "SELECT * FROM places ORDER BY name ASC";
$result = $conn->query($query);
$places = [];
while($row = $result->fetch_assoc()) {
    $places[] = $row;
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold"><i class="fa-solid fa-calendar-check text-primary"></i> One-Day Trip Planner</h1>
        <p class="lead text-muted">Select the places you wish to visit and we will generate a practical itinerary for you.</p>
    </div>

    <form action="planner-result.php" method="POST">
        <div class="row mb-5">
            <?php foreach($places as $place): ?>
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card h-100 border shadow-sm" style="cursor: pointer;" onclick="document.getElementById('place_<?php echo $place['id']; ?>').click();">
                        <div class="row g-0 h-100 align-items-center">
                            <div class="col-auto px-3">
                                <input class="form-check-input fs-4" type="checkbox" name="places[]" value="<?php echo $place['id']; ?>" id="place_<?php echo $place['id']; ?>" onclick="event.stopPropagation();">
                            </div>
                            <div class="col-3">
                                <img src="<?php echo $place['image'] ?: 'https://via.placeholder.com/150'; ?>" class="img-fluid rounded" alt="..." style="height: 70px; width:100%; object-fit:cover;">
                            </div>
                            <div class="col px-2">
                                <div class="card-body p-2">
                                    <h6 class="card-title fw-bold mb-1"><?php echo htmlspecialchars($place['name']); ?></h6>
                                    <small class="text-muted d-block"><i class="fa-regular fa-clock"></i> <?php echo $place['estimated_visit_time']; ?> min | <i class="fa-solid fa-location-arrow"></i> <?php echo $place['approximate_distance']; ?> km</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Sticky Footer Bar for Submission -->
        <div class="fixed-bottom bg-white border-top py-3 shadow-lg" style="z-index: 1030;">
            <div class="container d-flex justify-content-between align-items-center">
                <span class="text-muted d-none d-md-block">Select multiple places to plan a single day</span>
                <button type="submit" class="btn btn-primary btn-lg shadow fw-bold ms-auto">Generate Itinerary <i class="fa-solid fa-wand-magic-sparkles"></i></button>
            </div>
        </div>
    </form>
</div>
<!-- Cushion for sticky footer -->
<div style="height: 80px;"></div>

<?php include 'includes/footer.php'; ?>
