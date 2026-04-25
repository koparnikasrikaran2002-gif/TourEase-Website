<?php
require_once 'includes/db.php';

$pageTitle = "Explore Places";

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Fetch categories
$cat_query = "SELECT * FROM categories ORDER BY name ASC";
$cat_result = $conn->query($cat_query);
$categories = [];
while($cat = $cat_result->fetch_assoc()) {
    $categories[] = $cat;
}

// Fetch places
$query = "SELECT p.*, c.name as category_name 
          FROM places p 
          LEFT JOIN categories c ON p.category_id = c.id";

if ($category_id > 0) {
    $query .= " WHERE p.category_id = $category_id";
}
$query .= " ORDER BY p.name ASC";

$result = $conn->query($query);
$places = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $places[] = $row;
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold"><i class="fa-solid fa-map-location text-primary"></i> Explore Batticaloa</h2>
            <p class="text-muted">Discover the best places within a 25km radius.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <form action="places.php" method="GET" class="d-flex justify-content-md-end">
                <select name="category" class="form-select w-auto me-2" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="btn btn-primary">Filter</button></noscript>
            </form>
        </div>
    </div>

    <div class="row">
        <?php if (!empty($places)): ?>
            <?php foreach($places as $place): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?php echo $place['image'] ?: 'https://via.placeholder.com/600x400'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($place['name']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <?php 
                                    $catName = strtolower($place['category_name'] ?? '');
                                    $badgeClass = 'bg-dark'; // Default
                                    $customStyle = '';
                                    
                                    if (stripos($catName, 'nature') !== false) {
                                        $badgeClass = 'bg-success';
                                    } elseif (stripos($catName, 'histor') !== false || stripos($catName, 'herit') !== false) {
                                        $badgeClass = ''; 
                                        $customStyle = 'style="background-color: #e67e22; color: white;"';
                                    } elseif (stripos($catName, 'cultur') !== false) {
                                        $badgeClass = 'bg-info text-dark';
                                    } elseif (stripos($catName, 'relig') !== false) {
                                        $badgeClass = 'bg-primary';
                                    } elseif (stripos($catName, 'recreat') !== false) {
                                        $badgeClass = 'bg-secondary';
                                    }
                                    
                                    $displayCategory = !empty($place['category_name']) ? htmlspecialchars($place['category_name']) : 'Explore';
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>" <?php echo $customStyle; ?>><?php echo $displayCategory; ?></span>
                                <small class="text-primary fw-bold"><i class="fa-solid fa-location-arrow"></i> <?php echo $place['approximate_distance']; ?> km</small>
                            </div>
                            <h5 class="card-title fw-bold"><?php echo htmlspecialchars($place['name']); ?></h5>
                            <p class="card-text text-muted small mb-2"><i class="fa-solid fa-location-dot"></i> <?php echo htmlspecialchars($place['location']); ?></p>
                            <p class="card-text text-muted mb-2"><?php echo htmlspecialchars(substr($place['short_description'] ?: $place['description'], 0, 80)) . '...'; ?></p>
                            <p class="card-text mb-0"><small class="text-muted"><i class="fa-regular fa-clock"></i> Est. Visit: <?php echo $place['estimated_visit_time']; ?> mins</small></p>
                        </div>
                        <div class="card-footer bg-white border-top-0 pb-3">
                            <a href="place-details.php?id=<?php echo $place['id']; ?>" class="btn btn-outline-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">No places found in this category.</h4>
                <a href="places.php" class="btn btn-primary mt-3">Reset Filter</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
