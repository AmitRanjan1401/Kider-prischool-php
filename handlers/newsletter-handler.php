<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $email = $_POST['email'] ?? '';
    $name = $_POST['name'] ?? '';
    
    if (empty($email)) {
        setFlashMessage('Email is required', 'danger');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlashMessage('Invalid email format', 'danger');
    } else {
        if (subscribeNewsletter($email, $name)) {
            setFlashMessage('Successfully subscribed to newsletter!', 'success');
        } else {
            setFlashMessage('Something went wrong. Please try again.', 'danger');
        }
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
?>