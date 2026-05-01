<?php
$page_title = "Contact Us";
session_start();
require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    if($stmt->execute([$name, $email, $subject, $message])) {
        $success = "Thank you for contacting us! We'll get back to you soon.";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}

include '../includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-6 mb-4">
            <h1>Contact Us</h1>
            <p class="lead">Have questions or suggestions? We'd love to hear from you!</p>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" class="form-control" id="subject" name="subject" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-success">Send Message</button>
            </form>
        </div>
        
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h4>Get in Touch</h4>
                    <p><i class="fas fa-map-marker-alt text-success"></i> 123 Wildlife Street, Cityville</p>
                    <p><i class="fas fa-phone text-success"></i> +1 234 567 8900</p>
                    <p><i class="fas fa-envelope text-success"></i> info@urbanwildlife.org</p>
                    <hr>
                    <h4>Office Hours</h4>
                    <p>Monday - Friday: 9:00 AM - 6:00 PM<br>
                    Saturday: 10:00 AM - 4:00 PM<br>
                    Sunday: Closed</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>