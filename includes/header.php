<?php
require_once 'config.php';
require_once 'database.php';
require_once 'functions.php';

$pageTitle = $pageTitle ?? getSetting('site_title', 'Kider Preschool');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php echo $pageTitle; ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="<?php echo getSetting('site_keywords', ''); ?>" name="keywords">
    <meta content="<?php echo getSetting('site_description', ''); ?>" name="description">

    <!-- Favicon -->
    <link href="<?php echo ASSETS_PATH; ?>img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@600&family=Lobster+Two:wght@700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- ===== CDN LIBRARIES - YEH FILES EXIST KARTI HAIN ===== -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo ASSETS_PATH; ?>css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?php echo ASSETS_PATH; ?>css/style.css" rel="stylesheet">
    
    <style>
        /* Fallback CSS agar external images na mile */
        .page-header {
            background: linear-gradient(rgba(0, 0, 0, .2), rgba(0, 0, 0, .2)), url('<?php echo ASSETS_PATH; ?>img/carousel-1.jpg') center center no-repeat;
            background-size: cover;
        }
        
        .header-carousel::before,
        .page-header::before {
            background: url('<?php echo ASSETS_PATH; ?>img/bg-header-top.png') center center repeat-x !important;
        }
        
        .header-carousel::after,
        .page-header::after {
            background: url('<?php echo ASSETS_PATH; ?>img/bg-header-bottom.png') center center repeat-x !important;
        }
    </style>
</head>

<body>
    <div class="container-fluid bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center" style="display: none !important;">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->
        
        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top px-4 px-lg-5 py-lg-0">
            <a href="<?php echo SITE_URL; ?>/index.php" class="navbar-brand">
                <h1 class="m-0 text-primary"><i class="fa fa-book-reader me-3"></i>Kider</h1>
            </a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav mx-auto">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="nav-item nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
                    <a href="<?php echo SITE_URL; ?>/about.php" class="nav-item nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About Us</a>
                    <a href="<?php echo SITE_URL; ?>/classes.php" class="nav-item nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'classes.php' ? 'active' : ''; ?>">Classes</a>
                    <a href="<?php echo SITE_URL; ?>/online_admission.php" class="nav-item nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'online_admission.php' ? 'active' : ''; ?>">Online Admission</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu rounded-0 rounded-bottom border-0 shadow-sm m-0">
                            <a href="<?php echo SITE_URL; ?>/team.php" class="dropdown-item">Popular Teachers</a>
                            <a href="<?php echo SITE_URL; ?>/call-to-action.php" class="dropdown-item">Become A Teachers</a>
                            <a href="<?php echo SITE_URL; ?>/appointment.php" class="dropdown-item">Make Appointment</a>
                        </div>
                    </div>
                    <a href="<?php echo SITE_URL; ?>/contact.php" class="nav-item nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact Us</a>
                </div>
                <a href="admin/login.php" class="btn btn-primary rounded-pill px-3 d-none d-lg-block">
                  <i class="fas fa-user-shield me-2"></i>Admin Login</a>
            </div>
        </nav>
        <!-- Navbar End -->
        
        <!-- Flash Message Display -->
        <?php echo displayFlashMessage(); ?>