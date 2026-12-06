
<?php
$page_title = 'Our Cars';
$active = 'cars';
require_once 'includes/db.php';

// Read filters
$q       = trim($_GET['q'] ?? '');
$cat     = (int)($_GET['category'] ?? 0);
$trans   = $_GET['transmission'] ?? '';
$driver  = $_GET['driver'] ?? '';
$max     = (int)($_GET['max_price'] ?? 0);
$sort    = $_GET['sort'] ?? 'newest';
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;

// Build secure filters
$where = ['1 = 1'];
$types = '';
$params = [];

if ($q !== '') {
    $where[] = '(c.name LIKE ? OR c.brand LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'ss';
    array_push($params, $like, $like);
}

if ($cat > 0) {
    $where[] = 'c.category_id = ?';
    $types .= 'i';
    $params[] = $cat;
}

if (in_array($trans, ['Manual', 'Automatic'], true)) {
    $where[] = 'c.transmission = ?';
    $types .= 's';
    $params[] = $trans;
}

if ($driver === '1' || $driver === '0') {
    $where[] = 'c.with_driver = ' . (int)$driver;
}

if ($max > 0) {
    $where[] = 'c.price_per_day <= ?';
    $types .= 'i';
    $params[] = $max;
}

$whereSql = implode(' AND ', $where);

// Sorting
$orderList = [
    'newest'     => 'c.id DESC',
    'price_asc'  => 'c.price_per_day ASC',
    'price_desc' => 'c.price_per_day DESC',
    'name'       => 'c.name ASC',
];

$orderBy = $orderList[$sort] ?? $orderList['newest'];

// Count results
$stmt = $conn->prepare("SELECT COUNT(*) FROM cars c WHERE $whereSql");

if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$total = (int)$stmt->get_result()->fetch_row()[0];

$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

// Fetch cars
$stmt = $conn->prepare(
    "SELECT c.*, cat.name AS category_name
     FROM cars c
     JOIN categories cat ON cat.id = c.category_id
     WHERE $whereSql
     ORDER BY $orderBy
     LIMIT ? OFFSET ?"
);

$pageParams = array_merge($params, [$perPage, $offset]);
$stmt->bind_param($types . 'ii', ...$pageParams);
$stmt->execute();

$cars = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$categories = $conn->query(
    'SELECT id, name FROM categories ORDER BY name'
)->fetch_all(MYSQLI_ASSOC);

$query = $_GET;
unset($query['page']);

include 'includes/header.php';
?>

<style>
/* ==========================================
   VELORA MOBILITY - PREMIUM CARS LISTING
========================================== */

:root {
    --listing-gold: #f4b900;
    --listing-dark: #17191d;
    --listing-card: #202329;
    --listing-white: #ffffff;
    --listing-muted: #c9cdd4;
}

/* PAGE BANNER */

.page-banner {
    background: #17191d !important;
    color: white !important;
    padding: 70px 0 !important;
    border-bottom: 1px solid #333 !important;
}

.page-banner h1 {
    color: #ffffff !important;
    font-size: clamp(38px, 5vw, 55px) !important;
    font-weight: 800 !important;
    letter-spacing: -1.5px !important;
    margin-bottom: 12px !important;
    animation: listingFade .8s ease both;
}

.page-banner p {
    color: #c0c1c5 !important;
    font-size: 16px !important;
    line-height: 1.8 !important;
}

/* MAIN LAYOUT */

.listing {
    display: grid !important;
    grid-template-columns: 270px minmax(0, 1fr) !important;
    align-items: start !important;
    gap: 30px !important;
    padding-top: 45px !important;
    padding-bottom: 70px !important;
}

/* FILTER SIDEBAR */

.filters {
    background: #202329 !important;
    border: 1px solid #363a41 !important;
    border-radius: 10px !important;
    padding: 24px !important;
    position: sticky !important;
    top: 20px !important;
    animation: listingFade .8s ease both;
}

.filters form {
    display: flex;
    flex-direction: column;
    gap: 17px;
}

.filters .form-group {
    margin: 0 !important;
}

.filters label {
    display: block !important;
    color: #eeeeee !important;
    font-weight: 600 !important;
    margin-bottom: 8px !important;
}

.filters input,
.filters select {
    width: 100% !important;
    background: #17191d !important;
    color: #ffffff !important;
    border: 1px solid #454950 !important;
    border-radius: 5px !important;
    padding: 12px !important;
    font-size: 14px !important;
}

.filters input::placeholder {
    color: #999da5 !important;
}

.filters input:focus,
.filters select:focus {
    border-color: #f4b900 !important;
    outline: none !important;
    box-shadow: 0 0 0 2px rgba(244,185,0,.12) !important;
}

.filters select option {
    background: #202329;
    color: white;
}

.filters .btn {
    background: #f4b900 !important;
    color: #17191d !important;
    border: none !important;
    padding: 13px !important;
    font-weight: 700 !important;
    border-radius: 5px !important;
    transition: .3s ease;
    cursor: pointer;
}

.filters .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(244,185,0,.2);
}

.reset-link {
    display: block;
    text-align: center;
    color: #f4b900 !important;
    text-decoration: none;
    font-size: 14px;
    transition: .3s ease;
}

.reset-link:hover {
    color: #ffffff !important;
}

/* RESULTS */

.results {
    min-width: 0;
    animation: listingFade .9s ease both;
}

.results .grid {
    gap: 24px !important;
}

/* CAR CARDS */

.results .car-card {
    border: 1px solid #353940 !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    background: #202329 !important;
    transition: transform .35s ease, box-shadow .35s ease !important;
}

.results .car-card:hover {
    transform: translateY(-8px) !important;
    box-shadow: 0 18px 35px rgba(0,0,0,.3) !important;
}

/* CAR IMAGE */

.results .car-card .car-img {
    display: block;
    position: relative;
    overflow: hidden;
    background: #17191d !important;
}

.results .car-card .car-img img {
    display: block;
    width: 100%;
    transition: transform .5s ease;
}

.results .car-card:hover .car-img img {
    transform: scale(1.05);
}

/* CAR BODY */

.results .car-card .car-body {
    background: #202329 !important;
    padding: 20px !important;
    color: #ffffff !important;
}

/* CAR NAME - WHITE */

.results .car-card .car-body h3,
.results .car-card .car-body h3 a {
    color: #ffffff !important;
    font-size: 20px !important;
    font-weight: 750 !important;
    text-decoration: none !important;
    transition: color .3s ease;
}

.results .car-card .car-body h3 a:hover {
    color: #f4b900 !important;
}

/* CATEGORY */

.results .car-card .car-body .car-cat {
    color: #f4b900 !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* CAR SPECS */

.results .car-card .car-body .car-specs,
.results .car-card .car-body .car-specs li {
    color: #d4d5d8 !important;
}

.results .car-card .car-body .car-specs svg {
    color: #f4b900 !important;
}

/* PRICE */

.results .car-card .car-body .price strong {
    color: #f4b900 !important;
    font-size: 19px !important;
    font-weight: 800 !important;
}

.results .car-card .car-body .price span {
    color: #c9cdd4 !important;
}

/* BUTTON */

.results .car-card .car-body .btn {
    background: #f4b900 !important;
    color: #17191d !important;
    border: 1px solid #f4b900 !important;
    font-weight: 700 !important;
    transition: .3s ease;
}

.results .car-card .car-body .btn:hover {
    background: #ffffff !important;
    border-color: #ffffff !important;
    color: #17191d !important;
}

/* AVAILABILITY TAGS */

.results .car-card .tag {
    background: #f4b900 !important;
    color: #17191d !important;
    font-weight: 700 !important;
}

.results .car-card .tag-off {
    background: #a52a2a !important;
    color: #ffffff !important;
}

/* PAGINATION */

.pagination {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    gap: 9px !important;
    margin-top: 35px !important;
}

.pagination a {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 42px !important;
    height: 42px !important;
    padding: 0 13px !important;
    border: 1px solid #454950 !important;
    border-radius: 5px !important;
    color: #eeeeee !important;
    background: #202329 !important;
    text-decoration: none !important;
    transition: .3s ease;
}

.pagination a:hover,
.pagination a.current {
    background: #f4b900 !important;
    color: #17191d !important;
    border-color: #f4b900 !important;
}

/* EMPTY STATE */

.results .empty {
    background: #202329 !important;
    border: 1px solid #383c43 !important;
    border-radius: 10px !important;
    padding: 45px 25px !important;
    text-align: center !important;
}

.results .empty h3 {
    color: #ffffff !important;
}

.results .empty p {
    color: #c0c1c5 !important;
}

.results .empty a {
    color: #f4b900 !important;
}

/* ANIMATIONS */

@keyframes listingFade {
    from {
        opacity: 0;
        transform: translateY(25px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE */

@media (max-width: 850px) {
    .listing {
        grid-template-columns: 1fr !important;
    }

    .filters {
        position: static !important;
    }
}

@media (max-width: 520px) {
    .page-banner {
        padding: 45px 18px !important;
    }

    .listing {
        padding-top: 25px !important;
    }

    .results .grid {
        grid-template-columns: 1fr !important;
    }

    .results .car-card .car-body {
        padding: 17px !important;
    }
}

/* ACCESSIBILITY */

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<section class="page-banner">
    <div class="container">
        <h1>Discover Your Perfect Drive.</h1>

        <p>
            <?= $total ?>
            <?= $total === 1 ? 'car matches' : 'cars match' ?>
            your search. Find the perfect vehicle for your next journey.
        </p>
    </div>
</section>

<section class="container section listing">

    <aside class="filters">
        <form method="get" action="cars.php">

            <div class="form-group">
                <label for="f-q">Search Cars</label>
                <input
                    type="text"
                    id="f-q"
                    name="q"
                    value="<?= e($q) ?>"
                    placeholder="Name or brand"
                >
            </div>

            <div class="form-group">
                <label for="f-cat">Car Type</label>
                <select id="f-cat" name="category">
                    <option value="0">All types</option>

                    <?php foreach ($categories as $c): ?>
                        <option
                            value="<?= (int)$c['id'] ?>"
                            <?= $cat === (int)$c['id'] ? 'selected' : '' ?>
                        >
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="f-trans">Gearbox</label>
                <select id="f-trans" name="transmission">
                    <option value="">Any</option>
                    <option <?= $trans === 'Manual' ? 'selected' : '' ?>>Manual</option>
                    <option <?= $trans === 'Automatic' ? 'selected' : '' ?>>Automatic</option>
                </select>
            </div>

            <div class="form-group">
                <label for="f-driver">Driver</label>
                <select id="f-driver" name="driver">
                    <option value="">With or without</option>

                    <option value="0" <?= $driver === '0' ? 'selected' : '' ?>>
                        Self-drive only
                    </option>

                    <option value="1" <?= $driver === '1' ? 'selected' : '' ?>>
                        With driver only
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="f-max">Maximum Price Per Day (Rs)</label>
                <input
                    type="number"
                    id="f-max"
                    name="max_price"
                    min="0"
                    step="500"
                    value="<?= $max > 0 ? $max : '' ?>"
                    placeholder="e.g. 20000"
                >
            </div>

            <div class="form-group">
                <label for="f-sort">Sort By</label>
                <select id="f-sort" name="sort">

                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>
                        Newest first
                    </option>

                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>
                        Price, low to high
                    </option>

                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>
                        Price, high to low
                    </option>

                    <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>
                        Name A to Z
                    </option>

                </select>
            </div>

            <button class="btn btn-block" type="submit">
                Apply Filters
            </button>

            <a class="reset-link" href="cars.php">
                Clear All Filters
            </a>

        </form>
    </aside>

    <div class="results">

        <?php if ($cars): ?>

            <div class="grid grid-2">
                <?php foreach ($cars as $car) {
                    include 'includes/car_card.php';
                } ?>
            </div>

            <?php if ($pages > 1): ?>
                <nav class="pagination" aria-label="Pages">

                    <?php if ($page > 1): ?>
                        <a href="?<?= e(http_build_query($query + ['page' => $page - 1])) ?>">
                            Previous
                        </a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <a
                            href="?<?= e(http_build_query($query + ['page' => $i])) ?>"
                            class="<?= $i === $page ? 'current' : '' ?>"
                            <?= $i === $page ? 'aria-current="page"' : '' ?>
                        >
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $pages): ?>
                        <a href="?<?= e(http_build_query($query + ['page' => $page + 1])) ?>">
                            Next
                        </a>
                    <?php endif; ?>

                </nav>
            <?php endif; ?>

        <?php else: ?>

            <div class="empty">
                <h3>No Cars Found</h3>

                <p>
                    Try a higher budget, a different car type,
                    or <a href="cars.php">clear the filters</a>.
                </p>
            </div>

        <?php endif; ?>

    </div>

</section>

<?php include 'includes/footer.php'; ?>
