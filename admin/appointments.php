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

// ✅ STATUS UPDATE - Jab admin confirm button click karega
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $conn->real_escape_string($_GET['action']);
    
    // Sirf valid status allow karo
    $allowed_status = ['confirmed', 'completed', 'cancelled'];
    if (in_array($action, $allowed_status)) {
        $conn->query("UPDATE appointments SET status = '$action' WHERE id = $id");
        
        // ✅ OPTIONAL: Email send karo user ko
        // mail($email, "Appointment Confirmed", "Your appointment has been confirmed");
        
        header('Location: appointments.php?msg=updated');
        exit();
    }
}

// ✅ DELETE APPOINTMENT
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM appointments WHERE id = $id");
    header('Location: appointments.php?msg=deleted');
    exit();
}

// Saare appointments fetch karo (pending wale pehle)
$appointments = $conn->query("SELECT * FROM appointments ORDER BY 
                              CASE status 
                                WHEN 'pending' THEN 1 
                                WHEN 'confirmed' THEN 2 
                                ELSE 3 
                              END, created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - <?php echo SITE_NAME; ?></title>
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
        .pending-row {
            background-color: #fff3cd !important;
        }
        .badge-pending { background: #ffc107; color: #000; }
        .badge-confirmed { background: #28a745; color: #fff; }
        .badge-completed { background: #17a2b8; color: #fff; }
        .badge-cancelled { background: #dc3545; color: #fff; }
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
                    <a href="appointments.php" class="active"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="classes.php"><i class="fas fa-book"></i> Classes</a>
                    <a href="teachers.php"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
                    <a href="contacts.php"><i class="fas fa-envelope"></i> Contacts</a>
                    <a href="subscribers.php"><i class="fas fa-users"></i> Subscribers</a>
                    <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Manage Appointments</h2>
                    <div>
                        <span class="text-muted">Welcome, <?php echo $_SESSION['admin_name']; ?>!</span>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                            if($_GET['msg'] == 'updated') echo '<i class="fas fa-check-circle me-2"></i>Appointment status updated successfully!';
                            if($_GET['msg'] == 'deleted') echo '<i class="fas fa-trash me-2"></i>Appointment deleted successfully!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <?php
                    $pending_count = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status='pending'")->fetch_assoc()['count'];
                    $confirmed_count = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status='confirmed'")->fetch_assoc()['count'];
                    $completed_count = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status='completed'")->fetch_assoc()['count'];
                    $cancelled_count = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status='cancelled'")->fetch_assoc()['count'];
                    ?>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h6>Pending</h6>
                                <h2><?php echo $pending_count; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h6>Confirmed</h6>
                                <h2><?php echo $confirmed_count; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h6>Completed</h6>
                                <h2><?php echo $completed_count; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <h6>Cancelled</h6>
                                <h2><?php echo $cancelled_count; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Appointments Table -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Guardian</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Child</th>
                                    <th>Age</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($appointments->num_rows > 0): ?>
                                    <?php while($row = $appointments->fetch_assoc()): ?>
                                    <tr class="<?php echo $row['status'] == 'pending' ? 'pending-row' : ''; ?>">
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['guardian_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['guardian_email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['guardian_phone'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($row['child_name']); ?></td>
                                        <td><?php echo $row['child_age']; ?> yrs</td>
                                        <td>
                                            <?php 
                                            $msg = htmlspecialchars($row['message'] ?? '');
                                            echo strlen($msg) > 30 ? substr($msg, 0, 30).'...' : ($msg ?: 'No message');
                                            ?>
                                        </td>
                                        <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $row['status'] == 'pending' ? 'warning' : 
                                                    ($row['status'] == 'confirmed' ? 'success' : 
                                                    ($row['status'] == 'completed' ? 'info' : 'danger')); 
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
                                                    <?php if($row['status'] == 'pending'): ?>
                                                        <li>
                                                            <a class="dropdown-item text-success" href="?action=confirmed&id=<?php echo $row['id']; ?>">
                                                                <i class="fas fa-check-circle me-2"></i> Confirm
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>
                                                    
                                                    <?php if($row['status'] == 'confirmed'): ?>
                                                        <li>
                                                            <a class="dropdown-item text-info" href="?action=completed&id=<?php echo $row['id']; ?>">
                                                                <i class="fas fa-check-double me-2"></i> Mark Completed
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>
                                                    
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="?action=cancelled&id=<?php echo $row['id']; ?>">
                                                            <i class="fas fa-times-circle me-2"></i> Cancel
                                                        </a>
                                                    </li>
                                                    
                                                    <li><hr class="dropdown-divider"></li>
                                                    
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="?delete=<?php echo $row['id']; ?>" 
                                                           onclick="return confirm('Are you sure you want to delete this appointment?')">
                                                            <i class="fas fa-trash me-2"></i> Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                            <h5>No appointments found</h5>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>