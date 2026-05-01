<?php
$page_title = "User Dashboard";
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: /urban-wildlife/auth/login.php");
    exit();
}

// Get user stats
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM wildlife_sightings WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_sightings = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as verified FROM wildlife_sightings WHERE user_id = ? AND status = 'verified'");
$stmt->execute([$_SESSION['user_id']]);
$verified_sightings = $stmt->fetch()['verified'];

$stmt = $pdo->prepare("SELECT * FROM wildlife_sightings WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$recent_sightings = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group mt-4">
                <a href="dashboard.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="my-sightings.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-eye"></i> My Sightings
                </a>
                <a href="report.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-plus-circle"></i> Report New Sighting
                </a>
                <a href="profile.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user"></i> My Profile
                </a>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="mt-4">
                <h2>Welcome, <?php echo $_SESSION['full_name']; ?>!</h2>
                <p class="lead">Your contribution to urban wildlife conservation matters.</p>
                
                <div class="row mt-4">
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Total Sightings</h5>
                                <h2><?php echo $total_sightings; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Verified Sightings</h5>
                                <h2><?php echo $verified_sightings; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <h5 class="card-title">Points Earned</h5>
                                <h2><?php echo $verified_sightings * 10; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h4 class="mt-4">Recent Sightings</h4>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>Animal</th><th>Location</th><th>Date</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_sightings as $sighting): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($sighting['animal_name']); ?></td>
                                <td><?php echo htmlspecialchars($sighting['location']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($sighting['created_at'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $sighting['status'] == 'verified' ? 'success' : ($sighting['status'] == 'pending' ? 'warning' : 'danger'); ?>">
                                        <?php echo ucfirst($sighting['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>