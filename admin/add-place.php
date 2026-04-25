<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
check_admin();

$pageTitle = "Add New Place";
$errors = [];

// Fetch categories for selection
$cat_query = "SELECT * FROM categories ORDER BY name ASC";
$cat_result = $conn->query($cat_query);
$categories = [];
while($cat = $cat_result->fetch_assoc()) {
    $categories[] = $cat;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $short_description = $_POST['short_description'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $image = $_POST['image'];
    $google_maps_link = $_POST['google_maps_link'];
    $approximate_distance = $_POST['approximate_distance'];
    $estimated_visit_time = $_POST['estimated_visit_time'];
    $price = $_POST['price'] ?: NULL;
    $opening_hours = $_POST['opening_hours'];
    $travel_tips = $_POST['travel_tips'];
    $latitude = $_POST['latitude'] ?: NULL;
    $longitude = $_POST['longitude'] ?: NULL;

    $stmt = $conn->prepare("INSERT INTO places (category_id, name, short_description, description, location, google_maps_link, image, approximate_distance, estimated_visit_time, price, opening_hours, travel_tips, latitude, longitude, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("issssssdiissdd", $category_id, $name, $short_description, $description, $location, $google_maps_link, $image, $approximate_distance, $estimated_visit_time, $price, $opening_hours, $travel_tips, $latitude, $longitude);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Place added successfully!";
        header("Location: places.php");
        exit();
    } else {
        $errors[] = "Error adding place: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - TourEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">
            <i class="fa-solid fa-compass me-1 text-primary"></i> TourEase <small class="text-muted ms-2">Admin</small>
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="places.php">Places</a></li>
                <li class="nav-item ms-lg-3"><a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold"><i class="fa-solid fa-plus-circle text-primary"></i> Add New Place</h2>
                <a href="places.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <?php if(!empty($errors)): ?>
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                <?php foreach($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Place Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Category *</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category...</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Short Description *</label>
                                <textarea name="short_description" class="form-control" rows="2" required></textarea>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Full Description *</label>
                                <textarea name="description" class="form-control" rows="5" required></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Location Text *</label>
                                <input type="text" name="location" class="form-control" placeholder="e.g. Kallady, Batticaloa" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Image URL</label>
                                <input type="url" name="image" class="form-control" placeholder="https://...">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Google Maps Link (URL)</label>
                                <input type="url" name="google_maps_link" class="form-control" placeholder="https://www.google.com/maps/...">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Approx. Distance (km) *</label>
                                <input type="number" step="0.1" name="approximate_distance" class="form-control" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Est. Visit Time (mins) *</label>
                                <input type="number" name="estimated_visit_time" class="form-control" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Price / Entry Fee (Rs.)</label>
                                <input type="number" step="0.01" name="price" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Opening Hours</label>
                                <input type="text" name="opening_hours" class="form-control" placeholder="e.g. 8:00 AM - 6:00 PM">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Travel Tips</label>
                                <input type="text" name="travel_tips" class="form-control">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Latitude (Optional)</label>
                                <input type="number" step="0.00000001" name="latitude" class="form-control">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Longitude (Optional)</label>
                                <input type="number" step="0.00000001" name="longitude" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold py-2 px-4 shadow-sm"><i class="fa-solid fa-save"></i> Save Place</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
