<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';
require_once 'includes/upload.php';

// Require login
requireLogin();

$user = getCurrentUser();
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
        } elseif (!isset($_FILES['document'])) {
            $error = 'Please select a file to upload';
        } else {
            $result = uploadDocument($user['id'], $title, $description, $_FILES['document'], $isPublic);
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
    <title>Upload Document - <?php echo SITE_NAME; ?></title>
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
                        <a class="nav-link active" href="upload.php">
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
                            <i class="fas fa-upload"></i> Upload New Document
                        </h4>
                    </div>
                    
                    <div class="card-body">
                        <?php if ($error): ?>
                            <?php echo showAlert($error, 'error'); ?>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <?php echo showAlert($success, 'success'); ?>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" id="uploadForm">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Document Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" 
                                       placeholder="Enter a descriptive title for your document" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" 
                                          placeholder="Optional description of the document"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="document" class="form-label">Select File <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="document" name="document" 
                                       accept=".pdf,.doc,.docx,.txt,.rtf,.odt" required>
                                <div class="form-text">
                                    <strong>Allowed file types:</strong> <?php echo implode(', ', ALLOWED_EXTENSIONS); ?><br>
                                    <strong>Maximum file size:</strong> <?php echo formatFileSize(MAX_FILE_SIZE); ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="is_public" name="is_public" value="1"
                                           <?php echo (isset($_POST['is_public']) && $_POST['is_public'] === '1') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="is_public">
                                        <i class="fas fa-globe"></i> Make this document publicly accessible
                                    </label>
                                    <div class="form-text">
                                        Public documents can be viewed and downloaded by anyone, even without an account.
                                    </div>
                                </div>
                            </div>

                            <!-- File Preview -->
                            <div id="filePreview" class="mb-3" style="display: none;">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6>File Preview:</h6>
                                        <div id="fileInfo"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary" id="uploadBtn">
                                    <i class="fas fa-upload"></i> Upload Document
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Upload Guidelines -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-info-circle"></i> Upload Guidelines
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Supported File Types:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-file-pdf text-danger"></i> PDF Documents</li>
                                    <li><i class="fas fa-file-word text-primary"></i> Word Documents (.doc, .docx)</li>
                                    <li><i class="fas fa-file-alt text-secondary"></i> Text Files (.txt, .rtf)</li>
                                    <li><i class="fas fa-file-alt text-info"></i> OpenDocument Text (.odt)</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Important Notes:</h6>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success"></i> Maximum file size: <?php echo formatFileSize(MAX_FILE_SIZE); ?></li>
                                    <li><i class="fas fa-check text-success"></i> Files are scanned for security</li>
                                    <li><i class="fas fa-check text-success"></i> You can edit title/description later</li>
                                    <li><i class="fas fa-check text-success"></i> Public documents are searchable</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File preview functionality
        document.getElementById('document').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('filePreview');
            const fileInfo = document.getElementById('fileInfo');
            
            if (file) {
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                const maxSize = <?php echo MAX_FILE_SIZE / 1024 / 1024; ?>;
                
                let sizeClass = 'text-success';
                let sizeIcon = 'fas fa-check';
                
                if (fileSize > maxSize) {
                    sizeClass = 'text-danger';
                    sizeIcon = 'fas fa-exclamation-triangle';
                }
                
                fileInfo.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file fa-2x text-primary me-3"></i>
                        <div>
                            <strong>${file.name}</strong><br>
                            <span class="${sizeClass}">
                                <i class="${sizeIcon}"></i> Size: ${fileSize} MB
                            </span>
                        </div>
                    </div>
                `;
                
                preview.style.display = 'block';
                
                // Auto-fill title if empty
                const titleInput = document.getElementById('title');
                if (!titleInput.value) {
                    const fileName = file.name.replace(/\.[^/.]+$/, ""); // Remove extension
                    titleInput.value = fileName;
                }
            } else {
                preview.style.display = 'none';
            }
        });

        // Form submission with progress
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            const uploadBtn = document.getElementById('uploadBtn');
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            uploadBtn.disabled = true;
        });

        // Drag and drop functionality
        const fileInput = document.getElementById('document');
        const dropZone = document.querySelector('.card-body');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.classList.add('bg-light');
        }

        function unhighlight(e) {
            dropZone.classList.remove('bg-light');
        }

        dropZone.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput.files = files;
                fileInput.dispatchEvent(new Event('change'));
            }
        }
    </script>
</body>
</html>

