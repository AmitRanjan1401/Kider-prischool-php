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

// ✅ ADD NEW TEACHER
if (isset($_POST['add'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $designation = $conn->real_escape_string($_POST['designation']);
    $qualification = $conn->real_escape_string($_POST['qualification']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $bio = $conn->real_escape_string($_POST['bio']);
    $image = $conn->real_escape_string($_POST['image']);
    $facebook = $conn->real_escape_string($_POST['facebook']);
    $twitter = $conn->real_escape_string($_POST['twitter']);
    $instagram = $conn->real_escape_string($_POST['instagram']);
    
    $sql = "INSERT INTO teachers (name, email, phone, designation, qualification, experience, bio, image, facebook, twitter, instagram) 
            VALUES ('$name', '$email', '$phone', '$designation', '$qualification', '$experience', '$bio', '$image', '$facebook', '$twitter', '$instagram')";
    
    if ($conn->query($sql)) {
        header('Location: teachers.php?msg=added');
        exit();
    }
}

// ✅ UPDATE TEACHER
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $designation = $conn->real_escape_string($_POST['designation']);
    $qualification = $conn->real_escape_string($_POST['qualification']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $bio = $conn->real_escape_string($_POST['bio']);
    $image = $conn->real_escape_string($_POST['image']);
    $facebook = $conn->real_escape_string($_POST['facebook']);
    $twitter = $conn->real_escape_string($_POST['twitter']);
    $instagram = $conn->real_escape_string($_POST['instagram']);
    
    $sql = "UPDATE teachers SET 
            name='$name', 
            email='$email', 
            phone='$phone', 
            designation='$designation', 
            qualification='$qualification', 
            experience='$experience', 
            bio='$bio', 
            image='$image', 
            facebook='$facebook', 
            twitter='$twitter', 
            instagram='$instagram' 
            WHERE id=$id";
    
    if ($conn->query($sql)) {
        header('Location: teachers.php?msg=updated');
        exit();
    }
}

// ✅ DELETE TEACHER
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM teachers WHERE id = $id");
    header('Location: teachers.php?msg=deleted');
    exit();
}

// Get all teachers
$teachers = $conn->query("SELECT * FROM teachers ORDER BY id DESC");

// Get single teacher for edit via AJAX
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    $result = $conn->query("SELECT * FROM teachers WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $edit_teacher = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($edit_teacher);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Teachers - <?php echo SITE_NAME; ?></title>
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
        .teacher-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-close {
            filter: brightness(0) invert(1);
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
                    <a href="teachers.php" class="active"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
                    <a href="contacts.php"><i class="fas fa-envelope"></i> Contacts</a>
                    <a href="subscribers.php"><i class="fas fa-users"></i> Subscribers</a>
                    <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Manage Teachers</h2>
                    <div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fas fa-plus me-2"></i>Add New Teacher
                        </button>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                            if($_GET['msg'] == 'added') echo '<i class="fas fa-check-circle me-2"></i>Teacher added successfully!';
                            if($_GET['msg'] == 'updated') echo '<i class="fas fa-check-circle me-2"></i>Teacher updated successfully!';
                            if($_GET['msg'] == 'deleted') echo '<i class="fas fa-trash me-2"></i>Teacher deleted successfully!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Teachers Table -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Designation</th>
                                    <th>Qualification</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($teachers && $teachers->num_rows > 0): ?>
                                    <?php while($row = $teachers->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td>
                                            <img src="<?php echo ASSETS_PATH; ?>img/<?php echo $row['image']; ?>" 
                                                 class="teacher-img" alt="">
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($row['designation']); ?></td>
                                        <td><?php echo htmlspecialchars($row['qualification']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning edit-btn" 
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editModal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="?delete=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Delete this teacher?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                                            <h5>No teachers found</h5>
                                            <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addModal">
                                                Add Your First Teacher
                                            </button>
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

    <!-- ADD MODAL -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Designation</label>
                                <input type="text" class="form-control" name="designation" value="Teacher">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Qualification</label>
                                <input type="text" class="form-control" name="qualification">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience</label>
                                <input type="text" class="form-control" name="experience">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" name="bio" rows="2"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image Filename</label>
                                <input type="text" class="form-control" name="image" value="team-1.jpg">
                                <small class="text-muted">File name in assets/img/ folder</small>
                            </div>
                        </div>
                        
                        <h6 class="mt-3">Social Media Links</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Facebook</label>
                                <input type="text" class="form-control" name="facebook">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Twitter</label>
                                <input type="text" class="form-control" name="twitter">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Instagram</label>
                                <input type="text" class="form-control" name="instagram">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add" class="btn btn-primary">Add Teacher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="editForm">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="name" id="edit_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" id="edit_email" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" id="edit_phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Designation</label>
                                <input type="text" class="form-control" name="designation" id="edit_designation">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Qualification</label>
                                <input type="text" class="form-control" name="qualification" id="edit_qualification">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience</label>
                                <input type="text" class="form-control" name="experience" id="edit_experience">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" name="bio" id="edit_bio" rows="2"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image Filename</label>
                                <input type="text" class="form-control" name="image" id="edit_image">
                            </div>
                        </div>
                        
                        <h6 class="mt-3">Social Media Links</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Facebook</label>
                                <input type="text" class="form-control" name="facebook" id="edit_facebook">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Twitter</label>
                                <input type="text" class="form-control" name="twitter" id="edit_twitter">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Instagram</label>
                                <input type="text" class="form-control" name="instagram" id="edit_instagram">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update" class="btn btn-primary">Update Teacher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // Edit button click handler
        $('.edit-btn').click(function() {
            var id = $(this).data('id');
            
            // Fetch teacher data via AJAX
            $.ajax({
                url: 'teachers.php?edit_id=' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    // Populate form fields
                    $('#edit_id').val(data.id);
                    $('#edit_name').val(data.name);
                    $('#edit_email').val(data.email);
                    $('#edit_phone').val(data.phone);
                    $('#edit_designation').val(data.designation);
                    $('#edit_qualification').val(data.qualification);
                    $('#edit_experience').val(data.experience);
                    $('#edit_bio').val(data.bio);
                    $('#edit_image').val(data.image);
                    $('#edit_facebook').val(data.facebook);
                    $('#edit_twitter').val(data.twitter);
                    $('#edit_instagram').val(data.instagram);
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching teacher data:', error);
                    alert('Error loading teacher data. Please try again.');
                }
            });
        });
    });
    </script>
</body>
</html>