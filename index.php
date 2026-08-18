<?php
require __DIR__ . '/config/database.php';
$pageTitle = 'Premium Auto Care';

// Featured active garages in Mangalore, ranked by real customer ratings.
$shops = [];
try {
    $stmt = $pdo->query("SELECT s.id, s.shop_name, s.address, s.pincode, s.description, s.working_hours,
        COALESCE(ROUND(AVG(CASE WHEN f.status='visible' AND f.rating IS NOT NULL THEN f.rating END),1),0) AS avg_rating,
        COUNT(CASE WHEN f.status='visible' AND f.rating IS NOT NULL THEN f.id END) AS review_count
        FROM shops s
        LEFT JOIN feedback f ON f.shop_id = s.id
        WHERE s.status='active' AND (LOWER(s.address) LIKE '%mangalore%' OR s.pincode='575001')
        GROUP BY s.id
        ORDER BY avg_rating DESC, review_count DESC, s.shop_name ASC
        LIMIT 6");
    $shops = $stmt->fetchAll();

    if (!$shops) {
        $stmt = $pdo->query("SELECT s.id, s.shop_name, s.address, s.pincode, s.description, s.working_hours,
            COALESCE(ROUND(AVG(CASE WHEN f.status='visible' AND f.rating IS NOT NULL THEN f.rating END),1),0) AS avg_rating,
            COUNT(CASE WHEN f.status='visible' AND f.rating IS NOT NULL THEN f.id END) AS review_count
            FROM shops s LEFT JOIN feedback f ON f.shop_id=s.id
            WHERE s.status='active'
            GROUP BY s.id ORDER BY avg_rating DESC, review_count DESC, s.shop_name ASC LIMIT 6");
        $shops = $stmt->fetchAll();
    }

    $stmt = $pdo->query("SELECT f.message, f.rating, u.full_name, s.shop_name
        FROM feedback f
        JOIN users u ON u.id=f.user_id
        LEFT JOIN shops s ON s.id=f.shop_id
        WHERE f.status='visible'
        ORDER BY f.created_at DESC LIMIT 6");
    $reviews = $stmt->fetchAll();
} catch (Throwable $e) {
    $reviews = [];
}

$garageImages = [
    'https://images.unsplash.com/photo-1487754180451-c456f719a1fc?auto=format&fit=crop&w=1000&q=85',
    'https://images.unsplash.com/photo-1625047509248-ec889cbff17f?auto=format&fit=crop&w=1000&q=85',
    'https://images.unsplash.com/photo-1632823471565-1ecdf5c6f0f4?auto=format&fit=crop&w=1000&q=85',
    'https://images.unsplash.com/photo-1486006920555-c77dcf18193c?auto=format&fit=crop&w=1000&q=85',
    'https://images.unsplash.com/photo-1504222490345-c075b6008014?auto=format&fit=crop&w=1000&q=85',
    'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?auto=format&fit=crop&w=1000&q=85'
];

require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/landing.css">

<section class="lp-hero">
    <div class="lp-hero-glow"></div>
    <div class="container lp-hero-inner">
        <div class="row align-items-center g-5">
            <div class="col-xl-7">
                <div class="eyebrow mb-3">SMART ROADSIDE SERVICE PLATFORM</div>
                <h1>When the road stops.<br><span>MechPoint starts.</span></h1>
                <p class="lp-hero-text">Your vehicle breaks down in an unfamiliar place? Enter the PIN code or area name, discover nearby garages, compare services and ratings, and get back on the road.</p>
                <div class="lp-actions">
                    <a class="btn btn-danger btn-lg mp-btn" href="customer/login.php">Find a Garage <i class="bi bi-arrow-up-right ms-1"></i></a>
                    <a class="btn btn-outline-light btn-lg rounded-3" href="#services">Explore Services</a>
                </div>
                <div class="lp-trust-row">
                    <span><i class="bi bi-geo-alt-fill"></i> Search by PIN or area</span>
                    <span><i class="bi bi-star-fill"></i> Compare garage ratings</span>
                    <span><i class="bi bi-shield-check"></i> Secure booking</span>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="lp-search-card">
                    <div class="lp-search-label">NEED HELP ON THE ROAD?</div>
                    <h3>Find a nearby garage</h3>
                    <p>Tell us where you are and we'll help you find registered service providers in that area.</p>
                    <a href="customer/login.php" class="lp-location-box">
                        <span class="lp-location-icon"><i class="bi bi-geo-alt"></i></span>
                        <span><strong>Enter PIN code or area</strong><small>Example: 575001 or Mangalore</small></span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <div class="lp-mini-note"><i class="bi bi-info-circle"></i> Available garages are shown from the MechPoint network.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="lp-stats">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4"><div class="lp-stat"><strong>24/7</strong><span>Service request availability</span></div></div>
            <div class="col-md-4"><div class="lp-stat"><strong>3 Portals</strong><span>Customer, Garage and Admin</span></div></div>
            <div class="col-md-4"><div class="lp-stat"><strong>One Journey</strong><span>Search, booking, billing and payment</span></div></div>
        </div>
    </div>
</section>

<section id="services" class="section lp-section">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-7">
                <div class="eyebrow mb-2">SERVICES WE PROVIDE</div>
                <h2 class="section-title">Help for the moments<br>you need it most.</h2>
            </div>
            <div class="col-lg-5"><p class="section-subtitle mb-0">From a sudden breakdown to regular maintenance, connect with a suitable garage without wasting time searching in an unfamiliar place.</p></div>
        </div>
        <div class="row g-4">
            <?php
            $serviceCards = [
                ['bi-speedometer2','Engine Diagnostics','Find garages offering diagnostics for warning lights, engine problems and unusual vehicle behaviour.'],
                ['bi-wrench-adjustable','General Repairs','Get help with mechanical repairs and common vehicle problems.'],
                ['bi-circle','Tyre & Puncture','Find nearby assistance for punctures, tyres and wheel-related problems.'],
                ['bi-battery-charging','Battery Service','Get battery inspection, replacement and emergency assistance.'],
                ['bi-snow2','AC & Cooling','Connect with garages that provide AC and cooling-system service.'],
                ['bi-receipt','Billing & Payments','Receive digital bills, track payment status and complete service payments.']
            ];
            foreach ($serviceCards as $s): ?>
            <div class="col-md-6 col-lg-4"><div class="lp-service-card">
                <div class="lp-service-icon"><i class="bi <?= $s[0] ?>"></i></div>
                <h5><?= htmlspecialchars($s[1]) ?></h5>
                <p><?= htmlspecialchars($s[2]) ?></p>
            </div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="lp-garages lp-section pt-0">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <div class="eyebrow mb-2">TOP RATED IN MANGALORE</div>
                <h2 class="section-title">Trusted garages near you.</h2>
                <p class="section-subtitle mb-0">Explore active MechPoint garages in the Mangalore network. Ratings shown here come from visible customer feedback.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0"><a href="customer/login.php" class="lp-text-link">Find garages by location <i class="bi bi-arrow-up-right"></i></a></div>
        </div>
        <div class="row g-4">
            <?php if ($shops): foreach ($shops as $i => $shop): ?>
            <div class="col-md-6 col-xl-4">
                <article class="lp-garage-card">
                    <div class="lp-garage-image" style="background-image:url('<?= htmlspecialchars($garageImages[$i % count($garageImages)]) ?>')">
                        <span class="lp-garage-badge"><i class="bi bi-patch-check-fill"></i> Registered</span>
                        <span class="lp-rating"><i class="bi bi-star-fill"></i> <?= $shop['avg_rating'] > 0 ? htmlspecialchars($shop['avg_rating']) : 'New' ?></span>
                    </div>
                    <div class="lp-garage-body">
                        <div class="lp-garage-kicker">GARAGE</div>
                        <h3><?= htmlspecialchars($shop['shop_name']) ?></h3>
                        <p><?= htmlspecialchars($shop['description'] ?: 'Professional automotive repair and maintenance service center.') ?></p>
                        <div class="lp-garage-meta"><i class="bi bi-geo-alt"></i><?= htmlspecialchars($shop['address']) ?> · <?= htmlspecialchars($shop['pincode']) ?></div>
                        <div class="lp-garage-meta"><i class="bi bi-clock"></i><?= htmlspecialchars($shop['working_hours'] ?: 'Hours not specified') ?></div>
                        <div class="lp-garage-footer">
                            <span><?= (int)$shop['review_count'] ?> review<?= ((int)$shop['review_count'] === 1 ? '' : 's') ?></span>
                            <a href="customer/login.php">Book Service <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            </div>
            <?php endforeach; else: ?>
            <div class="col-12"><div class="lp-empty"><i class="bi bi-shop"></i><h4>More garages are coming soon.</h4><p>Registered Mangalore garages will appear here as they join the MechPoint network.</p></div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="lp-reviews lp-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow mb-2">CUSTOMER REVIEWS</div>
            <h2 class="section-title">Real experiences from the road.</h2>
            <p class="section-subtitle mx-auto">Customer feedback helps other drivers choose the right service provider.</p>
        </div>
        <div class="row g-4">
            <?php if ($reviews): foreach ($reviews as $review): ?>
            <div class="col-md-6 col-xl-4"><article class="lp-review-card">
                <div class="lp-stars"><?php for($r=1;$r<=5;$r++): ?><i class="bi <?= $r <= (int)$review['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i><?php endfor; ?></div>
                <p>“<?= htmlspecialchars($review['message']) ?>”</p>
                <div class="lp-review-author"><div class="lp-avatar"><?= strtoupper(substr($review['full_name'],0,1)) ?></div><div><strong><?= htmlspecialchars($review['full_name']) ?></strong><small><?= htmlspecialchars($review['shop_name'] ?: 'MechPoint customer') ?></small></div></div>
            </article></div>
            <?php endforeach; else: ?>
            <div class="col-12"><div class="lp-empty"><i class="bi bi-chat-quote"></i><h4>Be one of our first reviewers.</h4><p>Customer reviews and ratings will appear here after completed services are reviewed.</p></div></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="lp-how lp-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5"><div class="eyebrow mb-2">HOW MECHPOINT WORKS</div><h2 class="section-title">From breakdown to back on the road.</h2><p class="section-subtitle">A simple service journey designed for drivers who need help quickly in an unfamiliar location.</p></div>
            <div class="col-lg-7"><div class="lp-steps">
                <div class="lp-step"><b>01</b><div><h5>Search your location</h5><p>Enter a PIN code or area name to discover nearby registered garages.</p></div></div>
                <div class="lp-step"><b>02</b><div><h5>Choose your garage & service</h5><p>Compare garage details, ratings and available services, then select your vehicle and service.</p></div></div>
                <div class="lp-step"><b>03</b><div><h5>Track the service</h5><p>Your request moves from pending to accepted, in progress and completed.</p></div></div>
                <div class="lp-step"><b>04</b><div><h5>Bill, pay & review</h5><p>Receive your bill, make payment and share your experience with the garage.</p></div></div>
            </div></div>
        </div>
    </div>
</section>

<section class="lp-portals lp-section pt-0">
    <div class="container">
        <div class="lp-portal-wrap">
            <div class="row align-items-center g-4">
                <div class="col-lg-6"><div class="eyebrow mb-2">MECHPOINT PORTALS</div><h2 class="section-title mb-2">One platform.<br>Three workspaces.</h2><p class="section-subtitle mb-0">Customers, garages and administrators each get a dedicated login and workspace.</p></div>
                <div class="col-lg-6"><div class="row g-3">
                    <div class="col-md-4"><a class="lp-portal" href="customer/login.php"><i class="bi bi-person-circle"></i><strong>Customer</strong><span>Login / Register</span></a></div>
                    <div class="col-md-4"><a class="lp-portal" href="shop/login.php"><i class="bi bi-shop"></i><strong>Garage</strong><span>Shop Login</span></a></div>
                    <div class="col-md-4"><a class="lp-portal" href="admin/login.php"><i class="bi bi-shield-lock"></i><strong>Admin</strong><span>Admin Login</span></a></div>
                </div></div>
            </div>
        </div>
    </div>
</section>

<section class="lp-final-cta">
    <div class="container"><div class="lp-cta-inner">
        <div><div class="eyebrow mb-2">READY WHEN YOU ARE</div><h2>Don't stay stranded.</h2><p>Find a trusted garage around your location and keep your journey moving.</p></div>
        <a href="customer/login.php" class="btn btn-danger btn-lg mp-btn">Find a Garage <i class="bi bi-arrow-right ms-1"></i></a>
    </div></div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
