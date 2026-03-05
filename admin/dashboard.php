<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$conn = db();

$total_appointments = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];
$total_pending = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'")->fetch_assoc()['count'];
$total_classes = $conn->query("SELECT COUNT(*) as count FROM classes")->fetch_assoc()['count'];
$total_teachers = $conn->query("SELECT COUNT(*) as count FROM teachers")->fetch_assoc()['count'];
$total_contacts = $conn->query("SELECT COUNT(*) as count FROM contacts WHERE status = 'unread'")->fetch_assoc()['count'];
$total_subscribers = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status = 'active'")->fetch_assoc()['count'];

$recent_appointments = $conn->query("SELECT * FROM appointments ORDER BY id DESC LIMIT 5");
$recent_contacts = $conn->query("SELECT * FROM contacts ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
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
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }
        .stat-card i {
            font-size: 48px;
            opacity: 0.5;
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
                    <a href="dashboard.php" class="active"><i class="fas fa-dashboard"></i> Dashboard</a>
                    <a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="view_applications.php"><i class="fas fa-users"></i> View Admission Student</a>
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
                    <h2>Dashboard</h2>
                    <div>
                        <span class="text-muted">Welcome, <?php echo $_SESSION['admin_name']; ?>!</span>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
            <!-- Statistics Cards ke BAAD yeh add karo -->
<?php if($total_pending > 0): ?>
<div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    <strong><?php echo $total_pending; ?></strong> pending appointment(s) need your attention!
    <a href="appointments.php" class="alert-link">View Now</a>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>


                <div class="row">
                    <div class="col-md-4 col-lg-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-white-50">Appointments</h6>
                                    <h2 class="text-white"><?php echo $total_appointments; ?></h2>
                                    <small class="text-white-50"><?php echo $total_pending; ?> pending</small>
                                </div>
                                <i class="fas fa-calendar-check"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-white-50">Classes</h6>
                                    <h2 class="text-white"><?php echo $total_classes; ?></h2>
                                </div>
                                <i class="fas fa-book"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%);">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-white-50">Teachers</h6>
                                    <h2 class="text-white"><?php echo $total_teachers; ?></h2>
                                </div>
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="stat-card" style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-white-50">Subscribers</h6>
                                    <h2 class="text-white"><?php echo $total_subscribers; ?></h2>
                                    <small class="text-white-50"><?php echo $total_contacts; ?> unread</small>
                                </div>
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Appointments -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="card-title mb-0">Recent Appointments</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Guardian</th>
                                                <th>Child</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($apt = $recent_appointments->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $apt['guardian_name']; ?></td>
                                                <td><?php echo $apt['child_name']; ?></td>
                                                <td><?php echo date('d M Y', strtotime($apt['created_at'])); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        echo $apt['status'] == 'pending' ? 'warning' : 
                                                            ($apt['status'] == 'confirmed' ? 'success' : 
                                                            ($apt['status'] == 'cancelled' ? 'danger' : 'info')); 
                                                    ?>">
                                                        <?php echo ucfirst($apt['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Contacts -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="card-title mb-0">Recent Messages</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Subject</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($contact = $recent_contacts->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $contact['name']; ?></td>
                                                <td><?php echo substr($contact['subject'] ?? 'No Subject', 0, 20); ?>...</td>
                                                <td><?php echo date('d M Y', strtotime($contact['created_at'])); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $contact['status'] == 'unread' ? 'danger' : 'success'; ?>">
                                                        <?php echo ucfirst($contact['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>