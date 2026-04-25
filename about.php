<?php
require_once 'includes/db.php';
$pageTitle = "About Batticaloa";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="row align-items-center mb-5">
        <div class="col-lg-6">
            <h2 class="fw-bold mb-4">Discover the Heart of East Sri Lanka</h2>
            <p class="lead text-muted">Batticaloa, a city of singing fish and golden beaches, is one of Sri Lanka's most enchanting destinations. From its historic forts to its tranquil lagoons, Batti offers a unique blend of culture, history, and natural beauty.</p>
            <p class="text-muted">TourEase was created to help travelers navigate this beautiful city with ease. Our mission is to provide a comprehensive guide to the best spots in Batticaloa, all within a convenient 25km radius of the town center.</p>
        </div>
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1544413660-299165566b1d?auto=format&fit=crop&w=800" class="img-fluid rounded shadow-lg" alt="Batticaloa">
        </div>
    </div>

    <div class="row text-center mt-5">
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-white rounded shadow-sm">
                <i class="fa-solid fa-bullseye text-primary fa-3x mb-3"></i>
                <h4 class="fw-bold">Our Vision</h4>
                <p class="text-muted mb-0">To become the leading digital companion for every tourist visiting the East Coast of Sri Lanka.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-white rounded shadow-sm">
                <i class="fa-solid fa-heart text-primary fa-3x mb-3"></i>
                <h4 class="fw-bold">Our Value</h4>
                <p class="text-muted mb-0">Providing accurate, reliable, and up-to-date information for a seamless travel experience.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-white rounded shadow-sm">
                <i class="fa-solid fa-handshake text-primary fa-3x mb-3"></i>
                <h4 class="fw-bold">Community</h4>
                <p class="text-muted mb-0">Supporting local tourism development and promoting the rich cultural heritage of Batticaloa.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
