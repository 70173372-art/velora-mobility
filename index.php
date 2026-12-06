
<?php
$page_title = 'Home';
$active = 'home';
require_once 'includes/db.php';

// Featured cars from database
$featured = $conn->query(
    "SELECT c.*, cat.name AS category_name
     FROM cars c JOIN categories cat ON cat.id = c.category_id
     WHERE c.featured = 1 AND c.status = 'available'
     ORDER BY c.price_per_day ASC LIMIT 6"
)->fetch_all(MYSQLI_ASSOC);

// Categories from database
$types = $conn->query(
    "SELECT cat.id, cat.name, cat.description,
            COUNT(c.id) AS total
     FROM categories cat
     LEFT JOIN cars c ON c.category_id = cat.id
     GROUP BY cat.id ORDER BY cat.id"
)->fetch_all(MYSQLI_ASSOC);

$minPrice = (int)$conn->query(
    "SELECT MIN(price_per_day)
     FROM cars WHERE status = 'available'"
)->fetch_row()[0];

include 'includes/header.php';
?>

<style>
/* =================================
   VELORA MOBILITY - PREMIUM DESIGN
================================= */

:root {
    --gold: #f4b900;
    --dark: #17191d;
    --dark2: #202329;
    --light: #ffffff;
    --muted: #bfc1c5;
}

/* HERO */

.hero {
    background: var(--dark) !important;
    color: var(--light) !important;
    padding: 70px 0 85px !important;
    overflow: hidden;
}

.hero-grid {
    display: grid !important;
    grid-template-columns: 1fr 1.1fr !important;
    align-items: center !important;
    gap: 55px !important;
}

.hero-text {
    max-width: 560px;
    animation: fadeUp 1s ease both;
}

.hero-text h1 {
    font-size: clamp(40px, 5vw, 68px) !important;
    line-height: 1.08 !important;
    letter-spacing: -2px !important;
    font-weight: 800 !important;
    color: white !important;
    margin-bottom: 24px !important;
}

.hero-text p {
    color: var(--muted) !important;
    font-size: 17px !important;
    line-height: 1.8 !important;
}

.hero-actions {
    display: flex !important;
    flex-wrap: wrap;
    gap: 14px;
    margin: 28px 0;
}

.hero-actions .btn {
    padding: 15px 25px !important;
    border-radius: 5px !important;
    font-weight: 700 !important;
    transition: all .3s ease !important;
}

.hero-actions .btn:not(.btn-ghost) {
    background: var(--gold) !important;
    color: #17191d !important;
}

.hero-actions .btn-ghost {
    border: 1px solid #999 !important;
    color: white !important;
    background: transparent !important;
}

.hero-actions .btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(244,185,0,.25);
}

.hero-points {
    list-style: none !important;
    padding: 0 !important;
    margin-top: 25px !important;
}

.hero-points li {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    margin: 13px 0 !important;
    color: #dedede !important;
    font-size: 14px !important;
}

.hero-points svg {
    color: var(--gold) !important;
}

.hero-car {
    height: 400px !important;
    width: 100% !important;
    border-radius: 12px !important;
    overflow: hidden !important;
    background: #25282d;
    animation: carZoom 1.3s ease both;
}

.hero-car img {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center !important;
    border-radius: 12px !important;
    animation: gentleZoom 12s ease-in-out infinite alternate;
}

.road-line {
    display: none !important;
}

/* SEARCH */

.search-strip {
    margin-top: -25px !important;
    position: relative;
    z-index: 2;
    background: #22252a !important;
    border: 1px solid #3b3e43 !important;
    border-radius: 10px !important;
    padding: 22px !important;
    box-shadow: 0 12px 35px rgba(0,0,0,.18) !important;
}

.search-strip .btn {
    background: var(--gold) !important;
    color: var(--dark) !important;
    transition: .3s ease;
}

.search-strip .btn:hover {
    transform: translateY(-3px);
}

/* SECTIONS */

.section {
    padding-top: 65px !important;
    padding-bottom: 65px !important;
}

.section-head h2,
.included h2 {
    font-size: 30px !important;
    font-weight: 750 !important;
}

.band {
    background: var(--dark2) !important;
}

.text-link {
    transition: .3s ease;
}

.text-link:hover {
    color: var(--gold) !important;
}

/* CARDS */

.car-card {
    transition: transform .35s ease, box-shadow .35s ease !important;
}

.car-card:hover {
    transform: translateY(-9px) !important;
    box-shadow: 0 18px 35px rgba(0,0,0,.25) !important;
}

/* CATEGORY LINKS */

.type-list li a {
    transition: all .3s ease;
}

.type-list li a:hover {
    transform: translateX(7px);
    border-color: var(--gold);
}

/* BOOKING STEPS */

.steps li {
    transition: transform .3s ease;
}

.steps li:hover {
    transform: translateY(-5px);
}

/* CTA */

.cta {
    background: var(--gold) !important;
    color: var(--dark) !important;
}

.cta .btn {
    transition: all .3s ease;
}

.cta .btn:hover {
    transform: translateY(-4px);
}

/* ANIMATIONS */

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(35px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes carZoom {
    from {
        opacity: 0;
        transform: scale(1.06);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes gentleZoom {
    from {
        transform: scale(1);
    }
    to {
        transform: scale(1.06);
    }
}

/* Scroll reveal */

.reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

/* RESPONSIVE */

@media (max-width: 800px) {
    .hero {
        padding: 45px 18px 65px !important;
    }

    .hero-grid {
        grid-template-columns: 1fr !important;
        gap: 35px !important;
    }

    .hero-text {
        max-width: 100% !important;
    }

    .hero-text h1 {
        font-size: 43px !important;
        letter-spacing: -1px !important;
    }

    .hero-car {
        height: 300px !important;
    }

    .search-strip {
        margin-top: 20px !important;
    }
}

@media (max-width: 480px) {
    .hero-text h1 {
        font-size: 36px !important;
    }

    .hero-car {
        height: 230px !important;
    }

    .hero-actions .btn {
        width: 100% !important;
        text-align: center !important;
    }
}

/* Accessibility */

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }

    .reveal {
        opacity: 1 !important;
        transform: none !important;
    }
}
</style>

<section class="hero">
    <div class="container hero-grid">

        <div class="hero-text">
            <h1>Drive Beyond Ordinary.</h1>

            <p>
                Discover premium cars for every journey.
                Choose your perfect ride, select your dates
                and book your experience with Velora Mobility.
                Daily rates from <?= money($minPrice) ?>.
            </p>

            <div class="hero-actions">
                <a class="btn btn-lg" href="cars.php">
                    Explore Our Cars
                </a>

                <a class="btn btn-lg btn-ghost" href="contact.php">
                    Contact Us
                </a>
            </div>

            <ul class="hero-points">
                <li><?= icon('check', 16) ?> Flexible booking and cancellation</li>
                <li><?= icon('check', 16) ?> Professional chauffeur available</li>
                <li><?= icon('check', 16) ?> Clean and inspected vehicles</li>
            </ul>
        </div>

        <div class="hero-car">
            <img
                src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1400&q=85"
                alt="Luxury Porsche car"
                fetchpriority="high"
            >
        </div>

    </div>
</section>

<section class="container">
    <form class="search-strip" action="cars.php" method="get">

        <div class="form-group">
            <label for="s-cat">Car type</label>
            <select id="s-cat" name="category">
                <option value="0">Any type</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= (int)$t['id'] ?>">
                        <?= e($t['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="s-trans">Gearbox</label>
            <select id="s-trans" name="transmission">
                <option value="">Manual or automatic</option>
                <option>Manual</option>
                <option>Automatic</option>
            </select>
        </div>

        <div class="form-group">
            <label for="s-driver">Driver</label>
            <select id="s-driver" name="driver">
                <option value="">With or without</option>
                <option value="0">Self-drive only</option>
                <option value="1">With driver only</option>
            </select>
        </div>

        <div class="form-group">
            <label for="s-max">Budget per day</label>
            <select id="s-max" name="max_price">
                <option value="0">Any budget</option>
                <option value="10000">Up to Rs 10,000</option>
                <option value="20000">Up to Rs 20,000</option>
                <option value="35000">Up to Rs 35,000</option>
                <option value="60000">Up to Rs 60,000</option>
            </select>
        </div>

        <button class="btn" type="submit">Find Cars</button>
    </form>
</section>

<section class="section container reveal">
    <div class="section-head">
        <h2>Featured Collection</h2>
        <a class="text-link" href="cars.php">Explore All Cars</a>
    </div>

    <?php if ($featured): ?>
        <div class="grid grid-3">
            <?php foreach ($featured as $car) {
                include 'includes/car_card.php';
            } ?>
        </div>
    <?php else: ?>
        <p class="empty">
            No featured cars yet. The admin can mark cars as featured
            from the admin panel.
        </p>
    <?php endif; ?>
</section>

<section class="section band reveal">
    <div class="container">
        <div class="section-head">
            <h2>Explore by Category</h2>
        </div>

        <ul class="type-list">
            <?php foreach ($types as $t): ?>
                <li>
                    <a href="cars.php?category=<?= (int)$t['id'] ?>">
                        <span class="type-name"><?= e($t['name']) ?></span>
                        <span class="type-desc"><?= e($t['description']) ?></span>
                        <span class="type-count">
                            <?= (int)$t['total'] ?>
                            <?= $t['total'] == 1 ? 'car' : 'cars' ?>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="section container reveal">
    <div class="section-head">
        <h2>Your Journey in Three Steps</h2>
    </div>

    <ol class="steps">
        <li>
            <h3>01. Choose Your Car</h3>
            <p>
                Explore our collection and filter vehicles by type,
                gearbox, driver and budget.
            </p>
        </li>

        <li>
            <h3>02. Select Your Dates</h3>
            <p>
                Log in, choose pickup and return dates,
                and submit your booking request.
            </p>
        </li>

        <li>
            <h3>03. Enjoy Your Journey</h3>
            <p>
                Our team reviews your request.
                Track your booking status under My Bookings.
            </p>
        </li>
    </ol>
</section>

<section class="section band reveal">
    <div class="container included">
        <div>
            <h2>The Velora Standard</h2>
            <p>
                Every journey deserves comfort, reliability
                and a premium experience.
            </p>
        </div>

        <ul>
            <li>
                <?= icon('shield', 22) ?>
                <div>
                    <strong>Insured Cars</strong>
                    <span>Vehicles covered according to their insurance terms.</span>
                </div>
            </li>

            <li>
                <?= icon('check', 22) ?>
                <div>
                    <strong>Quality Checked</strong>
                    <span>Vehicles inspected before handover.</span>
                </div>
            </li>

            <li>
                <?= icon('user', 22) ?>
                <div>
                    <strong>Chauffeur on Request</strong>
                    <span>Professional driver option on selected vehicles.</span>
                </div>
            </li>

            <li>
                <?= icon('headset', 22) ?>
                <div>
                    <strong>Customer Support</strong>
                    <span>Contact our team for booking assistance.</span>
                </div>
            </li>
        </ul>
    </div>
</section>

<section class="cta reveal">
    <div class="container cta-inner">
        <div>
            <h2>Ready for Your Next Journey?</h2>
            <p>
                Get in touch with Velora Mobility
                and find the right vehicle for your plans.
            </p>
        </div>

        <a class="btn btn-dark btn-lg" href="contact.php">
            Contact Our Team
        </a>
    </div>
</section>

<script>
/* Scroll reveal animation */
document.addEventListener('DOMContentLoaded', function () {
    const sections = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        sections.forEach(function (section) {
            observer.observe(section);
        });
    } else {
        sections.forEach(function (section) {
            section.classList.add('visible');
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
