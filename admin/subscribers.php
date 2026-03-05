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

// ✅ DELETE SUBSCRIBER
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM newsletter_subscribers WHERE id = $id");
    header('Location: subscribers.php?msg=deleted');
    exit();
}

// ✅ UNSUBSCRIBE
if (isset($_GET['unsubscribe'])) {
    $id = intval($_GET['unsubscribe']);
    $conn->query("UPDATE newsletter_subscribers SET status = 'unsubscribed' WHERE id = $id");
    header('Location: subscribers.php?msg=unsubscribed');
    exit();
}

// ✅ ACTIVATE
if (isset($_GET['activate'])) {
    $id = intval($_GET['activate']);
    $conn->query("UPDATE newsletter_subscribers SET status = 'active' WHERE id = $id");
    header('Location: subscribers.php?msg=activated');
    exit();
}

// ✅ EXPORT TO CSV
if (isset($_GET['export'])) {
    $result = $conn->query("SELECT email, name, subscribed_at FROM newsletter_subscribers WHERE status = 'active' ORDER BY id DESC");
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="subscribers_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Email', 'Name', 'Subscribed Date']);
    
    while($row = $result->fetch_assoc()) {
        fputcsv($output, [$row['email'], $row['name'], $row['subscribed_at']]);
    }
    
    fclose($output);
    exit();
}

// ✅ BULK DELETE
if (isset($_POST['bulk_delete'])) {
    if (!empty($_POST['selected'])) {
        $ids = implode(',', array_map('intval', $_POST['selected']));
        $conn->query("DELETE FROM newsletter_subscribers WHERE id IN ($ids)");
        header('Location: subscribers.php?msg=bulk_deleted');
        exit();
    }
}

// Get all subscribers
$subscribers = $conn->query("SELECT * FROM newsletter_subscribers ORDER BY 
                             CASE status 
                               WHEN 'active' THEN 1 
                               ELSE 2 
                             END, subscribed_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscribers - <?php echo SITE_NAME; ?></title>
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
                    <a href="contacts.php"><i class="fas fa-envelope"></i> Contacts</a>
                    <a href="subscribers.php" class="active"><i class="fas fa-users"></i> Subscribers</a>
                    <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Newsletter Subscribers</h2>
                    <div>
                        <a href="?export=1" class="btn btn-success me-2">
                            <i class="fas fa-download me-2"></i>Export CSV
                        </a>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                            if($_GET['msg'] == 'deleted') echo '<i class="fas fa-trash me-2"></i>Subscriber deleted successfully!';
                            if($_GET['msg'] == 'unsubscribed') echo '<i class="fas fa-times-circle me-2"></i>Subscriber unsubscribed successfully!';
                            if($_GET['msg'] == 'activated') echo '<i class="fas fa-check-circle me-2"></i>Subscriber activated successfully!';
                            if($_GET['msg'] == 'bulk_deleted') echo '<i class="fas fa-trash me-2"></i>Selected subscribers deleted successfully!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <?php
                    $active = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status='active'")->fetch_assoc()['count'];
                    $unsubscribed = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status='unsubscribed'")->fetch_assoc()['count'];
                    $total = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers")->fetch_assoc()['count'];
                    ?>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h6>Active Subscribers</h6>
                                <h2><?php echo $active; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-secondary text-white">
                            <div class="card-body">
                                <h6>Unsubscribed</h6>
                                <h2><?php echo $unsubscribed; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h6>Total</h6>
                                <h2><?php echo $total; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Subscribers Table -->
                <div class="table-container">
                    <form method="POST" id="bulkForm">
                        <div class="d-flex justify-content-between mb-3">
                            <h5>All Subscribers</h5>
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
                                        <th>Email</th>
                                        <th>Name</th>
                                        <th>Subscribed Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($subscribers->num_rows > 0): ?>
                                        <?php while($row = $subscribers->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="selected[]" value="<?php echo $row['id']; ?>" class="select-item">
                                            </td>
                                            <td>#<?php echo $row['id']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($row['email']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['name'] ?? 'N/A'); ?></td>
                                            <td><?php echo date('d M Y, h:i A', strtotime($row['subscribed_at'])); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $row['status'] == 'active' ? 'success' : 'secondary'; ?> p-2">
                                                    <?php echo ucfirst($row['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($row['status'] == 'active'): ?>
                                                    <a href="?unsubscribe=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning" 
                                                       onclick="return confirm('Unsubscribe this user?')">
                                                        <i class="fas fa-times-circle"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="?activate=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" 
                                                       onclick="return confirm('Activate this subscriber?')">
                                                        <i class="fas fa-check-circle"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Delete this subscriber?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                <h5>No subscribers found</h5>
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
            
            if(confirm('Delete selected ' + selected.length + ' subscribers?')) {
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