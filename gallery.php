<?php
require_once __DIR__ . '/data/hotel.php';

$pageTitle = 'Galerie';
include __DIR__ . '/includes/header.php';
?>

<section class="hero hero-small">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">En images</div>
        <h1>L'esprit RIU Agadir</h1>
        <p>Découvrez les chambres, les tables et les espaces qui rythmeront votre séjour.</p>
    </div>
</section>

<section class="container section">
    <div class="gallery-grid">
        <?php foreach ($gallery as $index => $image): ?>
            <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="RIU Hotel Agadir <?= $index + 1 ?>">
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
