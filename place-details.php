<?php
require_once 'includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: places.php");
    exit();
}

$id = (int)$_GET['id'];

// Fetch place details
$query = "SELECT p.*, c.name as category_name 
          FROM places p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$place = $result->fetch_assoc();

if (!$place) {
    header("Location: places.php");
    exit();
}

$pageTitle = $place['name'];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="places.php">Places</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($place['name']); ?></li>
        </ol>
    </nav>

    <div class="row mt-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <img src="<?php echo $place['image'] ?: 'https://via.placeholder.com/800x400'; ?>" class="img-fluid rounded shadow-sm mb-4 w-100" alt="<?php echo htmlspecialchars($place['name']); ?>" style="max-height: 400px; object-fit: cover;">
            
            <h1 class="fw-bold"><?php echo htmlspecialchars($place['name']); ?></h1>
            <div class="mb-3">
                <span class="badge bg-primary fs-6 me-2"><?php echo htmlspecialchars($place['category_name'] ?: 'Uncategorized'); ?></span>
                <span class="text-muted"><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($place['location']); ?></span>
            </div>
            
            <h4 class="mt-4 fw-bold">About the Place</h4>
            <p class="lead text-muted" style="white-space: pre-line;"><?php echo htmlspecialchars($place['description']); ?></p>
            
            <?php if($place['travel_tips']): ?>
            <div class="alert alert-info mt-4">
                <h5 class="alert-heading fw-bold"><i class="fa-solid fa-lightbulb"></i> Travel Tips</h5>
                <hr>
                <p class="mb-0"><?php echo htmlspecialchars($place['travel_tips']); ?></p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white fw-bold fs-5 border-bottom px-4 py-3">
                    Information
                </div>
                <div class="card-body px-4">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3">
                            <i class="fa-solid fa-clock text-primary me-2"></i> 
                            <strong>Opening Hours:</strong><br>
                            <span class="ms-4 text-muted"><?php echo htmlspecialchars($place['opening_hours'] ?: 'Varies'); ?></span>
                        </li>
                        <li class="mb-3">
                            <i class="fa-solid fa-hourglass-half text-primary me-2"></i> 
                            <strong>Est. Visit Time:</strong><br>
                            <span class="ms-4 text-muted"><?php echo $place['estimated_visit_time']; ?> minutes</span>
                        </li>
                        <li class="mb-3">
                            <i class="fa-solid fa-location-arrow text-primary me-2"></i> 
                            <strong>Distance from center:</strong><br>
                            <span class="ms-4 text-muted"><?php echo $place['approximate_distance']; ?> km</span>
                        </li>
                        <?php if($place['price']): ?>
                        <li>
                            <i class="fa-solid fa-ticket text-primary me-2"></i> 
                            <strong>Entry Fee:</strong><br>
                            <span class="ms-4 text-muted">Rs. <?php echo number_format($place['price'], 2); ?></span>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Map Placeholder -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold border-bottom px-4 py-3">
                    Location Map
                </div>
                <div class="card-body p-0">
                    <?php if($place['latitude'] && $place['longitude']): ?>
                        <iframe width="100%" height="250" frameborder="0" style="border:0" 
                        src="https://maps.google.com/maps?q=<?php echo $place['latitude']; ?>,<?php echo $place['longitude']; ?>&z=15&output=embed" allowfullscreen>
                        </iframe>
                    <?php endif; ?>

                    <?php if(isset($place['google_maps_link']) && $place['google_maps_link']): ?>
                        <div class="p-4 text-center <?php echo ($place['latitude'] && $place['longitude']) ? 'border-top' : ''; ?>">
                            <p class="text-muted small mb-3">Access the official location on Google Maps for real-time navigation and reviews.</p>
                            <a href="<?php echo $place['google_maps_link']; ?>" target="_blank" class="btn btn-primary w-100 fw-bold shadow-sm">
                                <i class="fa-solid fa-location-arrow me-2"></i> View on Google Maps
                            </a>
                        </div>
                    <?php elseif($place['latitude'] && $place['longitude']): ?>
                        <div class="p-3 border-top text-center">
                            <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $place['latitude']; ?>,<?php echo $place['longitude']; ?>" target="_blank" class="text-decoration-none fw-bold small text-primary">
                                <i class="fa-solid fa-diamond-turn-right me-1"></i> Get Directions
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(!$place['latitude'] && !$place['longitude'] && !$place['google_maps_link']): ?>
                        <div class="bg-light text-center p-5 text-muted" style="height: 250px; display:flex; align-items:center; justify-content:center;">
                            Map details coming soon
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <a href="planner.php" class="btn btn-success w-100 mt-4 py-2 fw-bold shadow">Add to Trip Planner <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
