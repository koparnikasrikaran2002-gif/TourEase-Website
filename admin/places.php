<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
check_admin();

$pageTitle = "Manage Places";

// Fetch places
$query = "SELECT p.*, c.name as category_name 
          FROM places p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.id DESC";
$result = $conn->query($query);
$places = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        $places[] = $row;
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
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="places.php">Places</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="categories.php">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="users.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="saved-plans.php">Saved Plans</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fa-solid fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-map-location-dot text-primary"></i> Manage Places</h2>
        <a href="add-place.php" class="btn btn-primary fw-bold shadow-sm"><i class="fa-solid fa-plus"></i> Add New Place</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Distance</th>
                            <th>Time</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($places)): ?>
                            <?php foreach($places as $place): ?>
                            <tr>
                                <td class="ps-4"><?php echo $place['id']; ?></td>
                                <td>
                                    <img src="<?php echo $place['image'] ?: 'https://via.placeholder.com/50'; ?>" alt="..." style="width: 50px; height: 50px; object-fit: cover;" class="rounded border">
                                </td>
                                <td class="fw-bold"><?php echo htmlspecialchars($place['name']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($place['category_name'] ?: 'Uncategorized'); ?></span></td>
                                <td><?php echo $place['approximate_distance']; ?> km</td>
                                <td><?php echo $place['estimated_visit_time']; ?> min</td>
                                <td class="text-end pe-4">
                                    <a href="edit-place.php?id=<?php echo $place['id']; ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                    <a href="delete-place.php?id=<?php echo $place['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to permanently delete this place?');"><i class="fa-solid fa-trash-can"></i> Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">No places found in the database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
