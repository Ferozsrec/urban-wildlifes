<?php
$page_title = "About Us";
session_start();
include '../includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-6">
            <h1 class="mb-4">About Urban Wildlife</h1>
            <p class="lead">We're on a mission to document and protect urban wildlife through community science.</p>
            <p>Urban Wildlife is a platform that connects citizens, researchers, and conservationists to monitor and protect wildlife in urban environments. Our project started in 2020 with a simple idea: everyone can contribute to wildlife conservation.</p>
            <h3 class="mt-4">Our Mission</h3>
            <p>To create a comprehensive database of urban wildlife sightings that helps researchers understand wildlife patterns and helps communities coexist with local fauna.</p>
            <h3>Our Vision</h3>
            <p>A world where cities and wildlife thrive together through informed conservation efforts.</p>
        </div>
        <div class="col-lg-6">
            <img src="https://via.placeholder.com/500x400" class="img-fluid rounded shadow" alt="About Us">
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-4 text-center">
            <div class="counter-box p-4">
                <i class="fas fa-users fa-3x text-success"></i>
                <h2 class="mt-2">1,000+</h2>
                <p>Active Members</p>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <div class="counter-box p-4">
                <i class="fas fa-leaf fa-3x text-success"></i>
                <h2 class="mt-2">5,000+</h2>
                <p>Sightings Reported</p>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <div class="counter-box p-4">
                <i class="fas fa-globe fa-3x text-success"></i>
                <h2 class="mt-2">50+</h2>
                <p>Cities Covered</p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>