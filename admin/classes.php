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

// Handle file upload
function uploadImage($file, $old_image = null) {
    $target_dir = "../assets/img/classes/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Generate unique filename
    $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = time() . '_' . uniqid() . '.' . $extension;
    $target_file = $target_dir . $new_filename;
    
    // Check if image file is actual image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return ['success' => false, 'error' => 'File is not an image.'];
    }
    
    // Check file size (max 5MB)
    if ($file["size"] > 5000000) {
        return ['success' => false, 'error' => 'File is too large. Max 5MB allowed.'];
    }
    
    // Allow certain file formats
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($extension, $allowed_types)) {
        return ['success' => false, 'error' => 'Only JPG, JPEG, PNG, GIF & WEBP files are allowed.'];
    }
    
    // Upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        // Delete old image if exists
        if ($old_image && file_exists($target_dir . $old_image) && $old_image != 'classes-1.jpg') {
            unlink($target_dir . $old_image);
        }
        return ['success' => true, 'filename' => $new_filename];
    } else {
        return ['success' => false, 'error' => 'Error uploading file.'];
    }
}

// ✅ ADD NEW CLASS with image upload
if (isset($_POST['add'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $age_group = $conn->real_escape_string($_POST['age_group']);
    $class_time = $conn->real_escape_string($_POST['class_time']);
    $capacity = intval($_POST['capacity']);
    $price = floatval($_POST['price']);
    $teacher_id = !empty($_POST['teacher_id']) ? intval($_POST['teacher_id']) : 'NULL';
    $image = 'classes-1.jpg'; // Default image
    
    // Handle image upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_result = uploadImage($_FILES['image_file']);
        if ($upload_result['success']) {
            $image = $upload_result['filename'];
        } else {
            $error = $upload_result['error'];
        }
    }
    
    $sql = "INSERT INTO classes (title, description, age_group, class_time, capacity, price, teacher_id, image) 
            VALUES ('$title', '$description', '$age_group', '$class_time', $capacity, $price, $teacher_id, '$image')";
    
    if ($conn->query($sql)) {
        header('Location: classes.php?msg=added');
        exit();
    }
}

// ✅ UPDATE CLASS with image upload
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $age_group = $conn->real_escape_string($_POST['age_group']);
    $class_time = $conn->real_escape_string($_POST['class_time']);
    $capacity = intval($_POST['capacity']);
    $price = floatval($_POST['price']);
    $teacher_id = !empty($_POST['teacher_id']) ? intval($_POST['teacher_id']) : 'NULL';
    
    // Get old image
    $result = $conn->query("SELECT image FROM classes WHERE id = $id");
    $old_image = ($result && $result->num_rows > 0) ? $result->fetch_assoc()['image'] : null;
    
    // Handle image upload
    $image = $old_image; // Keep old image by default
    if (isset($_FILES['edit_image_file']) && $_FILES['edit_image_file']['error'] == 0) {
        $upload_result = uploadImage($_FILES['edit_image_file'], $old_image);
        if ($upload_result['success']) {
            $image = $upload_result['filename'];
        } else {
            $error = $upload_result['error'];
        }
    } elseif (isset($_POST['edit_image']) && !empty($_POST['edit_image'])) {
        // Use filename from input if provided
        $image = $conn->real_escape_string($_POST['edit_image']);
    }
    
    $sql = "UPDATE classes SET 
            title='$title', 
            description='$description', 
            age_group='$age_group', 
            class_time='$class_time', 
            capacity=$capacity, 
            price=$price, 
            teacher_id=$teacher_id, 
            image='$image' 
            WHERE id=$id";
    
    if ($conn->query($sql)) {
        header('Location: classes.php?msg=updated');
        exit();
    }
}

// ✅ DELETE CLASS with image deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get image before deleting record
    $result = $conn->query("SELECT image FROM classes WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $image = $result->fetch_assoc()['image'];
        // Delete image file if not default
        if ($image != 'classes-1.jpg') {
            $image_path = "../assets/img/classes/" . $image;
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
    }
    
    $conn->query("DELETE FROM classes WHERE id = $id");
    header('Location: classes.php?msg=deleted');
    exit();
}

// Get all classes with teacher names
$classes = $conn->query("SELECT c.*, t.name as teacher_name 
                         FROM classes c 
                         LEFT JOIN teachers t ON c.teacher_id = t.id 
                         ORDER BY c.id DESC");

// Get all teachers for dropdown
$teachers = $conn->query("SELECT id, name FROM teachers WHERE status = 'active' OR status IS NULL ORDER BY name");

// Get single class for edit via AJAX
$edit_class = null;
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    $result = $conn->query("SELECT * FROM classes WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $edit_class = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode($edit_class);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Classes - <?php echo SITE_NAME; ?></title>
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
        .class-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .modal-content {
            border-radius: 15px;
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
        .btn-close {
            filter: brightness(0) invert(1);
        }
        .rupee-symbol {
            font-size: 1.1em;
            font-weight: bold;
        }
        .image-preview {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            border: 2px dashed #ddd;
            margin-top: 10px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .image-preview-wrapper {
            text-align: center;
            margin-bottom: 15px;
        }
        .image-upload-label {
            cursor: pointer;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 5px;
            display: inline-block;
        }
        .image-upload-label:hover {
            background: #e9ecef;
        }
        .image-upload-label i {
            margin-right: 5px;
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
                    <a href="classes.php" class="active"><i class="fas fa-book"></i> Classes</a>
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
                    <h2>Manage Classes</h2>
                    <div>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="fas fa-plus me-2"></i>Add New Class
                        </button>
                    </div>
                </div>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                            if($_GET['msg'] == 'added') echo '<i class="fas fa-check-circle me-2"></i>Class added successfully!';
                            if($_GET['msg'] == 'updated') echo '<i class="fas fa-check-circle me-2"></i>Class updated successfully!';
                            if($_GET['msg'] == 'deleted') echo '<i class="fas fa-trash me-2"></i>Class deleted successfully!';
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Classes Table -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Teacher</th>
                                    <th>Age Group</th>
                                    <th>Time</th>
                                    <th>Capacity</th>
                                    <th>Price (₹)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($classes && $classes->num_rows > 0): ?>
                                    <?php while($row = $classes->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td>
                                            <img src="../assets/img/classes/<?php echo $row['image']; ?>" 
                                                 class="class-img" 
                                                 alt="<?php echo htmlspecialchars($row['title']); ?>"
                                                 onerror="this.src='../assets/img/classes/classes-1.jpg'">
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['teacher_name'] ?? 'Not Assigned'); ?></td>
                                        <td><?php echo $row['age_group']; ?></td>
                                        <td><?php echo $row['class_time']; ?></td>
                                        <td><?php echo $row['capacity']; ?> kids</td>
                                        <td><span class="rupee-symbol">₹</span> <?php echo number_format($row['price'], 2); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning edit-btn" 
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editModal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="?delete=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Delete this class?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                            <h5>No classes found</h5>
                                            <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#addModal">
                                                Add Your First Class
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

    <!-- ADD MODAL with Image Upload -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Age Group</label>
                                <input type="text" class="form-control" name="age_group" value="3-5 Years">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Class Time</label>
                                <input type="text" class="form-control" name="class_time" value="9-10 AM">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Capacity</label>
                                <input type="number" class="form-control" name="capacity" value="30">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="price" value="99.00">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Assign Teacher</label>
                                <select class="form-control" name="teacher_id">
                                    <option value="">-- Select Teacher --</option>
                                    <?php 
                                    if($teachers && $teachers->num_rows > 0) {
                                        $teachers->data_seek(0);
                                        while($t = $teachers->fetch_assoc()): 
                                    ?>
                                    <option value="<?php echo $t['id']; ?>"><?php echo $t['name']; ?></option>
                                    <?php 
                                        endwhile;
                                    } 
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Class Image</label>
                            <div class="image-preview-wrapper">
                                <div class="image-preview" id="addImagePreview" style="background-image: url('../assets/img/classes/classes-1.jpg');"></div>
                            </div>
                            <div class="input-group">
                                <input type="file" class="form-control" name="image_file" id="addImageFile" accept="image/*">
                                <label class="input-group-text" for="addImageFile">
                                    <i class="fas fa-upload"></i> Choose File
                                </label>
                            </div>
                            <small class="text-muted">Max size: 5MB. Allowed: JPG, JPEG, PNG, GIF, WEBP</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add" class="btn btn-primary">Add Class</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL with Image Upload -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data" id="editForm">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Title *</label>
                                <input type="text" class="form-control" name="title" id="edit_title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Age Group</label>
                                <input type="text" class="form-control" name="age_group" id="edit_age_group">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Class Time</label>
                                <input type="text" class="form-control" name="class_time" id="edit_class_time">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Capacity</label>
                                <input type="number" class="form-control" name="capacity" id="edit_capacity">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price (₹)</label>
                                <input type="number" step="0.01" class="form-control" name="price" id="edit_price">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Assign Teacher</label>
                                <select class="form-control" name="teacher_id" id="edit_teacher_id">
                                    <option value="">-- Select Teacher --</option>
                                    <?php 
                                    if($teachers && $teachers->num_rows > 0) {
                                        $teachers->data_seek(0);
                                        while($t = $teachers->fetch_assoc()): 
                                    ?>
                                    <option value="<?php echo $t['id']; ?>"><?php echo $t['name']; ?></option>
                                    <?php 
                                        endwhile;
                                    } 
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Current Image</label>
                            <div class="image-preview-wrapper">
                                <div class="image-preview" id="editImagePreview"></div>
                            </div>
                            <input type="hidden" name="edit_image" id="edit_image">
                            <div class="mt-2">
                                <label class="image-upload-label" for="editImageFile">
                                    <i class="fas fa-camera"></i> Change Image
                                </label>
                                <input type="file" class="d-none" name="edit_image_file" id="editImageFile" accept="image/*">
                            </div>
                            <small class="text-muted">Max size: 5MB. Allowed: JPG, JPEG, PNG, GIF, WEBP</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update" class="btn btn-primary">Update Class</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // Image preview for add modal
        $('#addImageFile').change(function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#addImagePreview').css('background-image', 'url(' + e.target.result + ')');
                }
                reader.readAsDataURL(file);
            } else {
                $('#addImagePreview').css('background-image', 'url(../assets/img/classes/classes-1.jpg)');
            }
        });
        
        // Image preview for edit modal
        $('#editImageFile').change(function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#editImagePreview').css('background-image', 'url(' + e.target.result + ')');
                }
                reader.readAsDataURL(file);
            }
        });
        
        // Edit button click handler
        $('.edit-btn').click(function() {
            var id = $(this).data('id');
            
            // Fetch class data via AJAX
            $.ajax({
                url: 'classes.php?edit_id=' + id,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    // Populate form fields
                    $('#edit_id').val(data.id);
                    $('#edit_title').val(data.title);
                    $('#edit_image').val(data.image);
                    $('#edit_description').val(data.description);
                    $('#edit_age_group').val(data.age_group);
                    $('#edit_class_time').val(data.class_time);
                    $('#edit_capacity').val(data.capacity);
                    $('#edit_price').val(data.price);
                    $('#edit_teacher_id').val(data.teacher_id);
                    
                    // Set image preview
                    $('#editImagePreview').css('background-image', 'url(../assets/img/classes/' + data.image + ')');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching class data:', error);
                    alert('Error loading class data. Please try again.');
                }
            });
        });
        
        // Reset form when modal is closed
        $('#addModal').on('hidden.bs.modal', function() {
            $(this).find('form')[0].reset();
            $('#addImagePreview').css('background-image', 'url(../assets/img/classes/classes-1.jpg)');
        });
    });
    </script>
</body>
</html>