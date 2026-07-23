<?php
require_once __DIR__ . '/data/hotel.php';

$pageTitle = 'Restaurant';
include __DIR__ . '/includes/header.php';
?>

<section class="hero hero-small">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">À votre table</div>
        <h1>Saveurs du Maroc et d'ailleurs</h1>
        <p>Des tables inspirées, du petit-déjeuner aux dîners à la carte.</p>
    </div>
</section>

<section class="container section">
    <div class="feature-grid">
        <?php foreach ($dining as $place): ?>
            <article class="feature-card">
                <h3><?= htmlspecialchars($place['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="section-kicker"><?= htmlspecialchars($place['type'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><?= htmlspecialchars($place['text'], ENT_QUOTES, 'UTF-8') ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
