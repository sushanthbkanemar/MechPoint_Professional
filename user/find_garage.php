<?php

require __DIR__ . '/../config/auth.php';
require_role('user');

require __DIR__ . '/../config/database.php';

$pageTitle = 'Find a Garage';

$search = trim($_GET['search'] ?? '');

$shops = [];

/*
|--------------------------------------------------------------------------
| IMPORTANT
| Do NOT show garages when the page is opened.
| Garages appear only after the customer searches.
|--------------------------------------------------------------------------
*/

if ($search !== '') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM shops
        WHERE status = 'active'
        AND (
            pincode = :pincode
            OR address LIKE :area
            OR shop_name LIKE :shop
        )
        ORDER BY id DESC
    ");

    $stmt->execute([
        ':pincode' => $search,
        ':area'    => '%' . $search . '%',
        ':shop'    => '%' . $search . '%'
    ]);

    $shops = $stmt->fetchAll();
}


/*
|--------------------------------------------------------------------------
| Get services for each garage
|--------------------------------------------------------------------------
*/

$shopServices = [];

if (!empty($shops)) {

    $serviceStmt = $pdo->prepare("
        SELECT
            ss.shop_id,
            sv.service_name,
            ss.amount
        FROM shop_services ss
        INNER JOIN services sv
            ON sv.id = ss.service_id
        WHERE ss.shop_id = ?
    ");

    foreach ($shops as $shop) {

        $serviceStmt->execute([
            $shop['id']
        ]);

        $shopServices[$shop['id']] =
            $serviceStmt->fetchAll();
    }
}


require __DIR__ . '/../includes/header.php';
?>

<style>

/* =========================================================
   FIND GARAGE PAGE
========================================================= */

.customer-page {
    padding-top: 110px !important;
    padding-bottom: 80px;
}


/* =========================================================
   PAGE HEADER
========================================================= */

.customer-head {
    margin-bottom: 35px;
}

.customer-head h1 {
    margin-top: 8px;
    margin-bottom: 12px;
}

.customer-head p {
    margin: 0;
    color: #9ca3af;
    font-size: 16px;
}


/* =========================================================
   SEARCH BOX
========================================================= */

.garage-search-box {

    background: #11161f;

    border: 1px solid rgba(255,255,255,.10);

    border-radius: 18px;

    padding: 24px;

    margin-bottom: 45px;

    box-shadow:
        0 15px 40px rgba(0,0,0,.20);
}

.search-content {

    display: flex;

    align-items: flex-end;

    gap: 18px;
}

.search-icon {

    width: 56px;
    height: 56px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;

    background: rgba(239,53,69,.12);

    font-size: 25px;
}

.search-input-wrapper {

    flex: 1;
}

.search-input-wrapper label {

    display: block;

    margin-bottom: 8px;

    font-size: 13px;

    font-weight: 700;

    color: #b8c0cc;
}

.search-input-wrapper input {

    width: 100%;

    height: 56px;

    padding: 0 16px;

    background: #090c11;

    border: 1px solid rgba(255,255,255,.12);

    border-radius: 10px;

    color: white;

    font-size: 15px;

    outline: none;
}

.search-input-wrapper input::placeholder {

    color: #667080;
}

.search-input-wrapper input:focus {

    border-color: #ef3545;

    box-shadow:
        0 0 0 3px rgba(239,53,69,.10);
}

.search-button {

    height: 56px;

    padding: 0 25px;

    white-space: nowrap;
}


/* =========================================================
   RESULT TITLE
========================================================= */

.search-result-heading {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 25px;
}

.search-result-heading h2 {

    margin: 5px 0 0;

    font-size: 28px;
}

.search-result-heading p {

    margin: 8px 0 0;

    color: #8f98a7;
}


/* =========================================================
   GARAGE GRID
========================================================= */

.garage-grid {

    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 25px;
}


/* =========================================================
   GARAGE CARD
========================================================= */

.garage-card {

    overflow: hidden;

    background: #11161f;

    border: 1px solid rgba(255,255,255,.09);

    border-radius: 20px;

    transition: .25s ease;
}

.garage-card:hover {

    transform: translateY(-5px);

    border-color:
        rgba(239,53,69,.45);

    box-shadow:
        0 20px 50px rgba(0,0,0,.30);
}


/* =========================================================
   GARAGE IMAGE
========================================================= */

.garage-image-wrapper {

    width: 100%;

    height: 230px;

    overflow: hidden;

    position: relative;

    background: #080b10;
}

.garage-image {

    width: 100%;

    height: 100%;

    display: block;

    object-fit: cover;
}

.garage-status {

    position: absolute;

    top: 15px;

    right: 15px;

    padding: 7px 12px;

    border-radius: 20px;

    background: rgba(4,15,10,.90);

    color: #62e49a;

    font-size: 12px;

    font-weight: 700;
}


/* =========================================================
   CARD CONTENT
========================================================= */

.garage-card-content {

    padding: 25px;
}

.garage-title-row {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 15px;
}

.garage-title-row h2 {

    margin: 6px 0 0;

    font-size: 24px;
}

.garage-rating {

    flex-shrink: 0;

    padding: 8px 12px;

    border-radius: 9px;

    background: rgba(255,193,7,.10);

    color: #ffc107;

    font-size: 14px;

    font-weight: 700;
}

.garage-description {

    margin: 15px 0 0;

    color: #9ca3af;

    line-height: 1.6;
}


/* =========================================================
   GARAGE INFORMATION
========================================================= */

.garage-info {

    display: grid;

    gap: 10px;

    margin-top: 20px;

    color: #b7bfca;

    font-size: 14px;
}


/* =========================================================
   SERVICES
========================================================= */

.garage-services {

    margin-top: 22px;

    padding-top: 20px;

    border-top:
        1px solid rgba(255,255,255,.08);
}

.service-heading {

    margin-bottom: 12px;

    font-size: 13px;

    font-weight: 700;

    color: #e5e7eb;
}

.service-list {

    display: flex;

    flex-wrap: wrap;

    gap: 8px;
}

.service-tag {

    padding: 7px 10px;

    border-radius: 8px;

    background: rgba(239,53,69,.08);

    border: 1px solid rgba(239,53,69,.14);

    color: #d7dce5;

    font-size: 12px;
}


/* =========================================================
   BOOK BUTTON
========================================================= */

.garage-actions {

    margin-top: 22px;
}

.garage-book-btn {

    width: 100%;

    padding: 12px;

    text-align: center;
}


/* =========================================================
   BEFORE SEARCH
========================================================= */

.search-start {

    text-align: center;

    padding: 70px 25px;

    background: #11161f;

    border: 1px solid rgba(255,255,255,.08);

    border-radius: 20px;
}

.search-start-icon {

    font-size: 45px;

    margin-bottom: 15px;
}

.search-start h2 {

    margin-bottom: 10px;
}

.search-start p {

    max-width: 650px;

    margin: auto;

    color: #8f98a7;

    line-height: 1.7;
}


/* =========================================================
   NO RESULTS
========================================================= */

.no-garage-result {

    text-align: center;

    padding: 70px 25px;

    background: #11161f;

    border: 1px solid rgba(255,255,255,.08);

    border-radius: 20px;
}

.no-garage-result-icon {

    font-size: 45px;

    margin-bottom: 15px;
}

.no-garage-result p {

    color: #8f98a7;

    line-height: 1.7;
}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width: 900px) {

    .garage-grid {

        grid-template-columns: 1fr;
    }

}

@media(max-width: 650px) {

    .customer-page {

        padding-top: 95px !important;
    }

    .search-content {

        flex-direction: column;

        align-items: stretch;
    }

    .search-icon {

        display: none;
    }

    .search-button {

        width: 100%;
    }

    .search-result-heading {

        align-items: flex-start;

        flex-direction: column;

        gap: 15px;
    }

}

</style>


<section class="customer-page">

<div class="container">

    <!-- =====================================================
         HEADER
    ====================================================== -->

<div class="customer-head" style="position:relative; width:100%; min-height:90px;">

    <div>
        <div class="eyebrow">
            EMERGENCY GARAGE FINDER
        </div>

        <h1 style="
            font-size: 4.8rem !important;
            font-weight: 900 !important;
            line-height: 0.95 !important;
            letter-spacing: -0.065em !important;
            margin: 0.45rem 0 0.7rem !important;
        ">
            Find a Garage Near You
        </h1>

        <p>
            Stranded in an unfamiliar place?
            Enter your PIN code or area name to find nearby garages.
        </p>
    </div>

    <a href="index.php"
       class="btn btn-outline-light rounded-3"
       style="position:absolute; right:0; top:0; margin:0; z-index:10;">
        ← Dashboard
    </a>

</div>


    <!-- =====================================================
         SEARCH
    ====================================================== -->

    <div class="garage-search-box">

        <form
            method="GET"
            action="find_garage.php"
        >

            <div class="search-content">

                <div class="search-icon">
                    🔍
                </div>

                <div class="search-input-wrapper">

                    <label for="search">
                        Enter PIN Code or Area
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="<?= htmlspecialchars($search) ?>"
                        placeholder="Example: 575001 or Mangalore"
                    >

                </div>

                <button
                    type="submit"
                    class="btn btn-danger search-button"
                >
                    Find Garages →
                </button>

            </div>

        </form>

    </div>


    <?php if ($search === ''): ?>

        <!-- =================================================
             BEFORE SEARCH
        ================================================== -->

        <div class="search-start">

            <div class="search-start-icon">
                📍
            </div>

            <h2>
                Find a garage when you need one
            </h2>

            <p>
                Enter the PIN code or area where your vehicle
                has stopped. MechPoint will show registered
                garages available in that location.
            </p>

        </div>


    <?php elseif (!empty($shops)): ?>

        <!-- =================================================
             RESULTS
        ================================================== -->

        <div class="search-result-heading">

            <div>

                <div class="mini-label">
                    SEARCH RESULTS
                </div>

                <h2>
                    Garages near
                    <?= htmlspecialchars($search) ?>
                </h2>

                <p>
                    <?= count($shops) ?>
                    garage(s) found in this area.
                </p>

            </div>

            <a
                href="find_garage.php"
                class="btn btn-outline-light"
            >
                Clear Search
            </a>

        </div>


        <div class="garage-grid">

            <?php foreach ($shops as $s): ?>

                <?php

                /*
                |--------------------------------------------------------------------------
                | IMAGE
                |--------------------------------------------------------------------------
                */

$image = trim($s['image'] ?? '');

if ($image !== '') {

    /*
     * If database already contains a complete URL/path
     */
    if (
        str_starts_with($image, 'http://') ||
        str_starts_with($image, 'https://')
    ) {

        $imagePath = $image;

    } else {

        /*
         * Garage images are stored here:
         * assets/uploads/garages/
         */
        $imagePath =
            '../assets/uploads/garages/' . basename($image);
    }

} else {

    $imagePath =
        '../assets/images/default-garage.jpg';
}

                /*
                |--------------------------------------------------------------------------
                | RATING
                |--------------------------------------------------------------------------
                */

                $rating = $s['rating']
                    ?? $s['average_rating']
                    ?? $s['shop_rating']
                    ?? 0;

                $rating =
                    number_format((float)$rating, 1);


                /*
                |--------------------------------------------------------------------------
                | SERVICES
                |--------------------------------------------------------------------------
                */

                $services =
                    $shopServices[$s['id']] ?? [];

                ?>


                <article class="garage-card">


                    <!-- IMAGE -->

                    <div class="garage-image-wrapper">

                        <img
                            src="<?= htmlspecialchars($imagePath) ?>"
                            alt="<?= htmlspecialchars($s['shop_name']) ?>"
                            class="garage-image"
                            onerror="
                                this.onerror=null;
                                this.src='../assets/images/default-garage.jpg';
                            "
                        >

                        <span class="garage-status">
                            ● Available
                        </span>

                    </div>


                    <!-- CONTENT -->

                    <div class="garage-card-content">

                        <div class="garage-title-row">

                            <div>

                                <div class="mini-label">
                                    VERIFIED GARAGE
                                </div>

                                <h2>
                                    <?= htmlspecialchars(
                                        $s['shop_name']
                                    ) ?>
                                </h2>

                            </div>

                            <div class="garage-rating">

                                ⭐ <?= htmlspecialchars($rating) ?>

                            </div>

                        </div>


                        <p class="garage-description">

                            <?= htmlspecialchars(
                                $s['description']
                                ?: 'Professional automotive service and repair center.'
                            ) ?>

                        </p>


                        <div class="garage-info">

                            <div>
                                📍
                                <?= htmlspecialchars(
                                    $s['address']
                                ) ?>

                                <?php if (!empty($s['pincode'])): ?>

                                    —
                                    <?= htmlspecialchars(
                                        $s['pincode']
                                    ) ?>

                                <?php endif; ?>

                            </div>

                            <div>
                                📞
                                <?= htmlspecialchars(
                                    $s['phone']
                                ) ?>
                            </div>

                            <div>
                                🕐
                                <?= htmlspecialchars(
                                    $s['working_hours']
                                    ?: 'Contact garage for working hours'
                                ) ?>
                            </div>

                        </div>


                        <!-- SERVICES -->

                        <div class="garage-services">

                            <div class="service-heading">
                                🔧 Services Available
                            </div>

                            <div class="service-list">

                                <?php if (!empty($services)): ?>

                                    <?php foreach ($services as $service): ?>

                                        <span class="service-tag">

                                            <?= htmlspecialchars(
                                                $service['service_name']
                                            ) ?>

                                        </span>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <span class="service-tag">
                                        General Automotive Service
                                    </span>

                                <?php endif; ?>

                            </div>

                        </div>


                        <!-- BOOK -->

                        <div class="garage-actions">

                            <a
                                href="book_service.php?shop_id=<?= (int)$s['id'] ?>"
                                class="btn btn-danger garage-book-btn"
                            >
                                Book Service →
                            </a>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>


    <?php else: ?>

        <!-- =================================================
             NO RESULTS
        ================================================== -->

        <div class="no-garage-result">

            <div class="no-garage-result-icon">
                🔍
            </div>

            <h2>
                No garages found
            </h2>

            <p>
                We couldn't find any registered garages near
                <strong><?= htmlspecialchars($search) ?></strong>.
            </p>

            <p>
                Try another PIN code or enter the name of
                a nearby area.
            </p>

            <a
                href="find_garage.php"
                class="btn btn-danger"
            >
                Search Again
            </a>

        </div>

    <?php endif; ?>

</div>

</section>


<?php require __DIR__ . '/../includes/footer.php'; ?>