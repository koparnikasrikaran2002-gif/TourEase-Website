<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
check_admin();

$pageTitle = "Admin Dashboard";

// Fetch Stats
$stats = [
    'places' => $conn->query("SELECT COUNT(*) FROM places")->fetch_row()[0],
    'categories' => $conn->query("SELECT COUNT(*) FROM categories")->fetch_row()[0],
    'users' => $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0],
    'saved_plans' => $conn->query("SELECT COUNT(*) FROM itineraries")->fetch_row()[0]
];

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
                    <a class="nav-link active" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="places.php">Places</a>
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-gauge text-success"></i> Admin Dashboard</h2>
    </div>

    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Places</h5>
                    <h2 class="mb-0 fw-bold"><?php echo $stats['places']; ?></h2>
                </div>
                <div class="card-footer bg-transparent border-top-0 pt-0">
                    <a href="places.php" class="text-white fw-bold text-decoration-none small">Manage Places <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Categories</h5>
                    <h2 class="mb-0 fw-bold"><?php echo $stats['categories']; ?></h2>
                </div>
                <div class="card-footer bg-transparent border-top-0 pt-0">
                    <a href="categories.php" class="text-white fw-bold text-decoration-none small">Manage Categories <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Users</h5>
                    <h2 class="mb-0 fw-bold"><?php echo $stats['users']; ?></h2>
                </div>
                <div class="card-footer bg-transparent border-top-0 pt-0">
                    <a href="users.php" class="text-white fw-bold text-decoration-none small">Manage Users <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Saved Plans</h5>
                    <h2 class="mb-0 fw-bold"><?php echo $stats['saved_plans']; ?></h2>
                </div>
                <div class="card-footer bg-transparent border-top-0 pt-0">
                    <a href="saved-plans.php" class="text-white fw-bold text-decoration-none small">Manage Plans <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
