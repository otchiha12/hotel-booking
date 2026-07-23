<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/data/hotel.php';

$db = getDb();
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserve'])) {
    $fullname = trim((string)($_POST['fullname'] ?? ''));
    $tel = trim((string)($_POST['tel'] ?? ''));
    $room = trim((string)($_POST['room'] ?? ''));
    $checkin = trim((string)($_POST['checkin'] ?? ''));
    $checkout = trim((string)($_POST['checkout'] ?? ''));
    $adult = max(1, (int)($_POST['adult'] ?? 1));
    $children = max(0, (int)($_POST['children'] ?? 0));

    if ($fullname === '' || $tel === '' || $room === '' || $checkin === '' || $checkout === '') {
        $errorMessage = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (strtotime($checkout) <= strtotime($checkin)) {
        $errorMessage = 'La date de départ doit être postérieure à la date d\'arrivée.';
    } else {
        $reference = 'RIU-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $stmt = $db->prepare('INSERT INTO reservations (reference, fullname, tel, room, checkin, checkout, adult, children, status) VALUES (:reference, :fullname, :tel, :room, :checkin, :checkout, :adult, :children, :status)');
        $stmt->execute([
            ':reference' => $reference,
            ':fullname' => $fullname,
            ':tel' => $tel,
            ':room' => $room,
            ':checkin' => $checkin,
            ':checkout' => $checkout,
            ':adult' => $adult,
            ':children' => $children,
            ':status' => 'confirmée'
        ]);
        $successMessage = 'Votre réservation a bien été enregistrée. Référence : ' . $reference;
    }
}

$pageTitle = 'RIU Hotel Agadir';
include __DIR__ . '/includes/header.php';
?>

<section class="hero hero-home">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">Adults only · Agadir</div>
        <h1>L'Atlantique, en toute élégance.</h1>
        <p>Une parenthèse cinq étoiles où la tradition marocaine rencontre le confort contemporain.</p>
        <a href="#reservation" class="btn btn-primary">Réserver votre séjour</a>
    </div>
</section>

<section id="reservation" class="section-card reservation-section">
    <div class="container">
        <h2>Préparez votre séjour</h2>
        <?php if ($successMessage !== ''): ?>
            <div class="alert success"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div>
        <?php elseif ($errorMessage !== ''): ?>
            <div class="alert error"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form method="post" class="booking-form">
            <input type="hidden" name="reserve" value="1">
            <label>
                <span>Nom complet</span>
                <input type="text" name="fullname" required placeholder="Votre nom">
            </label>
            <label>
                <span>Téléphone</span>
                <input type="text" name="tel" required placeholder="+212...">
            </label>
            <label>
                <span>Arrivée</span>
                <input type="date" name="checkin" required min="<?= date('Y-m-d') ?>">
            </label>
            <label>
                <span>Départ</span>
                <input type="date" name="checkout" required>
            </label>
            <label>
                <span>Chambre</span>
                <select name="room">
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($room['name'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <div class="inline-fields">
                <label>
                    <span>Adultes</span>
                    <input type="number" name="adult" min="1" value="2">
                </label>
                <label>
                    <span>Enfants</span>
                    <input type="number" name="children" min="0" value="0">
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Réserver maintenant</button>
        </form>
    </div>
</section>

<section class="section container">
    <p class="section-kicker">L'expérience RIU</p>
    <h2>Un refuge entre jardins, lumière et horizon</h2>
    <div class="feature-grid">
        <article class="feature-card">
            <h3>Piscines & océan</h3>
            <p>Profitez d'espaces balnéaires et d'un accès direct à l'océan Atlantique.</p>
        </article>
        <article class="feature-card">
            <h3>Cuisine d'exception</h3>
            <p>Des tables inspirées, du petit-déjeuner aux dîners à la carte.</p>
        </article>
        <article class="feature-card">
            <h3>Spa & bien-être</h3>
            <p>Des soins relaxants au cœur d'un écrin de paix et de lumière.</p>
        </article>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
