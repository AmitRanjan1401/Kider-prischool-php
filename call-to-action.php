<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$pageTitle = pageTitle('Become A Teacher');
include 'includes/header.php';
?>

<!-- Page Header End -->
<div class="container-fluid py-5 page-header position-relative mb-5">
    <div class="container py-5">
        <h1 class="display-2 text-white animated slideInDown mb-4">Become A Teachers</h1>
        <nav aria-label="breadcrumb animated slideInDown">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Become A Teachers</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Page Header End -->

<!-- Call To Action Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="bg-light rounded">
            <div class="row g-0">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded" src="<?php echo ASSETS_PATH; ?>img/call-to-action.jpg" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <div class="h-100 d-flex flex-column justify-content-center p-5">
                        <h1 class="mb-4">Become A Teacher</h1>
                        <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos.
                            Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet
                        </p>
                        <form action="handlers/teacher-application.php" method="post" enctype="multipart/form-data">
                            <!-- ✅ 1MB MAX FILE SIZE HIDDEN FIELD - YEH LINE ADD KAREIN ✅ -->
                            <input type="hidden" name="MAX_FILE_SIZE" value="1048576" />
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="fullname" name="fullname" placeholder="Full Name" required>
                                        <label for="fullname">Full Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" class="form-control border-0" id="email" name="email" placeholder="Email" required>
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="phone" name="phone" placeholder="Phone" required>
                                        <label for="phone">Phone</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0" id="qualification" name="qualification" placeholder="Qualification" required>
                                        <label for="qualification">Qualification</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control border-0" placeholder="Experience" id="experience" name="experience" style="height: 100px" required></textarea>
                                        <label for="experience">Experience</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="resume" class="form-label">Upload Resume (Max 1MB)</label>
                                        <input class="form-control border-0" type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" required>
                                        <!-- ✅ CHOTI TEXT ADD KARDI HAI MAX SIZE KE LIYE ✅ -->
                                        <small class="text-muted">Allowed formats: PDF, DOC, DOCX. Maximum size: 1MB</small>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Submit Application</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Call To Action End -->