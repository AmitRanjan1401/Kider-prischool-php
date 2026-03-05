<!-- Footer Start -->
<div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h3 class="text-white mb-4">Get In Touch</h3>
                <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i><?php echo getSetting('contact_address', '123 Street, Darbhanga'); ?></p>
                <p class="mb-2"><i class="fa fa-phone-alt me-3"></i><?php echo getSetting('contact_phone', '+91 6206855548'); ?></p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i><?php echo getSetting('contact_email', 'info@kider.com'); ?></p>
                <div class="d-flex pt-2">
                    <a class="btn btn-outline-light btn-social" href="<?php echo getSetting('twitter_url', '#'); ?>"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-light btn-social" href="<?php echo getSetting('facebook_url', '#'); ?>"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social" href="<?php echo getSetting('youtube_url', '#'); ?>"><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-outline-light btn-social" href="<?php echo getSetting('linkedin_url', '#'); ?>"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-3 col-md-6">
                <h3 class="text-white mb-4">Quick Links</h3>
                <a class="btn btn-link text-white-50" href="about.php">About Us</a>
                <a class="btn btn-link text-white-50" href="contact.php">Contact Us</a>
                <a class="btn btn-link text-white-50" href="classes.php">Our Classes</a>
                <a class="btn btn-link text-white-50" href="privacy-policy.php">Privacy Policy</a>
                <a class="btn btn-link text-white-50" href="terms-conditions.php">Terms & Condition</a>
            </div>
            
            <!-- Photo Gallery -->
            <div class="col-lg-3 col-md-6">
                <h3 class="text-white mb-4">Photo Gallery</h3>
                <div class="row g-2 pt-2">
                    <?php
                    if (function_exists('getClasses')) {
                        $gallery_classes = getClasses(6);
                        if (!empty($gallery_classes)):
                            foreach($gallery_classes as $class):
                    ?>
                    <div class="col-4">
                        <img class="img-fluid rounded bg-light p-1" src="<?php echo ASSETS_PATH; ?>img/<?php echo $class['image'] ?? 'default.jpg'; ?>" alt="<?php echo $class['title'] ?? 'Gallery Image'; ?>">
                    </div>
                    <?php 
                            endforeach;
                        else:
                            for($i = 1; $i <= 6; $i++):
                    ?>
                    <div class="col-4">
                        <img class="img-fluid rounded bg-light p-1" src="<?php echo ASSETS_PATH; ?>img/default-<?php echo $i; ?>.jpg" alt="Gallery">
                    </div>
                    <?php 
                            endfor;
                        endif;
                    }
                    ?>
                </div>
            </div>
            
            <!-- Newsletter -->
            <div class="col-lg-3 col-md-6">
                <h3 class="text-white mb-4">Newsletter</h3>
                <p>Subscribe to get updates on our latest offers and events!</p>
                <form action="handlers/newsletter-handler.php" method="post">
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="email" name="email" placeholder="Your email" required>
                        <button type="submit" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">Sign Up</button>
                    </div>
                    <?php if(isset($_SESSION['newsletter_success'])): ?>
                        <small class="text-success mt-2 d-block"><?php echo $_SESSION['newsletter_success']; unset($_SESSION['newsletter_success']); ?></small>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Copyright -->
    <div class="container">
        <div class="copyright">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <?php echo date('Y'); ?> <a class="border-bottom" href="<?php echo SITE_URL; ?>"><?php echo getSetting('site_title', 'Kider'); ?></a>. All Rights Reserved. 
                    <br class="d-sm-none"> Designed By AMIT RANJAN <a class="border-bottom" href="" target="_blank">HTML Codex</a>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-menu">
                        <a href="index.php">Home</a>
                        <a href="cookies.php">Cookies</a>
                        <a href="help.php">Help</a>
                        <a href="faqs.php">FAQs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

<!-- ===== JAVASCRIPT LIBRARIES - CDN ===== -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

<!-- Template Javascript -->
<script src="<?php echo ASSETS_PATH; ?>js/main.js"></script>

<!-- ===== CAROUSEL INITIALIZATION ===== -->
<script>
$(document).ready(function() {
    // Initialize WOW
    if (typeof WOW !== 'undefined') {
        new WOW().init();
    }
    
    // Header Carousel - YEH SLIDE KO SCROLL KAREGA
    if ($(".header-carousel").length > 0 && typeof $.fn.owlCarousel !== 'undefined') {
        $(".header-carousel").owlCarousel({
            items: 1,
            loop: true,
            margin: 0,
            nav: true,
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            autoplaySpeed: 1000,
            navText: [
                '<i class="fa fa-chevron-left"></i>',
                '<i class="fa fa-chevron-right"></i>'
            ]
        });
        console.log('Owl Carousel initialized successfully');
    } else {
        console.log('Owl Carousel not found or header-carousel missing');
    }
});

// Back to top button
$(window).scroll(function() {
    if ($(this).scrollTop() > 100) {
        $('.back-to-top').fadeIn('slow');
    } else {
        $('.back-to-top').fadeOut('slow');
    }
});

$('.back-to-top').click(function() {
    $('html, body').animate({ scrollTop: 0 }, 1500);
    return false;
});
</script>

</body>
</html>