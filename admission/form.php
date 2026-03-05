<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DEBUG: Check current directory
echo "<!-- Current Directory: " . __DIR__ . " -->";

// Include config from include folder
$config_file = __DIR__ . '/includes/config.php';
session_start();
$success_message = '';
$error_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Student basic information
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
    $mother_name = mysqli_real_escape_string($conn, $_POST['mother_name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    
    // Handle image upload
    $target_dir = "uploads/images/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $image_name = time() . '_' . basename($_FILES["student_image"]["name"]);
    $target_file = $target_dir . $image_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if image file is actual image
    $check = getimagesize($_FILES["student_image"]["tmp_name"]);
    if ($check !== false) {
        if (move_uploaded_file($_FILES["student_image"]["tmp_name"], $target_file)) {
            // Insert student data into kider_preschool database
            $sql = "INSERT INTO students (name, father_name, mother_name, dob, gender, email, phone, address, course, image_path) 
                    VALUES ('$name', '$father_name', '$mother_name', '$dob', '$gender', '$email', '$phone', '$address', '$course', '$image_name')";
            
            if (mysqli_query($conn, $sql)) {
                $student_id = mysqli_insert_id($conn);
                
                // Handle document uploads
                $document_dir = "uploads/documents/";
                if (!file_exists($document_dir)) {
                    mkdir($document_dir, 0777, true);
                }
                
                // Upload multiple documents
                if (!empty($_FILES['documents']['name'][0])) {
                    $total_files = count($_FILES['documents']['name']);
                    
                    for ($i = 0; $i < $total_files; $i++) {
                        $document_name = $_FILES['documents']['name'][$i];
                        $document_tmp = $_FILES['documents']['tmp_name'][$i];
                        $document_size = $_FILES['documents']['size'][$i];
                        
                        // Generate unique name for document
                        $doc_unique_name = time() . '_' . $i . '_' . $document_name;
                        $doc_target = $document_dir . $doc_unique_name;
                        
                        // Allowed file types for preschool documents
                        $allowed = array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png');
                        $ext = strtolower(pathinfo($document_name, PATHINFO_EXTENSION));
                        
                        if (in_array($ext, $allowed) && $document_size < 5000000) { // 5MB max
                            if (move_uploaded_file($document_tmp, $doc_target)) {
                                $doc_sql = "INSERT INTO student_documents (student_id, document_name, document_path) 
                                           VALUES ('$student_id', '$document_name', '$doc_unique_name')";
                                mysqli_query($conn, $doc_sql);
                            }
                        }
                    }
                }
                
                $success_message = "🎉 Congratulations! Application submitted successfully!<br>
                                   Your Application ID: <strong>" . $student_id . "</strong><br>
                                   We will contact you soon for further process.";
            } else {
                $error_message = "Error: " . mysqli_error($conn);
            }
        } else {
            $error_message = "Sorry, there was an error uploading your image.";
        }
    } else {
        $error_message = "File is not an image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kider Preschool - Online Admission Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Comic Sans MS', 'Chalkboard SE', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #FF6B6B 0%, #4ECDC4 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 20px;
        }
        
        .header h1 {
            font-size: 48px;
            margin-bottom: 10px;
            text-shadow: 3px 3px 0 rgba(0,0,0,0.2);
        }
        
        .header .preschool-tag {
            font-size: 18px;
            background: #FFD93D;
            color: #333;
            padding: 5px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-top: 10px;
        }
        
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .form-section {
            margin-bottom: 30px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 20px;
            border-left: 8px solid #FF6B6B;
        }
        
        .form-section h2 {
            color: #FF6B6B;
            margin-bottom: 20px;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-section h2:before {
            content: '🎈';
            font-size: 28px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group.full-width {
            grid-column: span 2;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            color: #4ECDC4;
            font-weight: bold;
            font-size: 16px;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="tel"],
        select,
        textarea {
            width: 100%;
            padding: 15px;
            border: 3px solid #FFE66D;
            border-radius: 15px;
            font-size: 16px;
            font-family: 'Comic Sans MS', sans-serif;
            transition: all 0.3s;
        }
        
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #FF6B6B;
            box-shadow: 0 0 20px rgba(255, 107, 107, 0.2);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .file-input-container {
            position: relative;
            border: 4px dashed #4ECDC4;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            background: #f0f9ff;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .file-input-container:hover {
            background: #e6f3ff;
            border-color: #FF6B6B;
        }
        
        .file-input-container input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .file-input-container .icon {
            font-size: 50px;
            margin-bottom: 15px;
        }
        
        .file-input-container p {
            color: #666;
            font-size: 16px;
        }
        
        .radio-group {
            display: flex;
            gap: 30px;
            padding: 15px 0;
        }
        
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: #333;
        }
        
        .radio-group input[type="radio"] {
            width: 20px;
            height: 20px;
            accent-color: #FF6B6B;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #FF6B6B 0%, #4ECDC4 100%);
            color: white;
            border: none;
            padding: 20px 40px;
            border-radius: 50px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: transform 0.3s;
            margin-top: 20px;
            border: 4px solid white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .submit-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }
        
        .alert {
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            font-size: 16px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 3px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 3px solid #f5c6cb;
        }
        
        .preview-image {
            max-width: 150px;
            max-height: 150px;
            margin-top: 15px;
            border-radius: 20px;
            display: none;
            border: 4px solid #4ECDC4;
        }
        
        .btn-add-document {
            background: #4ECDC4;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 18px;
            margin-top: 15px;
            transition: background 0.3s;
            border: 2px solid white;
        }
        
        .btn-add-document:hover {
            background: #45b7b0;
        }
        
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-group.full-width {
                grid-column: span 1;
            }
            
            .header h1 {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎨 Kider Preschool 🎨</h1>
            <p>Where Little Minds Grow Big!</p>
            <div class="preschool-tag">Admission Open 2026-27</div>
        </div>
        
        <div class="form-container">
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" id="admissionForm">
                <!-- Child's Information -->
                <div class="form-section">
                    <h2>🧸 Child's Information</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Child's Full Name *</label>
                            <input type="text" name="name" required placeholder="e.g., Rohan Sharma">
                        </div>
                        
                        <div class="form-group">
                            <label>Date of Birth *</label>
                            <input type="date" name="dob" required max="<?php echo date('Y-m-d', strtotime('-2 years')); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Gender *</label>
                            <div class="radio-group">
                                <label>
                                    <input type="radio" name="gender" value="Male" required> 👦 Boy
                                </label>
                                <label>
                                    <input type="radio" name="gender" value="Female"> 👧 Girl
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Program Applying For *</label>
                            <select name="course" required>
                                <option value="">Select Program</option>
                                <option value="Playgroup">Playgroup (2-3 Years)</option>
                                <option value="Nursery">Nursery (3-4 Years)</option>
                                <option value="LKG">LKG (4-5 Years)</option>
                                <option value="UKG">UKG (5-6 Years)</option>
                                <option value="Daycare">Daycare (Full Day)</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Parents Information -->
                <div class="form-section">
                    <h2>👪 Parents Information</h2>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Father's Name *</label>
                            <input type="text" name="father_name" required placeholder="Enter father's name">
                        </div>
                        
                        <div class="form-group">
                            <label>Mother's Name *</label>
                            <input type="text" name="mother_name" required placeholder="Enter mother's name">
                        </div>
                        
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" required placeholder="parent@example.com">
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" required placeholder="9876543210" pattern="[0-9]{10}">
                        </div>
                        
                        <div class="form-group full-width">
                            <label>Residential Address *</label>
                            <textarea name="address" required placeholder="Enter your complete address"></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Child's Photo -->
                <div class="form-section">
                    <h2>📸 Child's Photograph</h2>
                    <div class="form-group full-width">
                        <div class="file-input-container">
                            <div class="icon">📷</div>
                            <p>Click to upload child's passport size photo</p>
                            <p style="font-size: 14px;">(JPG, PNG only | Max 2MB)</p>
                            <input type="file" name="student_image" accept="image/*" required onchange="previewImage(this)">
                        </div>
                        <img id="image_preview" class="preview-image" src="#" alt="Preview">
                    </div>
                </div>
                
                <!-- Documents Upload -->
                <div class="form-section">
                    <h2>📄 Documents</h2>
                    <p style="color: #666; margin-bottom: 15px;">Please upload birth certificate, vaccination record, etc.</p>
                    
                    <div id="documentsContainer">
                        <div class="file-input-container document-upload">
                            <div class="icon">📎</div>
                            <p>Click to upload document</p>
                            <p style="font-size: 14px;">(PDF, DOC, JPG | Max 5MB)</p>
                            <input type="file" name="documents[]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="handleDocumentUpload(this)">
                        </div>
                    </div>
                    
                    <button type="button" class="btn-add-document" onclick="addMoreDocuments()">
                        + Add Another Document
                    </button>
                    
                    <div id="uploadedDocuments" class="documents-list" style="margin-top: 20px;"></div>
                </div>
                
                <!-- Declaration -->
                <div class="form-section" style="background: #FFE66D;">
                    <label style="display: flex; align-items: center; gap: 15px; font-size: 18px;">
                        <input type="checkbox" required style="width: 20px; height: 20px;">
                        <span>I confirm that all information provided is correct. I understand that this is an application and admission is subject to seat availability.</span>
                    </label>
                </div>
                
                <button type="submit" class="submit-btn">🎉 Submit Application 🎉</button>
            </form>
        </div>
    </div>
    
    <script>
        let documentCount = 1;
        
        function previewImage(input) {
            const preview = document.getElementById('image_preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.style.display = 'block';
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function addMoreDocuments() {
            if (documentCount < 5) {
                documentCount++;
                const container = document.getElementById('documentsContainer');
                const newUpload = document.createElement('div');
                newUpload.className = 'file-input-container document-upload';
                newUpload.style.marginTop = '15px';
                newUpload.innerHTML = `
                    <div class="icon">📄</div>
                    <p>Document ${documentCount}</p>
                    <input type="file" name="documents[]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="handleDocumentUpload(this)">
                `;
                container.appendChild(newUpload);
            } else {
                alert('Maximum 5 documents allowed');
            }
        }
        
        function handleDocumentUpload(input) {
            const documentsList = document.getElementById('uploadedDocuments');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const docItem = document.createElement('div');
                docItem.className = 'document-item';
                docItem.style.cssText = 'background: #f0f9ff; padding: 10px; border-radius: 10px; margin-bottom: 5px; display: flex; justify-content: space-between; align-items: center;';
                docItem.innerHTML = `
                    <span>📁 ${file.name}</span>
                    <span style="color: #FF6B6B; cursor: pointer;" onclick="this.parentElement.remove()">❌ Remove</span>
                `;
                documentsList.appendChild(docItem);
            }
        }
        
        // Form validation
        document.getElementById('admissionForm').addEventListener('submit', function(e) {
            const phone = document.querySelector('input[name="phone"]').value;
            if (phone.length !== 10 || isNaN(phone)) {
                e.preventDefault();
                alert('Please enter a valid 10-digit mobile number');
            }
        });
    </script>
</body>
</html>