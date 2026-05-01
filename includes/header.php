<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Wildlife - <?php echo $page_title ?? 'Home'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/urban-wildlife/assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="/urban-wildlife/public/index.php">
                <i class="fas fa-paw"></i> Urban Wildlife
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/urban-wildlife/public/index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/urban-wildlife/public/about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/urban-wildlife/public/gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/urban-wildlife/public/sightings.php">Sightings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/urban-wildlife/public/blog.php">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/urban-wildlife/public/contact.php">Contact</a>
                    </li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['username']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php if($_SESSION['role'] == 'user'): ?>
                                    <li><a class="dropdown-item" href="/urban-wildlife/dashboards/user/dashboard.php">Dashboard</a></li>
                                <?php elseif($_SESSION['role'] == 'worker'): ?>
                                    <li><a class="dropdown-item" href="/urban-wildlife/dashboards/worker/dashboard.php">Dashboard</a></li>
                                <?php elseif($_SESSION['role'] == 'admin'): ?>
                                    <li><a class="dropdown-item" href="/urban-wildlife/dashboards/admin/dashboard.php">Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/urban-wildlife/auth/logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link btn btn-light text-success ms-2" href="/urban-wildlife/auth/login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-warning ms-2" href="/urban-wildlife/auth/signup.php">Sign Up</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main>