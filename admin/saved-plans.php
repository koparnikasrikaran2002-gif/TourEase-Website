<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
check_admin();

$pageTitle = "Manage Saved Plans";

// Fetch itineraries with user names
$query = "SELECT i.*, u.name as user_name, u.email as user_email, COUNT(ii.id) as item_count 
          FROM itineraries i 
          LEFT JOIN users u ON i.user_id = u.id 
          LEFT JOIN itinerary_items ii ON i.id = ii.itinerary_id 
          GROUP BY i.id 
          ORDER BY i.created_at DESC";
$result = $conn->query($query);
$plans = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        $plans[] = $row;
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
                    <a class="nav-link" href="places.php">Places</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="saved-plans.php">Saved Plans</a>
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
        <h2 class="fw-bold"><i class="fa-solid fa-map text-warning"></i> Manage Saved Plans</h2>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Plan Title</th>
                            <th>User</th>
                            <th>Stops</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($plans)): ?>
                            <?php foreach($plans as $plan): ?>
                            <tr>
                                <td class="ps-4"><?php echo $plan['id']; ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($plan['title']); ?></td>
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($plan['user_name'] ?: 'Guest'); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($plan['user_email'] ?: ''); ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?php echo $plan['item_count']; ?> Stops</span></td>
                                <td><?php echo date('M d, Y', strtotime($plan['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">No saved plans found.</td>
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
