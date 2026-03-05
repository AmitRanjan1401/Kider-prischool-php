<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$conn = db();

// ✅ MARK AS READ
if (isset($_GET['read'])) {
    $id = intval($_GET['read']);
    $conn->query("UPDATE contacts SET status = 'read' WHERE id = $id");
    header('Location: contacts.php?msg=read');
    exit();
}

// ✅ MARK AS REPLIED
if (isset($_GET['reply'])) {
    $id = intval($_GET['reply']);
    $conn->query("UPDATE contacts SET status = 'replied' WHERE id = $id");
    header('Location: contacts.php?msg=replied');
    exit();
}

// ✅ DELETE CONTACT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM contacts WHERE id = $id");
    header('Location: contacts.php?msg=deleted');
    exit();
}

// ✅ BULK DELETE
if (isset($_POST['bulk_delete'])) {
    if (!empty($_POST['selected'])) {
        $ids = implode(',', array_map('intval', $_POST['selected']));
        $conn->query("DELETE FROM contacts WHERE id IN ($ids)");
        header('Location: contacts.php?msg=bulk_deleted');
        exit();
    }
}

// Get all contacts
$contacts = $conn->query("SELECT * FROM contacts ORDER BY 
                          CASE status 
                            WHEN 'unread' THEN 1 
                            WHEN 'read' THEN 2 
                            ELSE 3 
                          END, created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar a {
            color: white;
            padding: 15px 20px;
            display: block;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.1);
        }
        .sidebar a.active {
            background: rgba(255,255,255,0.2);
        }
        .sidebar i {
            width: 25px;
            margin-right: 10px;
        }
        .content {
            padding: 20px;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .unread-row {
            background-color: #fff3cd !important;
            font-weight: 500;
        }
        .message-preview {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0 sidebar">
                <div class="p-4 text-white">
                    <h4><i class="fas fa-school me-2"></i><?php echo SITE_NAME; ?></h4>
                    <p class="text-white-50">Admin Panel</p>
                </div>
                <nav>
                    <a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a>
                    <a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="classes.php"><i class="fas fa-book"></i> Classes</a>
                    <a href="teachers.php"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
                    <a href="contacts.php" class="active"><i class="fas fa-envelope"></i> Contacts</a>
                    <a href="subscribers.php"><i class="fas fa-users"></i> Subscribers</a>
                    <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Contact Messages</h2>
                    <div>
                        <span class="text-muted">Welcome, <?php echo $_SESSION['admin_name']; ?>!</span>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                            if($_GET['msg'] == 'read') echo '<i class="fas fa-check-circle me-2"></i>Message marked as read!';
                            if($_GET['msg'] == 'replied') echo '<i class="fas fa-reply me-2"></i>Message marked as replied!';
                            if($_GET['msg'] == 'deleted') echo '<i class="fas fa-trash me-2"></i>Message deleted successfully!';
                            if($_GET['msg'] == 'bulk_deleted') echo '<i class="fas fa-trash me-2"></i>Selected messages deleted successfully!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <?php
                    $unread = $conn->query("SELECT COUNT(*) as count FROM contacts WHERE status='unread'")->fetch_assoc()['count'];
                    $read = $conn->query("SELECT COUNT(*) as count FROM contacts WHERE status='read'")->fetch_assoc()['count'];
                    $replied = $conn->query("SELECT COUNT(*) as count FROM contacts WHERE status='replied'")->fetch_assoc()['count'];
                    $total = $conn->query("SELECT COUNT(*) as count FROM contacts")->fetch_assoc()['count'];
                    ?>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <h6>Unread</h6>
                                <h2><?php echo $unread; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h6>Read</h6>
                                <h2><?php echo $read; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h6>Replied</h6>
                                <h2><?php echo $replied; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h6>Total</h6>
                                <h2><?php echo $total; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contacts Table -->
                <div class="table-container">
                    <form method="POST" id="bulkForm">
                        <div class="d-flex justify-content-between mb-3">
                            <h5>All Messages</h5>
                            <div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmBulkDelete()">
                                    <i class="fas fa-trash me-2"></i>Delete Selected
                                </button>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="30">
                                            <input type="checkbox" id="selectAll" onclick="toggleAll()">
                                        </th>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($contacts->num_rows > 0): ?>
                                        <?php while($row = $contacts->fetch_assoc()): ?>
                                        <tr class="<?php echo $row['status'] == 'unread' ? 'unread-row' : ''; ?>">
                                            <td>
                                                <input type="checkbox" name="selected[]" value="<?php echo $row['id']; ?>" class="select-item">
                                            </td>
                                            <td>#<?php echo $row['id']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                            <td>
                                                <a href="mailto:<?php echo $row['email']; ?>">
                                                    <?php echo htmlspecialchars($row['email']); ?>
                                                </a>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($row['subject'] ?? 'No Subject'); ?></td>
                                            <td class="message-preview" title="<?php echo htmlspecialchars($row['message']); ?>">
                                                <?php echo htmlspecialchars(substr($row['message'], 0, 50)); ?>...
                                            </td>
                                            <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $row['status'] == 'unread' ? 'danger' : 
                                                        ($row['status'] == 'read' ? 'warning' : 'success'); 
                                                ?> p-2">
                                                    <?php echo ucfirst($row['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $row['id']; ?>">
                                                                <i class="fas fa-eye me-2"></i> View
                                                            </a>
                                                        </li>
                                                        <?php if($row['status'] == 'unread'): ?>
                                                        <li>
                                                            <a class="dropdown-item" href="?read=<?php echo $row['id']; ?>">
                                                                <i class="fas fa-check-circle me-2"></i> Mark as Read
                                                            </a>
                                                        </li>
                                                        <?php endif; ?>
                                                        
                                                        <li>
                                                            <a class="dropdown-item" href="?reply=<?php echo $row['id']; ?>">
                                                                <i class="fas fa-reply me-2"></i> Mark as Replied
                                                            </a>
                                                        </li>
                                                        
                                                        <li>
                                                            <a class="dropdown-item" href="mailto:<?php echo $row['email']; ?>">
                                                                <i class="fas fa-envelope me-2"></i> Send Email
                                                            </a>
                                                        </li>
                                                        
                                                        <li><hr class="dropdown-divider"></li>
                                                        
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="?delete=<?php echo $row['id']; ?>" 
                                                               onclick="return confirm('Delete this message?')">
                                                                <i class="fas fa-trash me-2"></i> Delete
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        <!-- View Modal -->
                                        <div class="modal fade" id="viewModal<?php echo $row['id']; ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Message from <?php echo htmlspecialchars($row['name']); ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                                                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></p>
                                                        <p><strong>Subject:</strong> <?php echo htmlspecialchars($row['subject'] ?? 'No Subject'); ?></p>
                                                        <p><strong>Date:</strong> <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></p>
                                                        <hr>
                                                        <h6>Message:</h6>
                                                        <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <?php if($row['status'] == 'unread'): ?>
                                                        <a href="?read=<?php echo $row['id']; ?>" class="btn btn-warning">
                                                            Mark as Read
                                                        </a>
                                                        <?php endif; ?>
                                                        <a href="mailto:<?php echo $row['email']; ?>" class="btn btn-primary">
                                                            <i class="fas fa-reply me-2"></i>Reply
                                                        </a>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" class="text-center py-4">
                                                <i class="fas fa-envelope-open fa-3x text-muted mb-3"></i>
                                                <h5>No messages found</h5>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.getElementsByClassName('select-item');
            
            for(let checkbox of checkboxes) {
                checkbox.checked = selectAll.checked;
            }
        }
        
        function confirmBulkDelete() {
            const selected = document.querySelectorAll('.select-item:checked');
            if(selected.length === 0) {
                alert('Please select at least one item');
                return;
            }
            
            if(confirm('Delete selected ' + selected.length + ' messages?')) {
                const form = document.getElementById('bulkForm');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'bulk_delete';
                input.value = '1';
                form.appendChild(input);
                form.submit();
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>