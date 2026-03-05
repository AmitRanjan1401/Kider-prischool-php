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

// ✅ UPDATE GENERAL SETTINGS
if (isset($_POST['update_general'])) {
    $settings = [
        'site_title' => $_POST['site_title'],
        'site_description' => $_POST['site_description'],
        'site_keywords' => $_POST['site_keywords']
    ];
    
    foreach($settings as $key => $value) {
        $value = $conn->real_escape_string($value);
        $conn->query("UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'");
    }
    
    header('Location: settings.php?tab=general&msg=updated');
    exit();
}

// ✅ UPDATE CONTACT SETTINGS
if (isset($_POST['update_contact'])) {
    $settings = [
        'contact_address' => $_POST['contact_address'],
        'contact_phone' => $_POST['contact_phone'],
        'contact_email' => $_POST['contact_email'],
        'contact_map' => $_POST['contact_map']
    ];
    
    foreach($settings as $key => $value) {
        $value = $conn->real_escape_string($value);
        $conn->query("UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'");
    }
    
    header('Location: settings.php?tab=contact&msg=updated');
    exit();
}

// ✅ UPDATE SOCIAL SETTINGS
if (isset($_POST['update_social'])) {
    $settings = [
        'facebook_url' => $_POST['facebook_url'],
        'twitter_url' => $_POST['twitter_url'],
        'instagram_url' => $_POST['instagram_url'],
        'youtube_url' => $_POST['youtube_url'],
        'linkedin_url' => $_POST['linkedin_url']
    ];
    
    foreach($settings as $key => $value) {
        $value = $conn->real_escape_string($value);
        $conn->query("UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'");
    }
    
    header('Location: settings.php?tab=social&msg=updated');
    exit();
}

// ✅ UPDATE EMAIL SETTINGS
if (isset($_POST['update_email'])) {
    $settings = [
        'smtp_host' => $_POST['smtp_host'],
        'smtp_port' => $_POST['smtp_port'],
        'smtp_user' => $_POST['smtp_user'],
        'smtp_pass' => $_POST['smtp_pass'],
        'admin_email' => $_POST['admin_email']
    ];
    
    foreach($settings as $key => $value) {
        $value = $conn->real_escape_string($value);
        $conn->query("UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'");
    }
    
    header('Location: settings.php?tab=email&msg=updated');
    exit();
}

// ✅ ADD NEW SETTING
if (isset($_POST['add_setting'])) {
    $key = $conn->real_escape_string($_POST['setting_key']);
    $value = $conn->real_escape_string($_POST['setting_value']);
    $group = $conn->real_escape_string($_POST['setting_group']);
    
    $conn->query("INSERT INTO settings (setting_key, setting_value, setting_group) 
                  VALUES ('$key', '$value', '$group')");
    
    header('Location: settings.php?tab=custom&msg=added');
    exit();
}

// ✅ DELETE SETTING
if (isset($_GET['delete_setting'])) {
    $id = intval($_GET['delete_setting']);
    $conn->query("DELETE FROM settings WHERE id = $id");
    header('Location: settings.php?tab=custom&msg=deleted');
    exit();
}

// Get current tab
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'general';

// Get all settings
$all_settings = [];
$result = $conn->query("SELECT * FROM settings");
while($row = $result->fetch_assoc()) {
    $all_settings[$row['setting_key']] = $row['setting_value'];
}

// Get custom settings
$custom_settings = $conn->query("SELECT * FROM settings WHERE setting_group = 'custom' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - <?php echo SITE_NAME; ?></title>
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
        .settings-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 500;
        }
        .nav-tabs .nav-link.active {
            color: #667eea;
            border-bottom: 2px solid #667eea;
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
                    <a href="subscribers.php"><i class="fas fa-users"></i> Subscribers</a>
                    <a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Settings</h2>
                    <div>
                        <span class="text-muted">Welcome, <?php echo $_SESSION['admin_name']; ?>!</span>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                            if($_GET['msg'] == 'updated') echo '<i class="fas fa-check-circle me-2"></i>Settings updated successfully!';
                            if($_GET['msg'] == 'added') echo '<i class="fas fa-plus-circle me-2"></i>Setting added successfully!';
                            if($_GET['msg'] == 'deleted') echo '<i class="fas fa-trash me-2"></i>Setting deleted successfully!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Settings Tabs -->
                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $tab == 'general' ? 'active' : ''; ?>" href="?tab=general">
                            <i class="fas fa-globe me-2"></i>General
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $tab == 'contact' ? 'active' : ''; ?>" href="?tab=contact">
                            <i class="fas fa-address-card me-2"></i>Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $tab == 'social' ? 'active' : ''; ?>" href="?tab=social">
                            <i class="fas fa-share-alt me-2"></i>Social Media
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $tab == 'email' ? 'active' : ''; ?>" href="?tab=email">
                            <i class="fas fa-envelope me-2"></i>Email
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $tab == 'custom' ? 'active' : ''; ?>" href="?tab=custom">
                            <i class="fas fa-plus-circle me-2"></i>Custom Settings
                        </a>
                    </li>
                </ul>
                
                <!-- General Settings -->
                <?php if($tab == 'general'): ?>
                <div class="settings-card">
                    <h4 class="mb-4">General Settings</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Site Title</label>
                            <input type="text" class="form-control" name="site_title" 
                                   value="<?php echo htmlspecialchars($all_settings['site_title'] ?? 'Kider Preschool'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Site Description</label>
                            <textarea class="form-control" name="site_description" rows="3"><?php echo htmlspecialchars($all_settings['site_description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Site Keywords</label>
                            <input type="text" class="form-control" name="site_keywords" 
                                   value="<?php echo htmlspecialchars($all_settings['site_keywords'] ?? ''); ?>">
                            <small class="text-muted">Separate keywords with commas</small>
                        </div>
                        
                        <button type="submit" name="update_general" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </form>
                </div>
                <?php endif; ?>
                
                <!-- Contact Settings -->
                <?php if($tab == 'contact'): ?>
                <div class="settings-card">
                    <h4 class="mb-4">Contact Information</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="contact_address" 
                                   value="<?php echo htmlspecialchars($all_settings['contact_address'] ?? '123 Street, Darbhanga'); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="contact_phone" 
                                       value="<?php echo htmlspecialchars($all_settings['contact_phone'] ?? '+91 6206855548'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="contact_email" 
                                       value="<?php echo htmlspecialchars($all_settings['contact_email'] ?? 'info@kider.com'); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Google Maps Embed URL</label>
                            <textarea class="form-control" name="contact_map" rows="3"><?php echo htmlspecialchars($all_settings['contact_map'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" name="update_contact" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </form>
                </div>
                <?php endif; ?>
                
                <!-- Social Media Settings -->
                <?php if($tab == 'social'): ?>
                <div class="settings-card">
                    <h4 class="mb-4">Social Media Links</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-facebook me-2 text-primary"></i>Facebook URL</label>
                            <input type="url" class="form-control" name="facebook_url" 
                                   value="<?php echo htmlspecialchars($all_settings['facebook_url'] ?? '#'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-twitter me-2 text-info"></i>Twitter URL</label>
                            <input type="url" class="form-control" name="twitter_url" 
                                   value="<?php echo htmlspecialchars($all_settings['twitter_url'] ?? '#'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-instagram me-2 text-danger"></i>Instagram URL</label>
                            <input type="url" class="form-control" name="instagram_url" 
                                   value="<?php echo htmlspecialchars($all_settings['instagram_url'] ?? '#'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-youtube me-2 text-danger"></i>YouTube URL</label>
                            <input type="url" class="form-control" name="youtube_url" 
                                   value="<?php echo htmlspecialchars($all_settings['youtube_url'] ?? '#'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="fab fa-linkedin me-2 text-primary"></i>LinkedIn URL</label>
                            <input type="url" class="form-control" name="linkedin_url" 
                                   value="<?php echo htmlspecialchars($all_settings['linkedin_url'] ?? '#'); ?>">
                        </div>
                        
                        <button type="submit" name="update_social" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </form>
                </div>
                <?php endif; ?>
                
                <!-- Email Settings -->
                <?php if($tab == 'email'): ?>
                <div class="settings-card">
                    <h4 class="mb-4">Email Configuration</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">SMTP Host</label>
                            <input type="text" class="form-control" name="smtp_host" 
                                   value="<?php echo htmlspecialchars($all_settings['smtp_host'] ?? 'smtp.gmail.com'); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SMTP Port</label>
                                <input type="text" class="form-control" name="smtp_port" 
                                       value="<?php echo htmlspecialchars($all_settings['smtp_port'] ?? '587'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Admin Email</label>
                                <input type="email" class="form-control" name="admin_email" 
                                       value="<?php echo htmlspecialchars($all_settings['admin_email'] ?? 'admin@kider.com'); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">SMTP Username</label>
                            <input type="text" class="form-control" name="smtp_user" 
                                   value="<?php echo htmlspecialchars($all_settings['smtp_user'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">SMTP Password</label>
                            <input type="password" class="form-control" name="smtp_pass" 
                                   value="<?php echo htmlspecialchars($all_settings['smtp_pass'] ?? ''); ?>">
                        </div>
                        
                        <button type="submit" name="update_email" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </form>
                </div>
                <?php endif; ?>
                
                <!-- Custom Settings -->
                <?php if($tab == 'custom'): ?>
                <div class="settings-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4>Custom Settings</h4>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSettingModal">
                            <i class="fas fa-plus me-2"></i>Add New Setting
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Setting Key</th>
                                    <th>Setting Value</th>
                                    <th>Group</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $custom_settings->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><code><?php echo $row['setting_key']; ?></code></td>
                                    <td><?php echo htmlspecialchars(substr($row['setting_value'], 0, 50)); ?></td>
                                    <td><?php echo $row['setting_group']; ?></td>
                                    <td>
                                        <a href="?delete_setting=<?php echo $row['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this setting?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Add Setting Modal -->
                <div class="modal fade" id="addSettingModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Custom Setting</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Setting Key</label>
                                        <input type="text" class="form-control" name="setting_key" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Setting Value</label>
                                        <input type="text" class="form-control" name="setting_value" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Group</label>
                                        <select class="form-control" name="setting_group">
                                            <option value="custom">Custom</option>
                                            <option value="general">General</option>
                                            <option value="contact">Contact</option>
                                            <option value="social">Social</option>
                                            <option value="email">Email</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="add_setting" class="btn btn-primary">Add Setting</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>