<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/upload.php';

// Require login
requireLogin();

$user = getCurrentUser();
$documentId = intval($_GET['id'] ?? 0);

if (!$documentId) {
    redirectWithMessage('dashboard.php', 'Invalid document ID', 'error');
}

// Get document
$document = getDocumentById($documentId, $user['id']);

if (!$document || $document['user_id'] != $user['id']) {
    redirectWithMessage('dashboard.php', 'Document not found or access denied', 'error');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token';
    } else {
        $title = sanitizeInput($_POST['title'] ?? '');
        $description = sanitizeInput($_POST['description'] ?? '');
        $isPublic = isset($_POST['is_public']) && $_POST['is_public'] === '1';
        
        if (empty($title)) {
            $error = 'Please provide a title for the document';
        } else {
            $result = updateDocument($documentId, $user['id'], $title, $description, $isPublic);
            if ($result['success']) {
                redirectWithMessage('dashboard.php', $result['message'], 'success');
            } else {
                $error = $result['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Document - <?php echo SITE_NAME; ?></title>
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="upload.php">
                            <i class="fas fa-upload"></i> Upload
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="public.php">
                            <i class="fas fa-globe"></i> Public Documents
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($user['full_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-edit"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas fa-edit"></i> Edit Document
                        </h4>
                    </div>
                    
                    <div class="card-body">
                        <?php if ($error): ?>
                            <?php echo showAlert($error, 'error'); ?>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <?php echo showAlert($success, 'success'); ?>
                        <?php endif; ?>

                        <!-- Document Info -->
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <i class="<?php echo getMimeTypeIcon($document['mime_type']); ?> fa-2x text-primary me-3"></i>
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($document['original_filename']); ?></h6>
                                        <small class="text-muted">
                                            <?php echo formatFileSize($document['file_size']); ?> • 
                                            Uploaded <?php echo timeAgo($document['created_at']); ?> • 
                                            <?php echo number_format($document['download_count']); ?> downloads
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form method="POST" id="editForm">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Document Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($_POST['title'] ?? $document['title']); ?>" 
                                       placeholder="Enter a descriptive title for your document" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" 
                                          placeholder="Optional description of the document"><?php echo htmlspecialchars($_POST['description'] ?? $document['description']); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <?php $isPublic = isset($_POST['is_public']) ? ($_POST['is_public'] === '1') : $document['is_public']; ?>
                                    <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1"
                                           <?php echo $isPublic ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_public">
                                        <i class="fas fa-globe"></i> Make this document publicly accessible
                                    </label>
                                    <div class="form-text">
                                        Public documents can be viewed and downloaded by anyone, even without an account.
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                <div>
                                    <a href="download.php?id=<?php echo $document['id']; ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                                <div>
                                    <a href="dashboard.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Changes
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Document Statistics -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-bar"></i> Document Statistics
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="border-end">
                                    <h4 class="text-primary"><?php echo number_format($document['download_count']); ?></h4>
                                    <small class="text-muted">Downloads</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border-end">
                                    <h4 class="text-info"><?php echo formatFileSize($document['file_size']); ?></h4>
                                    <small class="text-muted">File Size</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border-end">
                                    <h4 class="<?php echo $document['is_public'] ? 'text-success' : 'text-secondary'; ?>">
                                        <?php echo $document['is_public'] ? 'Public' : 'Private'; ?>
                                    </h4>
                                    <small class="text-muted">Visibility</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-warning"><?php echo date('M j, Y', strtotime($document['created_at'])); ?></h4>
                                <small class="text-muted">Upload Date</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-save draft functionality (optional enhancement)
        let saveTimer;
        const form = document.getElementById('editForm');
        const inputs = form.querySelectorAll('input, textarea');

        inputs.forEach(input => {
            input.addEventListener('input', function() {
                clearTimeout(saveTimer);
                // Could implement auto-save draft here
            });
        });

        // Form validation
        form.addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            
            if (!title) {
                e.preventDefault();
                alert('Please provide a title for the document');
                document.getElementById('title').focus();
                return false;
            }
        });
    </script>
</body>
</html>

