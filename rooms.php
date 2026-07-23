<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/data/hotel.php';

$pageTitle = 'Chambres & suites';
include __DIR__ . '/includes/header.php';
?>

<section class="hero hero-small">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">Votre espace</div>
        <h1>Chambres & suites</h1>
        <p>Des espaces baignés de lumière, pensés pour des réveils paisibles face aux jardins ou à l'océan.</p>
    </div>
</section>

<section class="container section">
    <div class="room-grid">
        <?php foreach ($rooms as $room): ?>
            <article class="card room-card">
                <img src="<?= htmlspecialchars($room['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="card-body">
                    <div class="card-heading">
                        <h3><?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p class="price"><strong><?= htmlspecialchars((string) $room['price'], ENT_QUOTES, 'UTF-8') ?></strong> USD</p>
                    </div>
                    <p><?= htmlspecialchars($room['details'], ENT_QUOTES, 'UTF-8') ?></p>
                    <ul class="feature-list">
                        <?php foreach ($room['features'] as $feature): ?>
                            <li><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="index.php#reservation" class="btn btn-secondary">Choisir cette chambre</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
