<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $data = [
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'subject' => $_POST['subject'] ?? '',
        'message' => $_POST['message'] ?? ''
    ];
    
    // Validation
    $errors = [];
    
    if (empty($data['name'])) {
        $errors[] = 'Name is required';
    }
    
    if (empty($data['email'])) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    if (empty($data['message'])) {
        $errors[] = 'Message is required';
    }
    
    if (empty($errors)) {
        if (saveContact($data)) {
            setFlashMessage('Your message has been sent successfully!', 'success');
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