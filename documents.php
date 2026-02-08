<?php
$page_title = "Documents - " . SITE_NAME;
include '../includes/header.php';

if (!isLoggedIn()) {
    echo showError('Please login to access documents.');
    include '../includes/footer.php';
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle document upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['document_file'])) {
    $document_type = sanitize($_POST['document_type']);
    $booking_id = intval($_POST['booking_id'] ?? 0);
    
    $upload_result = uploadFile($_FILES['document_file']);
    
    if (isset($upload_result['success'])) {
        $filename = $upload_result['filename'];
        $sql = "INSERT INTO documents (user_id, document_type, file_path, booking_id) 
                VALUES ($user_id, '$document_type', '$filename', $booking_id)";
        
        if ($db->query($sql)) {
            $message = showSuccess('Document uploaded successfully!');
        } else {
            $message = showError('Failed to save document details.');
        }
    } else {
        $message = showError($upload_result['error']);
    }
}

// Get user's documents
$documents = $db->query("SELECT * FROM documents WHERE user_id = $user_id ORDER BY uploaded_at DESC");
?>

<div class="container py-4">
    <h1 class="mb-4"><i class="fas fa-file-alt"></i> My Documents</h1>
    
    <?php echo $message; ?>
    
    <div class="row">
        <div class="col-md-4">
            <!-- Upload Form -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-upload"></i> Upload Document</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Document Type *</label>
                            <select name="document_type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="bill">Bill</option>
                                <option value="receipt">Receipt</option>
                                <option value="invoice">Invoice</option>
                                <option value="license">License</option>
                                <option value="insurance">Insurance</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Booking ID (Optional)</label>
                            <input type="number" name="booking_id" class="form-control" 
                                   placeholder="Enter booking reference">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Select File *</label>
                            <input type="file" name="document_file" class="form-control" 
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
                            <div class="form-text">
                                Max file size: 5MB. Allowed: JPG, PNG, PDF, DOC
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-upload"></i> Upload Document
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Tips -->
            <div class="card">
                <div class="card-body">
                    <h6><i class="fas fa-lightbulb"></i> Tips</h6>
                    <ul class="small mb-0">
                        <li>Upload clear, readable documents</li>
                        <li>Keep bills for expense tracking</li>
                        <li>Store receipts for tax purposes</li>
                        <li>Max file size: 5MB per document</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <!-- Documents List -->
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-folder-open"></i> My Documents</h5>
                    <span class="badge bg-primary">
                        <?php echo $documents->num_rows; ?> documents
                    </span>
                </div>
                <div class="card-body">
                    <?php if ($documents->num_rows == 0): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No documents uploaded yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Document</th>
                                        <th>Type</th>
                                        <th>Booking ID</th>
                                        <th>Uploaded</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($doc = $documents->fetch_assoc()): 
                                        $ext = pathinfo($doc['file_path'], PATHINFO_EXTENSION);
                                        $icon = ($ext == 'pdf') ? 'file-pdf' : 
                                               (in_array($ext, ['jpg', 'jpeg', 'png']) ? 'file-image' : 'file');
                                    ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-<?php echo $icon; ?> text-primary"></i>
                                            <?php echo basename($doc['file_path']); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo ucfirst($doc['document_type']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($doc['booking_id']): ?>
                                                <a href="booking_details.php?id=<?php echo $doc['booking_id']; ?>">
                                                    #<?php echo $doc['booking_id']; ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo formatDate($doc['uploaded_at']); ?></td>
                                        <td>
                                            <a href="../assets/uploads/<?php echo $doc['file_path']; ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="../assets/uploads/<?php echo $doc['file_path']; ?>" 
                                               download class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>