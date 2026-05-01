<?php
$page_title = "Home";
require_once '../config/database.php';
require_once '../includes/functions.php';
session_start();
ob_start();
?>

<?php include '../includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero bg-success text-white py-5 mb-5">
    <div class="container text-center">
        <h1 class="display-4">Welcome to Urban Wildlife</h1>
        <p class="lead">Discover and protect wildlife in your city</p>
        <a href="/urban-expansion-project/auth/signup.php" class="btn btn-warning btn-lg">Join Our Community</a>
    </div>
</section>

<!-- Features Section -->
<section class="container my-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-camera fa-3x text-success mb-3"></i>
                    <h3>Report Sightings</h3>
                    <p>Share wildlife sightings in your neighborhood with photos and locations.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                    <h3>Track Trends</h3>
                    <p>View wildlife patterns and population trends in urban areas.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                    <h3>Community Science</h3>
                    <p>Contribute to real scientific research about urban wildlife.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Sightings -->
<section class="container my-5">
    <h2 class="text-center mb-4">Recent Wildlife Sightings</h2>
    <div class="row">
        <?php
        $sightings = getRecentSightings($pdo, 3);
        foreach($sightings as $sighting):
        ?>
        <div class="col-md-4 mb-4">
            <div class="card">
                <?php if($sighting['image_path']): ?>
                    <img src="/urban-expansion-project/<?php echo $sighting['image_path']; ?>" class="card-img-top" alt="Wildlife">
                <?php else: ?>
                    <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Wildlife">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($sighting['animal_name']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars(substr($sighting['description'], 0, 100)); ?>...</p>
                    <p class="text-muted">
                        <small><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($sighting['location']); ?></small>
                    </p>
                    <a href="#" class="btn btn-outline-success btn-sm">Learn More</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include '../includes/footer.php'; ?>