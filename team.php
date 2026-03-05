<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$pageTitle = pageTitle('Our Teachers');
$teachers = getTeachers(); // Get all teachers

include 'includes/header.php';
?>

<!-- Page Header End -->
<div class="container-fluid py-5 page-header position-relative mb-5">
    <div class="container py-5">
        <h1 class="display-2 text-white animated slideInDown mb-4">Teachers</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Teachers</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Team Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">Popular Teachers</h1>
            <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit
                eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
        </div>
        <div class="row g-4">
            <?php if(!empty($teachers)): ?>
                <?php $delays = ['0.1s', '0.3s', '0.5s']; $index = 0; ?>
                <?php foreach($teachers as $teacher): ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo $delays[$index % 3]; ?>">
                    <div class="team-item position-relative">
                        <img class="img-fluid rounded-circle w-75" src="<?php echo ASSETS_PATH; ?>img/<?php echo $teacher['image']; ?>" alt="">
                        <div class="team-text">
                            <h3><?php echo $teacher['name']; ?></h3>
                            <p><?php echo $teacher['designation']; ?></p>
                            <div class="d-flex align-items-center">
                                <a class="btn btn-square btn-primary mx-1" href="<?php echo $teacher['facebook'] ?? '#'; ?>"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href="<?php echo $teacher['twitter'] ?? '#'; ?>"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href="<?php echo $teacher['instagram'] ?? '#'; ?>"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $index++; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Team End -->

<?php include 'includes/footer.php'; ?>