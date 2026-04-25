<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

require_login();

$pageTitle = "My Saved Plans";
$user_id = $_SESSION['user_id'];

// Fetch user's itineraries
$query = "SELECT i.*, COUNT(ii.id) as item_count 
          FROM itineraries i 
          LEFT JOIN itinerary_items ii ON i.id = ii.itinerary_id 
          WHERE i.user_id = ? 
          GROUP BY i.id 
          ORDER BY i.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$plans = [];
while($row = $result->fetch_assoc()) {
    $plans[] = $row;
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold mb-0">My Saved Plans</h1>
            <p class="text-muted lead">View and manage your organized itineraries.</p>
        </div>
        <a href="planner.php" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
            <i class="fa-solid fa-plus me-2"></i> Create New Plan
        </a>
    </div>

    <?php if (empty($plans)): ?>
        <div class="text-center py-5 bg-light rounded-4 border-2 border-dashed">
            <div class="mb-4">
                <i class="fa-solid fa-map-location-dot text-muted fa-5x opacity-25"></i>
            </div>
            <h3 class="fw-bold text-dark mb-3">No plans saved yet</h3>
            <p class="text-muted mb-4">Start exploring Batticaloa and create your first trip itinerary today.</p>
            <a href="planner.php" class="btn btn-primary px-5 py-3 rounded-pill fw-extrabold shadow">
                Start Planning Now
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach($plans as $plan): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden plan-card hover-lift">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill small fw-bold">
                                    <i class="fa-solid fa-list-check me-1"></i> <?php echo $plan['item_count']; ?> Stops
                                </span>
                                <small class="text-muted"><?php echo date('M d, Y', strtotime($plan['created_at'])); ?></small>
                            </div>
                            <h4 class="card-title fw-bold text-dark mb-3"><?php echo htmlspecialchars($plan['title']); ?></h4>
                            <p class="text-muted small mb-4">A custom itinerary created for a day-visit to Batticaloa's best spots.</p>
                            
                            <div class="d-grid">
                                <a href="view-plan.php?id=<?php echo $plan['id']; ?>" class="btn btn-outline-primary rounded-pill fw-bold">
                                    View Details <i class="fa-solid fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .hover-lift { transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out; }
    .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 1rem 3rem rgba(0,0,0,0.1) !important; }
</style>

<?php include 'includes/footer.php'; ?>
