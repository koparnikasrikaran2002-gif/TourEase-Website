<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
check_admin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: places.php");
    exit();
}

$id = (int)$_GET['id'];
$pageTitle = "Edit Place";
$errors = [];

// Fetch place details
$stmt = $conn->prepare("SELECT * FROM places WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$place = $result->fetch_assoc();

if (!$place) {
    header("Location: places.php");
    exit();
}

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

    $update_stmt = $conn->prepare("UPDATE places SET category_id = ?, name = ?, short_description = ?, description = ?, location = ?, google_maps_link = ?, image = ?, approximate_distance = ?, estimated_visit_time = ?, price = ?, opening_hours = ?, travel_tips = ?, latitude = ?, longitude = ?, updated_at = NOW() WHERE id = ?");
    $update_stmt->bind_param("issssssdiissddi", $category_id, $name, $short_description, $description, $location, $google_maps_link, $image, $approximate_distance, $estimated_visit_time, $price, $opening_hours, $travel_tips, $latitude, $longitude, $id);

    if ($update_stmt->execute()) {
        $_SESSION['success'] = "Place updated successfully!";
        header("Location: places.php");
        exit();
    } else {
        $errors[] = "Error updating place: " . $conn->error;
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
                <h2 class="fw-bold"><i class="fa-solid fa-pen-to-square text-primary"></i> Edit Place</h2>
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
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($place['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Category *</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category...</option>
                                    <?php foreach($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>" <?php echo $place['category_id'] == $cat['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Short Description *</label>
                                <textarea name="short_description" class="form-control" rows="2" required><?php echo htmlspecialchars($place['short_description']); ?></textarea>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Full Description *</label>
                                <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($place['description']); ?></textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Location Text *</label>
                                <input type="text" name="location" class="form-control" placeholder="e.g. Kallady, Batticaloa" value="<?php echo htmlspecialchars($place['location']); ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Image URL</label>
                                <input type="url" name="image" class="form-control" placeholder="https://..." value="<?php echo htmlspecialchars($place['image']); ?>">
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Google Maps Link (URL)</label>
                                <input type="url" name="google_maps_link" class="form-control" placeholder="https://www.google.com/maps/..." value="<?php echo htmlspecialchars($place['google_maps_link'] ?? ''); ?>">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Approx. Distance (km) *</label>
                                <input type="number" step="0.1" name="approximate_distance" class="form-control" value="<?php echo $place['approximate_distance']; ?>" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Est. Visit Time (mins) *</label>
                                <input type="number" name="estimated_visit_time" class="form-control" value="<?php echo $place['estimated_visit_time']; ?>" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">Price / Entry Fee (Rs.)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $place['price']; ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Opening Hours</label>
                                <input type="text" name="opening_hours" class="form-control" placeholder="e.g. 8:00 AM - 6:00 PM" value="<?php echo htmlspecialchars($place['opening_hours']); ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Travel Tips</label>
                                <input type="text" name="travel_tips" class="form-control" value="<?php echo htmlspecialchars($place['travel_tips']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Latitude (Optional)</label>
                                <input type="number" step="0.00000001" name="latitude" class="form-control" value="<?php echo $place['latitude']; ?>">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Longitude (Optional)</label>
                                <input type="number" step="0.00000001" name="longitude" class="form-control" value="<?php echo $place['longitude']; ?>">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold py-2 px-4 shadow-sm"><i class="fa-solid fa-save"></i> Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
