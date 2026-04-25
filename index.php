<?php
require_once 'includes/db.php';

$pageTitle = "Explore Batticaloa";

// Fetch featured places (latest 3 for example)
$query = "SELECT p.*, c.name as category_name 
          FROM places p 
          LEFT JOIN categories c ON p.category_id = c.id 
          LIMIT 3";
$result = $conn->query($query);
$featuredPlaces = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $featuredPlaces[] = $row;
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Carousel -->
<div id="heroCarousel" class="carousel slide mb-5 shadow-sm" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active" style="height: 600px; position: relative;">
            <img src="https://upload.wikimedia.org/wikipedia/commons/b/bc/Puliyanthivu_clock_tower.jpg" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.7);" alt="Batticaloa Beach">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100" style="bottom: 0; z-index: 5;">
                <div class="hero-caption-glass text-center animate__animated animate__fadeInUp">
                    <h1 class="display-2 fw-extrabold mb-3 text-white">Explore <span class="text-info">Batticaloa</span></h1>
                    <p class="lead mb-4 fs-4 text-light opacity-90">Experience the serene beauty of shallow reefs and golden sands.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="places.php" class="btn btn-primary btn-lg px-5 py-3 shadow-lg fw-bold"><i class="fa-solid fa-compass me-2"></i> Start Exploring</a>
                        <a href="planner.php" class="btn btn-outline-light btn-lg px-5 py-3 shadow-lg fw-bold border-2">Plan ITinerary</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item" style="height: 600px; position: relative;">
            <img src="https://propertyguide-store.s3.ap-southeast-1.amazonaws.com/ikman/Batticaloa_Lagoon_dbd0972d18.jpg" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.65);" alt="Historical Sites">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100" style="bottom: 0; z-index: 5;">
                <div class="hero-caption-glass text-center">
                    <h2 class="display-3 fw-extrabold mb-3 text-white">Timeless History</h2>
                    <p class="lead mb-4 fs-4 text-light opacity-90">Walk through Portuguese and Dutch history at the Batticaloa Fort.</p>
                    <div>
                        <a href="places.php" class="btn btn-primary btn-lg px-5 py-3 shadow-lg fw-bold">Journey Back in Time</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="carousel-item" style="height: 600px; position: relative;">
            <img src="https://dynamic-media-cdn.tripadvisor.com/media/photo-o/14/f5/28/0e/photo2jpg.jpg?w=1200&h=-1&s=1" class="d-block w-100 h-100" style="object-fit: cover; filter: brightness(0.65);" alt="Nature and Lagoons">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100" style="bottom: 0; z-index: 5;">
                <div class="hero-caption-glass text-center">
                    <h2 class="display-3 fw-extrabold mb-3 text-white">Pristine Nature</h2>
                    <p class="lead mb-4 fs-4 text-light opacity-90">Discover the singing fish and tranquil lagoons of the East Coast.</p>
                    <div>
                        <a href="places.php" class="btn btn-primary btn-lg px-5 py-3 shadow-lg fw-bold">Contact with Nature</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="z-index: 10;">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="z-index: 10;">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<div class="container mb-5">
    <div class="row text-center mb-5 mt-5">
        <div class="col-md-4">
            <i class="fa-solid fa-map text-primary fa-3x mb-3"></i>
            <h4>Discover Locations</h4>
            <p class="text-muted">Browse through historical, nature, and cultural sites within a 25km radius of Batticaloa town.</p>
        </div>
        <div class="col-md-4">
            <i class="fa-solid fa-route text-primary fa-3x mb-3"></i>
            <h4>Plan Your Day</h4>
            <p class="text-muted">Select multiple places and generate a realistic, sorted one-day itinerary suitable for your trip.</p>
        </div>
        <div class="col-md-4">
            <i class="fa-solid fa-clock text-primary fa-3x mb-3"></i>
            <h4>Save Time</h4>
            <p class="text-muted">Get estimated travel distance and visit durations for better and efficient time management.</p>
        </div>
    </div>

    <hr class="mb-5">

    <h3 class="text-center mb-4 fw-bold">Featured Places in Batticaloa</h3>
    <div class="row">
        <?php if (!empty($featuredPlaces)): ?>
            <?php foreach($featuredPlaces as $place): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?php echo $place['image'] ?: 'https://via.placeholder.com/600x400'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($place['name']); ?>" style="height: 250px; object-fit: cover;">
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
                            <p class="card-text text-muted mb-2"><?php echo htmlspecialchars(substr($place['short_description'] ?: $place['description'], 0, 90)) . '...'; ?></p>
                            <p class="card-text mb-0"><small class="text-muted"><i class="fa-regular fa-clock"></i> Est. Visit: <?php echo $place['estimated_visit_time']; ?> mins</small></p>
                        </div>
                        <div class="card-footer bg-white border-top-0 pb-3 pt-0">
                            <a href="place-details.php?id=<?php echo $place['id']; ?>" class="btn btn-outline-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted">
                <p>No featured places available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="text-center mt-3">
        <a href="places.php" class="btn btn-primary px-4 py-2">View All Tourist Places</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
