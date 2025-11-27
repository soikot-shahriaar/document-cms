<?php
/**
 * File Upload Functions
 * Document Sharing CMS
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

/**
 * Upload a document
 */
function uploadDocument($userId, $title, $description, $file, $isPublic = false) {
    $pdo = getDatabaseConnection();
    
    // Validate file
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'message' => 'No file uploaded'];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error: ' . getUploadErrorMessage($file['error'])];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit of ' . formatFileSize(MAX_FILE_SIZE)];
    }
    
    // Get file information
    $originalFilename = $file['name'];
    $mimeType = mime_content_type($file['tmp_name']);
    $fileExtension = getFileExtension($originalFilename);
    
    // Validate file type
    if (!isValidFileType($originalFilename, $mimeType)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed types: ' . implode(', ', ALLOWED_EXTENSIONS)];
    }
    
    // Generate unique filename
    $uniqueFilename = generateUniqueFilename($originalFilename);
    $uploadPath = UPLOAD_PATH . $uniqueFilename;
    
    // Ensure upload directory exists
    if (!ensureDirectoryExists(UPLOAD_PATH)) {
        return ['success' => false, 'message' => 'Upload directory is not writable'];
    }
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => false, 'message' => 'Failed to save uploaded file'];
    }
    
    // Save to database
    try {
        $stmt = $pdo->prepare("
            INSERT INTO documents (user_id, title, description, filename, original_filename, file_path, file_size, file_type, mime_type, is_public) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $userId,
            $title,
            $description,
            $uniqueFilename,
            $originalFilename,
            $uploadPath,
            $file['size'],
            $fileExtension,
            $mimeType,
            $isPublic ? 1 : 0
        ]);
        
        $documentId = $pdo->lastInsertId();
        
        logActivity("Document uploaded: $title (ID: $documentId)", $userId);
        
        return [
            'success' => true, 
            'message' => 'Document uploaded successfully',
            'document_id' => $documentId
        ];
        
    } catch (PDOException $e) {
        // Clean up uploaded file on database error
        if (file_exists($uploadPath)) {
            unlink($uploadPath);
        }
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

/**
 * Get user's documents
 */
function getUserDocuments($userId, $page = 1, $limit = DOCUMENTS_PER_PAGE, $search = '') {
    $pdo = getDatabaseConnection();
    $offset = ($page - 1) * $limit;
    
    $whereClause = "WHERE user_id = ?";
    $params = [$userId];
    
    if (!empty($search)) {
        $whereClause .= " AND (title LIKE ? OR description LIKE ? OR original_filename LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    // Get total count
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM documents $whereClause");
    $countStmt->execute($params);
    $totalCount = $countStmt->fetchColumn();
    
    // Get documents
    $stmt = $pdo->prepare("
        SELECT id, title, description, original_filename, file_size, file_type, mime_type, is_public, download_count, created_at, updated_at
        FROM documents 
        $whereClause 
        ORDER BY created_at DESC 
        LIMIT ? OFFSET ?
    ");
    
    $params[] = $limit;
    $params[] = $offset;
    $stmt->execute($params);
    $documents = $stmt->fetchAll();
    
    return [
        'documents' => $documents,
        'total_count' => $totalCount,
        'current_page' => $page,
        'total_pages' => ceil($totalCount / $limit)
    ];
}

/**
 * Get public documents
 */
function getPublicDocuments($page = 1, $limit = DOCUMENTS_PER_PAGE, $search = '') {
    $pdo = getDatabaseConnection();
    $offset = ($page - 1) * $limit;
    
    $whereClause = "WHERE d.is_public = 1";
    $params = [];
    
    if (!empty($search)) {
        $whereClause .= " AND (d.title LIKE ? OR d.description LIKE ? OR d.original_filename LIKE ?)";
        $searchParam = "%$search%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    // Get total count
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM documents d $whereClause");
    $countStmt->execute($params);
    $totalCount = $countStmt->fetchColumn();
    
    // Get documents with user information
    $stmt = $pdo->prepare("
        SELECT d.id, d.title, d.description, d.original_filename, d.file_size, d.file_type, d.mime_type, 
               d.download_count, d.created_at, u.username, u.full_name
        FROM documents d 
        JOIN users u ON d.user_id = u.id 
        $whereClause 
        ORDER BY d.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    
    $params[] = $limit;
    $params[] = $offset;
    $stmt->execute($params);
    $documents = $stmt->fetchAll();
    
    return [
        'documents' => $documents,
        'total_count' => $totalCount,
        'current_page' => $page,
        'total_pages' => ceil($totalCount / $limit)
    ];
}

/**
 * Get document by ID
 */
function getDocumentById($documentId, $userId = null) {
    $pdo = getDatabaseConnection();
    
    $query = "
        SELECT d.*, u.username, u.full_name 
        FROM documents d 
        JOIN users u ON d.user_id = u.id 
        WHERE d.id = ?
    ";
    
    // If user ID is provided, check ownership or public status
    if ($userId !== null) {
        $query .= " AND (d.user_id = ? OR d.is_public = 1)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$documentId, $userId]);
    } else {
        // For public access, only show public documents
        $query .= " AND d.is_public = 1";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$documentId]);
    }
    
    return $stmt->fetch();
}

/**
 * Update document
 */
function updateDocument($documentId, $userId, $title, $description, $isPublic = false) {
    $pdo = getDatabaseConnection();
    
    // Check ownership
    $stmt = $pdo->prepare("SELECT id FROM documents WHERE id = ? AND user_id = ?");
    $stmt->execute([$documentId, $userId]);
    
    if (!$stmt->fetch()) {
        return ['success' => false, 'message' => 'Document not found or access denied'];
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE documents SET title = ?, description = ?, is_public = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$title, $description, $isPublic ? 1 : 0, $documentId, $userId]);
        
        logActivity("Document updated: $title (ID: $documentId)", $userId);
        
        return ['success' => true, 'message' => 'Document updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
    }
}

/**
 * Delete document
 */
function deleteDocument($documentId, $userId) {
    $pdo = getDatabaseConnection();
    
    // Get document information
    $stmt = $pdo->prepare("SELECT filename, file_path, title FROM documents WHERE id = ? AND user_id = ?");
    $stmt->execute([$documentId, $userId]);
    $document = $stmt->fetch();
    
    if (!$document) {
        return ['success' => false, 'message' => 'Document not found or access denied'];
    }
    
    try {
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM documents WHERE id = ? AND user_id = ?");
        $stmt->execute([$documentId, $userId]);
        
        // Delete file
        if (file_exists($document['file_path'])) {
            secureFileDelete($document['file_path']);
        }
        
        logActivity("Document deleted: {$document['title']} (ID: $documentId)", $userId);
        
        return ['success' => true, 'message' => 'Document deleted successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()];
    }
}

/**
 * Download document
 */
function downloadDocument($documentId, $userId = null) {
    $pdo = getDatabaseConnection();
    
    $document = getDocumentById($documentId, $userId);
    
    if (!$document) {
        return ['success' => false, 'message' => 'Document not found or access denied'];
    }
    
    if (!file_exists($document['file_path'])) {
        return ['success' => false, 'message' => 'File not found on server'];
    }
    
    // Log download
    try {
        $stmt = $pdo->prepare("INSERT INTO download_logs (document_id, user_id, ip_address, user_agent) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $documentId,
            $userId,
            getClientIP(),
            $_SERVER['HTTP_USER_AGENT'] ?? ''
        ]);
        
        // Update download count
        $stmt = $pdo->prepare("UPDATE documents SET download_count = download_count + 1 WHERE id = ?");
        $stmt->execute([$documentId]);
        
    } catch (PDOException $e) {
        // Log error but continue with download
        logActivity("Download logging failed for document ID: $documentId - " . $e->getMessage());
    }
    
    // Set headers for download
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $document['original_filename'] . '"');
    header('Content-Length: ' . filesize($document['file_path']));
    header('Cache-Control: no-cache, must-revalidate');
    header('Expires: 0');
    
    // Output file
    readfile($document['file_path']);
    
    logActivity("Document downloaded: {$document['title']} (ID: $documentId)", $userId);
    
    return ['success' => true];
}

/**
 * Get upload error message
 */
function getUploadErrorMessage($errorCode) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
        UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
        UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
        UPLOAD_ERR_NO_FILE => 'No file was uploaded',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
        UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
    ];
    
    return $errors[$errorCode] ?? 'Unknown upload error';
}

/**
 * Get document statistics
 */
function getDocumentStats($userId = null) {
    $pdo = getDatabaseConnection();
    
    if ($userId) {
        // User-specific stats
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_documents,
                SUM(file_size) as total_size,
                SUM(download_count) as total_downloads,
                COUNT(CASE WHEN is_public = 1 THEN 1 END) as public_documents
            FROM documents 
            WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
    } else {
        // Global stats
        $stmt = $pdo->prepare("
            SELECT 
                COUNT(*) as total_documents,
                SUM(file_size) as total_size,
                SUM(download_count) as total_downloads,
                COUNT(CASE WHEN is_public = 1 THEN 1 END) as public_documents
            FROM documents
        ");
        $stmt->execute();
    }
    
    return $stmt->fetch();
}
?>

