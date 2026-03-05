<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$pageTitle = pageTitle('About Us');
include 'includes/header.php';
?>

<!-- Page Header -->
<div class="container-fluid py-5 page-header position-relative mb-5">
    <div class="container py-5">
        <h1 class="display-2 text-white animated slideInDown mb-4">About Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item text-white active">About Us</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- About Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="mb-4">Learn More About Our Work And Our Cultural Activities</h1>
                <p>Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet</p>
                <p class="mb-4">Stet no et lorem dolor et diam, amet duo ut dolore vero eos. No stet est diam rebum amet diam ipsum. Clita clita labore, dolor duo nonumy clita sit at, sed sit sanctus dolor eos, ipsum labore duo duo sit no sea diam. Et dolor et kasd ea. Eirmod diam at dolor est vero nonumy magna.</p>
                <div class="row g-4 align-items-center">
                    <div class="col-sm-6">
                        <a class="btn btn-primary rounded-pill py-3 px-5" href="about.php">Read More</a>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <img class="rounded-circle flex-shrink-0" src="<?php echo ASSETS_PATH; ?>img/user.jpg" alt="" style="width: 45px; height: 45px;">
                            <div class="ms-3">
                                <h6 class="text-primary mb-1">Amit Roy</h6>
                                <small>CEO & Founder</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 about-img wow fadeInUp" data-wow-delay="0.5s">
                <div class="row">
                    <div class="col-12 text-center">
                        <!-- ✅ FIX: YEH SAHI PATH HAI -->
                        <img class="img-fluid w-75 rounded-circle bg-light p-3" src="<?php echo ASSETS_PATH; ?>img/about-1.jpg" alt="">
                    </div>
                    <div class="col-6 text-start" style="margin-top: -150px;">
                        <!-- ✅ FIX: YEH SAHI PATH HAI -->
                        <img class="img-fluid w-100 rounded-circle bg-light p-3" src="<?php echo ASSETS_PATH; ?>img/about-2.jpg" alt="">
                    </div>
                    <div class="col-6 text-end" style="margin-top: -150px;">
                        <!-- ✅ FIX: YEH SAHI PATH HAI -->
                        <img class="img-fluid w-100 rounded-circle bg-light p-3" src="<?php echo ASSETS_PATH; ?>img/about-3.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- ❌ YEH HATANA HAI - duplicate include -->
<?php // include 'sections/about-section.php'; ?>

<?php include 'sections/call-to-action-section.php'; ?>
<?php include 'sections/team-section.php'; ?>

<?php include 'includes/footer.php'; ?>