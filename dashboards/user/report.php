<?php
$page_title = "Report Sighting";
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: /urban-wildlife/auth/login.php");
    exit();
}

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $animal_name = $_POST['animal_name'];
    $species = $_POST['species'];
    $location = $_POST['location'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $description = $_POST['description'];
    $sighting_date = $_POST['sighting_date'];
    
    $image_path = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_path = uploadImage($_FILES['image']);
        if(!$image_path) {
            $error = "Failed to upload image. Please check file size and type.";
        }
    }
    
    if(empty($error)) {
        $stmt = $pdo->prepare("INSERT INTO wildlife_sightings (user_id, animal_name, species, location, latitude, longitude, description, image_path, sighting_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        
        if($stmt->execute([$_SESSION['user_id'], $animal_name, $species, $location, $latitude, $longitude, $description, $image_path, $sighting_date])) {
            $success = "Sighting reported successfully! It will be reviewed by our team.";
        } else {
            $error = "Failed to report sighting. Please try again.";
        }
    }
}

include '../../includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <div class="list-group">
                <a href="dashboard.php" class="list-group-item list-group-item-action">Dashboard</a>
                <a href="my-sightings.php" class="list-group-item list-group-item-action">My Sightings</a>
                <a href="report.php" class="list-group-item list-group-item-action active">Report New Sighting</a>
                <a href="profile.php" class="list-group-item list-group-item-action">My Profile</a>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4>Report Wildlife Sighting</h4>
                </div>
                <div class="card-body">
                    <?php if($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Animal Name *</label>
                                <input type="text" name="animal_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Species (if known)</label>
                                <input type="text" name="species" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Location *</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Latitude</label>
                                <input type="text" name="latitude" class="form-control" placeholder="e.g., 40.7128">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Longitude</label>
                                <input type="text" name="longitude" class="form-control" placeholder="e.g., -74.0060">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Sighting Date *</label>
                            <input type="datetime-local" name="sighting_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Upload Photo</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-success">Submit Report</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>