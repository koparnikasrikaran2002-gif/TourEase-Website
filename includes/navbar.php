<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-light glass-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-extrabold text-primary" href="index.php">
            <i class="fa-solid fa-compass me-1"></i> Tour<span class="text-dark">Ease</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo $current_page == 'index.php' ? 'active text-primary fw-bold' : ''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 <?php echo $current_page == 'places.php' ? 'active text-primary fw-bold' : ''; ?>" href="places.php">Explore</a>
                </li>
                <li class="nav-item pe-lg-3 me-lg-2">
                    <a class="nav-link px-3 <?php echo $current_page == 'planner.php' ? 'active text-primary fw-bold' : ''; ?>" href="planner.php">Trip Planner</a>
                </li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle fw-bold text-dark bg-light rounded-pill px-4 py-2 border" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-circle-user text-primary me-1"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3 p-2 rounded-4" aria-labelledby="userDropdown">
                            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                                <li>
                                    <a class="dropdown-item fw-semibold py-2 rounded-3" href="admin/dashboard.php">
                                        <i class="fa-solid fa-chart-line text-primary me-2"></i> Admin Panel
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider opacity-50"></li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item fw-semibold py-2 rounded-3" href="my-plans.php">
                                    <i class="fa-solid fa-map-location-dot text-primary me-2"></i> My Plans
                                </a>
                            </li>
                            <li><hr class="dropdown-divider opacity-50"></li>
                            <li>
                                <a class="dropdown-item text-danger fw-semibold py-2 rounded-3" href="auth/logout.php">
                                    <i class="fa-solid fa-power-off me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link fw-bold text-dark me-2" href="auth/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary shadow-sm fw-bold px-4 rounded-pill" href="auth/register.php">Sign Up</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-3">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-check-circle"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
</div>
