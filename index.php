<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/upload.php';

// Get public documents for preview
$publicDocs = getPublicDocuments(1, 6);
$recentDocs = $publicDocs['documents'];

// Get global statistics
$globalStats = getDocumentStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Secure Document Sharing Platform</title>
    <meta name="description" content="A secure and user-friendly document sharing platform for uploading, managing, and sharing documents with advanced features.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-file-alt"></i> <?php echo SITE_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="public.php">
                            <i class="fas fa-globe"></i> Public Documents
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="upload.php">
                                <i class="fas fa-upload"></i> Upload
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars(getCurrentUser()['full_name']); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-edit"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" style="margin-top: 76px;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="display-4 fw-bold mb-4">
                            Secure Document Sharing Made Simple
                        </h1>
                        <p class="lead mb-4">
                            Upload, manage, and share your documents securely with our advanced document management system. 
                            Perfect for individuals and teams who need reliable file sharing.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <?php if (isLoggedIn()): ?>
                                <a href="upload.php" class="btn btn-light btn-lg">
                                    <i class="fas fa-upload"></i> Upload Document
                                </a>
                                <a href="dashboard.php" class="btn btn-outline-light btn-lg">
                                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                                </a>
                            <?php else: ?>
                                <a href="register.php" class="btn btn-light btn-lg">
                                    <i class="fas fa-user-plus"></i> Get Started Free
                                </a>
                                <a href="login.php" class="btn btn-outline-light btn-lg">
                                    <i class="fas fa-sign-in-alt"></i> Sign In
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 12rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold mb-3">Why Choose Our Platform?</h2>
                    <p class="lead text-muted">Everything you need for secure document management</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4>Secure & Safe</h4>
                            <p class="text-muted">
                                Advanced security measures protect your documents with encryption, 
                                secure file handling, and user authentication.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4>Easy Sharing</h4>
                            <p class="text-muted">
                                Share documents publicly or keep them private. Control who can 
                                access your files with flexible privacy settings.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h4>Mobile Friendly</h4>
                            <p class="text-muted">
                                Access your documents from any device. Our responsive design 
                                works perfectly on desktop, tablet, and mobile.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h4>Multiple Formats</h4>
                            <p class="text-muted">
                                Support for PDF, Word documents, text files, and more. 
                                Upload any document format you need.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-search"></i>
                            </div>
                            <h4>Smart Search</h4>
                            <p class="text-muted">
                                Find your documents quickly with powerful search functionality 
                                across titles, descriptions, and filenames.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card h-100">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h4>Analytics</h4>
                            <p class="text-muted">
                                Track document downloads, view statistics, and monitor 
                                your file sharing activity with detailed analytics.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="display-5 fw-bold mb-3">Platform Statistics</h2>
                    <p class="lead text-muted">Join thousands of users who trust our platform</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card">
                        <div class="display-4 fw-bold text-primary mb-2">
                            <?php echo number_format($globalStats['total_documents'] ?? 0); ?>
                        </div>
                        <h5>Documents Shared</h5>
                        <p class="text-muted mb-0">Total documents uploaded to the platform</p>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card">
                        <div class="display-4 fw-bold text-success mb-2">
                            <?php echo number_format($globalStats['total_downloads'] ?? 0); ?>
                        </div>
                        <h5>Downloads</h5>
                        <p class="text-muted mb-0">Total document downloads</p>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card">
                        <div class="display-4 fw-bold text-info mb-2">
                            <?php echo number_format($globalStats['public_documents'] ?? 0); ?>
                        </div>
                        <h5>Public Documents</h5>
                        <p class="text-muted mb-0">Publicly accessible documents</p>
                    </div>
                </div>
                
                <div class="col-md-3 col-sm-6">
                    <div class="stats-card">
                        <div class="display-4 fw-bold text-warning mb-2">
                            <?php echo formatFileSize($globalStats['total_size'] ?? 0); ?>
                        </div>
                        <h5>Storage Used</h5>
                        <p class="text-muted mb-0">Total storage across all documents</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Documents Section -->
    <?php if (!empty($recentDocs)): ?>
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="display-5 fw-bold mb-3">Recently Shared Documents</h2>
                    <p class="lead text-muted">Discover what others are sharing</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php foreach (array_slice($recentDocs, 0, 6) as $doc): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <i class="<?php echo getMimeTypeIcon($doc['mime_type']); ?> fa-2x text-primary me-3"></i>
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-1"><?php echo htmlspecialchars($doc['title']); ?></h5>
                                    <small class="text-muted">by <?php echo htmlspecialchars($doc['full_name']); ?></small>
                                </div>
                            </div>
                            
                            <?php if ($doc['description']): ?>
                            <p class="card-text text-muted">
                                <?php echo htmlspecialchars(substr($doc['description'], 0, 100)); ?>
                                <?php echo strlen($doc['description']) > 100 ? '...' : ''; ?>
                            </p>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        <i class="fas fa-download"></i> <?php echo number_format($doc['download_count']); ?> downloads
                                    </small>
                                </div>
                                <div>
                                    <small class="text-muted"><?php echo timeAgo($doc['created_at']); ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-primary"><?php echo formatFileSize($doc['file_size']); ?></span>
                                <a href="download.php?id=<?php echo $doc['id']; ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="public.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-globe"></i> View All Public Documents
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Call to Action Section -->
    <?php if (!isLoggedIn()): ?>
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <h2 class="display-5 fw-bold mb-3">Ready to Get Started?</h2>
                    <p class="lead mb-4">
                        Join our platform today and start sharing your documents securely. 
                        It's free and takes less than a minute to set up.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="register.php" class="btn btn-light btn-lg">
                            <i class="fas fa-user-plus"></i> Create Free Account
                        </a>
                        <a href="public.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-eye"></i> Browse Documents
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-file-alt"></i> <?php echo SITE_NAME; ?></h5>
                    <p>
                        A secure and user-friendly document sharing platform built with modern web technologies.
                    </p>
                </div>
                <div class="col-md-6">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="public.php">Public Documents</a></li>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="upload.php">Upload</a></li>
                        <?php else: ?>
                            <li><a href="login.php">Login</a></li>
                            <li><a href="register.php">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center my-2">
                <div>
                    <span>© <?php echo date('Y'); ?> . </span>
                    <span class="text-muted">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-semibold text-decoration-none text-info" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe feature cards and stats cards
        document.querySelectorAll('.feature-card, .stats-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>

