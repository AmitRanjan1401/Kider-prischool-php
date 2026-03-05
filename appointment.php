<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$pageTitle = pageTitle('Make Appointment');
$classes = getClasses();

include 'includes/header.php';
?>

<!-- Page Header End -->
<div class="container-fluid py-5 page-header position-relative mb-5">
    <div class="container py-5">
        <h1 class="display-2 text-white animated slideInDown mb-4">Appointment</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Appointment</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<?php include 'sections/appointment-section.php'; ?>
<?php include 'includes/footer.php'; ?>