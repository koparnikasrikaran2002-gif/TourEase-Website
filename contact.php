<?php
require_once 'includes/db.php';
$pageTitle = "Contact Us";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center mb-5">
            <h2 class="fw-bold">Get In Touch</h2>
            <p class="text-muted">Have questions or need assistance? Our team is here to help you plan your perfect trip to Batticaloa.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm text-center h-100 p-4">
                <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-location-dot fs-4"></i>
                </div>
                <h5 class="fw-bold">Our Office</h5>
                <p class="text-muted">123 Main Street, <br>Batticaloa Town, Sri Lanka</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm text-center h-100 p-4">
                <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-phone fs-4"></i>
                </div>
                <h5 class="fw-bold">Phone Number</h5>
                <p class="text-muted">+94 65 123 4567<br>+94 65 765 4321</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm text-center h-100 p-4">
                <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <i class="fa-solid fa-envelope fs-4"></i>
                </div>
                <h5 class="fw-bold">Email Support</h5>
                <p class="text-muted">info@tourease.lk<br>support@tourease.lk</p>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-lg mt-5 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-6 bg-primary p-5 text-white d-flex flex-column justify-content-center">
                <h3 class="fw-bold mb-4">Send us a message</h3>
                <p class="mb-5 opacity-75">We usually respond within 24 hours. Your feedback helps us improve TourEase for everyone.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white fs-5"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-6 p-5">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">YOUR NAME</label>
                        <input type="text" class="form-control border-0 bg-light" placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">EMAIL ADDRESS</label>
                        <input type="email" class="form-control border-0 bg-light" placeholder="john@example.com">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">MESSAGE</label>
                        <textarea class="form-control border-0 bg-light" rows="4" placeholder="How can we help?"></textarea>
                    </div>
                    <button type="button" class="btn btn-primary w-100 fw-bold shadow-sm" onclick="alert('Message sent!')">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
