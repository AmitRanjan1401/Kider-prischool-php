<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$pageTitle = pageTitle('Our online_admission');
$classes = getClasses(); // Get all classes

include 'includes/header.php';
?>
<!-- Page Header End -->
<div class="container-fluid py-5 page-header position-relative mb-5">
    <div class="container py-5">
        <h1 class="display-2 text-white animated slideInDown mb-4">Online_admission</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="admission/form.php">Student_Registasion</a></li>
                <li class="breadcrumb-item"><a href="#">Student Login</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page"></li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->