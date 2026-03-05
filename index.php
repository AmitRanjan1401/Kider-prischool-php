<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$pageTitle = pageTitle('Home');
$classes = getClasses(6);      // Classes section ke liye
$teachers = getTeachers(3);    // Team section ke liye
$slides = [
    [
        'image' => 'carousel-1.jpg',
        'title' => 'The Best Kindergarten School For Your Child',
        'description' => 'Vero elitr justo clita lorem. Ipsum dolor at sed stet sit diam no. Kasd rebum ipsum et diam justo clita et kasd rebum sea elitr.'
    ],
    [
        'image' => 'carousel-2.jpg',
        'title' => 'Make A Brighter Future For Your Child',
        'description' => 'Vero elitr justo clita lorem. Ipsum dolor at sed stet sit diam no. Kasd rebum ipsum et diam justo clita et kasd rebum sea elitr.'
    ]
];

include 'includes/header.php';
?>

<!-- ========== SECTION 1: CAROUSEL (index.php ka) ========== -->
<div class="container-fluid p-0 mb-5">
    <div class="owl-carousel header-carousel position-relative">
        <?php foreach($slides as $slide): ?>
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" src="<?php echo ASSETS_PATH; ?>img/<?php echo $slide['image']; ?>" alt="">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, .2);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-10 col-lg-8">
                            <h1 class="display-2 text-white animated slideInDown mb-4"><?php echo $slide['title']; ?></h1>
                            <p class="fs-5 fw-medium text-white mb-4 pb-2"><?php echo $slide['description']; ?></p>
                            <a href="about.php" class="btn btn-primary rounded-pill py-sm-3 px-sm-5 me-3 animated slideInLeft">Learn More</a>
                            <a href="classes.php" class="btn btn-dark rounded-pill py-sm-3 px-sm-5 animated slideInRight">Our Classes</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ========== SECTION 2: ABOUT US (about.php se) ========== -->
<?php include 'sections/about-section.php'; ?>

<!-- ========== SECTION 3: CALL TO ACTION (call-to-action.php se) ========== -->
<?php include 'sections/call-to-action-section.php'; ?>

<!-- ========== SECTION 4: CLASSES (classes.php se) ========== -->
<?php include 'sections/classes-section.php'; ?>

<!-- ========== SECTION 5: APPOINTMENT (appointment.php se) ========== -->
<?php include 'sections/appointment-section.php'; ?>

<!-- ========== SECTION 6: TEAM (team.php se) ========== -->
<?php include 'sections/team-section.php'; ?>

<!-- ========== SECTION 7: CONTACT (contact.php se) ========== -->
<?php include 'sections/contact-section.php'; ?>

<?php include 'includes/footer.php'; ?>