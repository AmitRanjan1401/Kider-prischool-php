<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $qualification = $_POST['qualification'] ?? '';
    $experience = $_POST['experience'] ?? '';
    
    // Validation
    $errors = [];
    
    if (empty($fullname)) {
        $errors[] = 'Full name is required';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($phone)) {
        $errors[] = 'Phone number is required';
    }
    
    if (empty($qualification)) {
        $errors[] = 'Qualification is required';
    }
    
    // File upload
    $resume_path = '';
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $upload_result = uploadFile($_FILES['resume'], 'resumes', ['pdf', 'doc', 'docx']);
        if ($upload_result['success']) {
            $resume_path = $upload_result['path'];
        } else {
            $errors[] = $upload_result['message'];
        }
    } else {
        $errors[] = 'Resume is required';
    }
    
    if (empty($errors)) {
        $conn = db();
        $fullname = $conn->real_escape_string($fullname);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);
        $qualification = $conn->real_escape_string($qualification);
        $experience = $conn->real_escape_string($experience);
        $resume_path = $conn->real_escape_string($resume_path);
        
        $sql = "INSERT INTO teacher_applications (fullname, email, phone, qualification, experience, resume_path) 
                VALUES ('$fullname', '$email', '$phone', '$qualification', '$experience', '$resume_path')";
        
        if ($conn->query($sql)) {
            setFlashMessage('Application submitted successfully! We will contact you soon.', 'success');
        } else {
            setFlashMessage('Something went wrong. Please try again.', 'danger');
        }
    } else {
        setFlashMessage(implode('<br>', $errors), 'danger');
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

function uploadFile($file, $folder, $allowed_types) {
    $target_dir = UPLOADS_PATH . $folder . '/';
    
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($file_extension, $allowed_types)) {
        return ['success' => false, 'message' => 'File type not allowed. Allowed: ' . implode(', ', $allowed_types)];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size too large. Maximum size: 5MB'];
    }
    
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'path' => 'uploads/' . $folder . '/' . $new_filename];
    } else {
        return ['success' => false, 'message' => 'Error uploading file'];
    }
}
?>
