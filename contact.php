<?php
$pageTitle = 'Contact';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:150px;">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="eyebrow mb-2">Contact</div>
                <h1 class="section-title">Need garage assistance?</h1>
                <p class="section-subtitle mt-3">Use the platform to request a service or contact the administration team.</p>
            </div>
            <div class="col-lg-6">
                <div class="service-card">
                    <div class="mb-3"><label class="form-label">Name</label><input class="form-control bg-dark text-white border-secondary" type="text"></div>
                    <div class="mb-3"><label class="form-label">Email</label><input class="form-control bg-dark text-white border-secondary" type="email"></div>
                    <div class="mb-3"><label class="form-label">Message</label><textarea class="form-control bg-dark text-white border-secondary" rows="5"></textarea></div>
                    <button class="btn btn-danger mp-btn">Send Message</button>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>