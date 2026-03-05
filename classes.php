<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$pageTitle = pageTitle('Our Classes');
$classes = getClasses(); // Get all classes

include 'includes/header.php';
?>

<!-- Page Header End -->
<div class="container-fluid py-5 page-header position-relative mb-5">
    <div class="container py-5">
        <h1 class="display-2 text-white animated slideInDown mb-4">Classes</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Classes</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Classes Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">School Classes</h1>
            <p>Eirmod sed ipsum dolor sit rebum labore magna erat. Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed rebum vero dolor duo.</p>
        </div>
        <div class="row g-4">
            <?php if(!empty($classes)): ?>
                <?php $delays = ['0.1s', '0.3s', '0.5s']; $index = 0; ?>
                <?php foreach($classes as $class): ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo $delays[$index % 3]; ?>">
                    <div class="classes-item">
                        <div class="bg-light rounded-circle w-75 mx-auto p-3">
                            <img class="img-fluid rounded-circle" src="<?php echo ASSETS_PATH; ?>img/<?php echo $class['image']; ?>" alt="">
                        </div>
                        <div class="bg-light rounded p-4 pt-5 mt-n5">
                            <a class="d-block text-center h3 mt-3 mb-4" href="class-details.php?id=<?php echo $class['id']; ?>"><?php echo $class['title']; ?></a>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle flex-shrink-0" src="<?php echo ASSETS_PATH; ?>img/<?php echo $class['teacher_image'] ?? 'user.jpg'; ?>" alt="" style="width: 45px; height: 45px;">
                                    <div class="ms-3">
                                        <h6 class="text-primary mb-1"><?php echo $class['teacher_name'] ?? 'Jhon Doe'; ?></h6>
                                        <small>Teacher</small>
                                    </div>
                                </div>
                                <!-- ✅ Price with Rupee Symbol -->
                                <span class="bg-primary text-white rounded-pill py-2 px-3">
                                    <i class="fas fa-rupee-sign me-1"></i><?php echo number_format($class['price'], 2); ?>
                                </span>
                            </div>
                            <div class="row g-1">
                                <div class="col-4">
                                    <div class="border-top border-3 border-primary pt-2">
                                        <h6 class="text-primary mb-1">Age:</h6>
                                        <small><?php echo $class['age_group']; ?></small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border-top border-3 border-success pt-2">
                                        <h6 class="text-success mb-1">Time:</h6>
                                        <small><?php echo $class['class_time']; ?></small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border-top border-3 border-warning pt-2">
                                        <h6 class="text-warning mb-1">Capacity:</h6>
                                        <small><?php echo $class['capacity']; ?> Kids</small>
                                    </div>
                                </div>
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
<!-- Classes End -->

<?php include 'sections/appointment-section.php'; ?>
<?php include 'includes/footer.php'; ?>