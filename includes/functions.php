<?php
require_once 'database.php';

// ============== SETTINGS FUNCTIONS ==============
function getSetting($key, $default = '') {
    $conn = db();
    $key = mysqli_real_escape_string($conn, $key);
    $result = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = '$key'");
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['setting_value'];
    }
    return $default;
}

// ============== TEACHER FUNCTIONS - YEH ADD KARO ==============
function getTeacher($id) {
    $conn = db();
    $id = intval($id);
    $result = mysqli_query($conn, "SELECT * FROM teachers WHERE id = $id");
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function getTeachers($limit = null) {
    $conn = db();
    $sql = "SELECT * FROM teachers WHERE status = 'active' ORDER BY id ASC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// ============== CLASSES FUNCTIONS ==============
function getClasses($limit = null) {
    $conn = db();
    $sql = "SELECT * FROM classes WHERE status = 'active' ORDER BY id ASC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    $result = mysqli_query($conn, $sql);
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

function getClass($id) {
    $conn = db();
    $id = intval($id);
    $result = mysqli_query($conn, "SELECT * FROM classes WHERE id = $id");
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// ============== APPOINTMENT FUNCTIONS ==============
function createAppointment($data) {
    $conn = db();
    
    $guardian_name = mysqli_real_escape_string($conn, $data['guardian_name']);
    $guardian_email = mysqli_real_escape_string($conn, $data['guardian_email']);
    $guardian_phone = mysqli_real_escape_string($conn, $data['guardian_phone'] ?? '');
    $child_name = mysqli_real_escape_string($conn, $data['child_name']);
    $child_age = intval($data['child_age'] ?? 0);
    $message = mysqli_real_escape_string($conn, $data['message'] ?? '');
    $class_id = isset($data['class_id']) && !empty($data['class_id']) ? intval($data['class_id']) : 'NULL';
    
    $sql = "INSERT INTO appointments (guardian_name, guardian_email, guardian_phone, child_name, child_age, class_id, message) 
            VALUES ('$guardian_name', '$guardian_email', '$guardian_phone', '$child_name', $child_age, $class_id, '$message')";
    
    return mysqli_query($conn, $sql);
}

// ============== CONTACT FUNCTIONS ==============
function saveContact($data) {
    $conn = db();
    
    $name = mysqli_real_escape_string($conn, $data['name']);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $phone = mysqli_real_escape_string($conn, $data['phone'] ?? '');
    $subject = mysqli_real_escape_string($conn, $data['subject'] ?? '');
    $message = mysqli_real_escape_string($conn, $data['message']);
    $ip = $_SERVER['REMOTE_ADDR'];
    
    $sql = "INSERT INTO contacts (name, email, phone, subject, message, ip_address) 
            VALUES ('$name', '$email', '$phone', '$subject', '$message', '$ip')";
    
    return mysqli_query($conn, $sql);
}

// ============== NEWSLETTER FUNCTIONS ==============
function subscribeNewsletter($email, $name = '') {
    $conn = db();
    $email = mysqli_real_escape_string($conn, $email);
    $name = mysqli_real_escape_string($conn, $name);
    
    $sql = "INSERT INTO newsletter_subscribers (email, name) VALUES ('$email', '$name')
            ON DUPLICATE KEY UPDATE status = 'active', name = VALUES(name)";
    
    return mysqli_query($conn, $sql);
}

// ============== FLASH MESSAGES ==============
function setFlashMessage($message, $type = 'success') {
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $type = $flash['type'];
        $message = $flash['message'];
        $alert_class = $type == 'success' ? 'alert-success' : 'alert-danger';
        $icon = $type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        return "<div class='alert $alert_class alert-dismissible fade show' role='alert'>
                    <i class='fa $icon me-2'></i>$message
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    return '';
}

// ============== PAGE TITLE ==============
function pageTitle($title) {
    return $title . ' - ' . getSetting('site_title', 'Kider Preschool');
}

// ============== ACTIVE MENU ==============
function isActive($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return $current_page == $page ? 'active' : '';
}

function isActiveDropdown($pages) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return in_array($current_page, $pages) ? 'active' : '';
}

// ============== SLUG FUNCTION ==============
function createSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}
?>