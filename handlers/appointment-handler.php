<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $data = [
        'guardian_name' => $_POST['guardian_name'] ?? '',
        'guardian_email' => $_POST['guardian_email'] ?? '',
        'guardian_phone' => $_POST['guardian_phone'] ?? '',
        'child_name' => $_POST['child_name'] ?? '',
        'child_age' => $_POST['child_age'] ?? '',
        'message' => $_POST['message'] ?? ''
    ];
    
    // Validation
    $errors = [];
    
    if (empty($data['guardian_name'])) {
        $errors[] = 'Guardian name is required';
    }
    
    if (empty($data['guardian_email'])) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($data['guardian_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($data['child_name'])) {
        $errors[] = 'Child name is required';
    }
    
    if (empty($errors)) {
        if (createAppointment($data)) {
            setFlashMessage('Appointment request submitted successfully! We will contact you soon.', 'success');
        } else {
            setFlashMessage('Something went wrong. Please try again.', 'danger');
        }
    } else {
        setFlashMessage(implode('<br>', $errors), 'danger');
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
?>