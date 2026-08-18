<?php
$pageTitle = 'Services';
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:150px;">
    <div class="container">
        <div class="eyebrow mb-2">Garage Services</div>
        <h1 class="section-title">Service categories.</h1>
        <div class="row g-4 mt-4">
            <?php foreach (['Routine Maintenance','Engine Diagnostics','Brake Inspection','Tyre & Puncture Repair','Electrical Repair','General Mechanical Repair'] as $name): ?>
            <div class="col-md-6 col-lg-4 reveal">
                <div class="service-card">
                    <div class="service-icon mb-4"><i class="bi bi-tools"></i></div>
                    <h5><?= htmlspecialchars($name) ?></h5>
                    <p class="text-secondary mb-0">Service availability and pricing will be managed by registered garages.</p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>