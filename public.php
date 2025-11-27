<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/upload.php';

$page = max(1, intval($_GET['page'] ?? 1));
$search = sanitizeInput($_GET['search'] ?? '');

// Get public documents
$documentsData = getPublicDocuments($page, DOCUMENTS_PER_PAGE, $search);
$documents = $documentsData['documents'];
$totalCount = $documentsData['total_count'];
$totalPages = $documentsData['total_pages'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Documents - <?php echo SITE_NAME; ?></title>
    <meta name="description" content="Browse and download publicly shared documents on our secure document sharing platform.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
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
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="public.php">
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

    <div class="container mt-4">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1><i class="fas fa-globe text-primary"></i> Public Documents</h1>
                        <p class="text-muted">Browse and download documents shared by the community</p>
                    </div>
                    <?php if (!isLoggedIn()): ?>
                    <div>
                        <a href="register.php" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Join to Share
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label for="search" class="form-label">Search Documents</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           placeholder="Search by title, description, or filename..." 
                                           value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-grid gap-2 d-md-flex">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                    <?php if ($search): ?>
                                        <a href="public.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-times"></i> Clear
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Summary -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <?php if ($search): ?>
                            <p class="mb-0">
                                <strong><?php echo number_format($totalCount); ?></strong> documents found for 
                                "<strong><?php echo htmlspecialchars($search); ?></strong>"
                            </p>
                        <?php else: ?>
                            <p class="mb-0">
                                <strong><?php echo number_format($totalCount); ?></strong> public documents available
                            </p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if ($totalPages > 1): ?>
                            <small class="text-muted">
                                Page <?php echo $page; ?> of <?php echo $totalPages; ?>
                            </small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents Grid -->
        <?php if (empty($documents)): ?>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h4>No Documents Found</h4>
                            <p class="text-muted">
                                <?php if ($search): ?>
                                    No documents match your search criteria. Try different keywords or 
                                    <a href="public.php">browse all documents</a>.
                                <?php else: ?>
                                    No public documents are available yet. 
                                    <?php if (!isLoggedIn()): ?>
                                        <a href="register.php">Join our platform</a> to start sharing documents.
                                    <?php else: ?>
                                        <a href="upload.php">Upload a document</a> and make it public to get started.
                                    <?php endif; ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($documents as $doc): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 document-card">
                        <div class="card-body">
                            <div class="d-flex align-items-start mb-3">
                                <i class="<?php echo getMimeTypeIcon($doc['mime_type']); ?> fa-2x text-primary me-3"></i>
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-1" title="<?php echo htmlspecialchars($doc['title']); ?>">
                                        <?php echo htmlspecialchars(strlen($doc['title']) > 50 ? substr($doc['title'], 0, 50) . '...' : $doc['title']); ?>
                                    </h5>
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($doc['full_name']); ?>
                                    </small>
                                </div>
                            </div>
                            
                            <?php if ($doc['description']): ?>
                            <p class="card-text text-muted small">
                                <?php echo htmlspecialchars(substr($doc['description'], 0, 120)); ?>
                                <?php echo strlen($doc['description']) > 120 ? '...' : ''; ?>
                            </p>
                            <?php endif; ?>
                            
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-download text-muted me-1"></i>
                                        <small class="text-muted"><?php echo number_format($doc['download_count']); ?> downloads</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock text-muted me-1"></i>
                                        <small class="text-muted"><?php echo timeAgo($doc['created_at']); ?></small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-primary me-2"><?php echo formatFileSize($doc['file_size']); ?></span>
                                <span class="badge bg-secondary"><?php echo strtoupper($doc['file_type']); ?></span>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent">
                            <div class="d-grid">
                                <a href="download.php?id=<?php echo $doc['id']; ?>" class="btn btn-primary download-btn">
                                    <i class="fas fa-download"></i> Download
                                    <span class="filename"><?php echo htmlspecialchars($doc['original_filename']); ?></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <div class="row mt-5">
                <div class="col-12">
                    <?php echo paginate($page, $totalCount, DOCUMENTS_PER_PAGE, 'public.php' . ($search ? '?search=' . urlencode($search) : '')); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Call to Action for Non-logged Users -->
        <?php if (!isLoggedIn() && !empty($documents)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center py-4">
                        <h4><i class="fas fa-user-plus"></i> Want to Share Your Documents?</h4>
                        <p class="mb-3">
                            Join our platform to upload and share your own documents with the community. 
                            It's free and takes less than a minute!
                        </p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="register.php" class="btn btn-light">
                                <i class="fas fa-user-plus"></i> Create Account
                            </a>
                            <a href="login.php" class="btn btn-outline-light">
                                <i class="fas fa-sign-in-alt"></i> Sign In
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="text-center my-2">
                <div>
                    <span>© <?php echo date('Y'); ?> . </span>
                    <span class="text-muted">Developed by </span>
                    <a href="https://rivertheme.com" class="fw-semibold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add loading state to download buttons
        document.querySelectorAll('.download-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                const originalIcon = icon.className;
                
                icon.className = 'fas fa-spinner fa-spin';
                this.disabled = true;
                
                // Re-enable after 3 seconds (in case download doesn't trigger)
                setTimeout(() => {
                    icon.className = originalIcon;
                    this.disabled = false;
                }, 3000);
            });
        });

        // Add hover effects to document cards
        document.querySelectorAll('.document-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Auto-focus search input if there's a search term
        <?php if ($search): ?>
        document.getElementById('search').focus();
        <?php endif; ?>

        // Add animation on scroll for cards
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

        // Observe document cards
        document.querySelectorAll('.document-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`;
            observer.observe(card);
        });
    </script>
</body>
</html>

