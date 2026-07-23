<?php
require_once __DIR__ . '/config/database.php';

$db = getDb();
$searchTel = trim((string)($_POST['tel'] ?? ''));
$successMessage = '';
$errorMessage = '';
$reservations = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'search') {
        if ($searchTel === '') {
            $errorMessage = 'Veuillez saisir un numéro de téléphone.';
        } else {
            $stmt = $db->prepare('SELECT * FROM reservations WHERE tel = :tel ORDER BY checkin ASC');
            $stmt->execute([':tel' => $searchTel]);
            $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($reservations === []) {
                $errorMessage = 'Aucune réservation trouvée pour ce numéro.';
            }
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['reservation_id'] ?? 0);
        $checkin = trim((string)($_POST['checkin'] ?? ''));
        $checkout = trim((string)($_POST['checkout'] ?? ''));
        if ($id > 0 && $checkin !== '' && $checkout !== '' && strtotime($checkout) > strtotime($checkin)) {
            $stmt = $db->prepare('UPDATE reservations SET checkin = :checkin, checkout = :checkout WHERE id = :id');
            $stmt->execute([':checkin' => $checkin, ':checkout' => $checkout, ':id' => $id]);
            $successMessage = 'Les dates ont bien été mises à jour.';
            $searchTel = trim((string)($_POST['tel'] ?? ''));
            $stmt = $db->prepare('SELECT * FROM reservations WHERE tel = :tel ORDER BY checkin ASC');
            $stmt->execute([':tel' => $searchTel]);
            $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $errorMessage = 'Les dates fournies sont invalides.';
        }
    } elseif ($action === 'cancel') {
        $id = (int)($_POST['reservation_id'] ?? 0);
        if ($id > 0) {
            $stmt = $db->prepare('UPDATE reservations SET status = :status WHERE id = :id');
            $stmt->execute([':status' => 'annulée', ':id' => $id]);
            $successMessage = 'La réservation a bien été annulée.';
            $searchTel = trim((string)($_POST['tel'] ?? ''));
            $stmt = $db->prepare('SELECT * FROM reservations WHERE tel = :tel ORDER BY checkin ASC');
            $stmt->execute([':tel' => $searchTel]);
            $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}

$pageTitle = 'Mes réservations';
include __DIR__ . '/includes/header.php';
?>

<section class="hero hero-small">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">Votre séjour</div>
        <h1>Mes réservations</h1>
        <p>Retrouvez, modifiez ou annulez votre prochain séjour avec votre numéro de téléphone.</p>
    </div>
</section>

<section class="container section">
    <form method="post" class="search-form">
        <input type="hidden" name="action" value="search">
        <input type="text" name="tel" value="<?= htmlspecialchars($searchTel, ENT_QUOTES, 'UTF-8') ?>" placeholder="Votre numéro de téléphone" required>
        <button type="submit" class="btn btn-secondary">Rechercher</button>
    </form>

    <?php if ($successMessage !== ''): ?>
        <div class="alert success"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div>
    <?php elseif ($errorMessage !== ''): ?>
        <div class="alert error"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($reservations !== []): ?>
        <div class="reservation-list">
            <?php foreach ($reservations as $item): ?>
                <article class="reservation-item">
                    <div class="reservation-meta">
                        <span class="status <?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') === 'confirmée' ? 'confirmed' : 'cancelled' ?>"><?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?></span>
                        <h3><?= htmlspecialchars($item['room'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p>Référence <?= htmlspecialchars($item['reference'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <div class="reservation-details">
                        <p><?= htmlspecialchars($item['fullname'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars((string) $item['adult'], ENT_QUOTES, 'UTF-8') ?> adulte(s), <?= htmlspecialchars((string) $item['children'], ENT_QUOTES, 'UTF-8') ?> enfant(s)</p>
                        <form method="post" class="reservation-actions">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="reservation_id" value="<?= (int) $item['id'] ?>">
                            <input type="hidden" name="tel" value="<?= htmlspecialchars($searchTel, ENT_QUOTES, 'UTF-8') ?>">
                            <label>
                                <span>Arrivée</span>
                                <input type="date" name="checkin" value="<?= htmlspecialchars($item['checkin'], ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <label>
                                <span>Départ</span>
                                <input type="date" name="checkout" value="<?= htmlspecialchars($item['checkout'], ENT_QUOTES, 'UTF-8') ?>">
                            </label>
                            <button type="submit" class="btn btn-secondary">Enregistrer</button>
                        </form>
                        <form method="post" class="reservation-actions">
                            <input type="hidden" name="action" value="cancel">
                            <input type="hidden" name="reservation_id" value="<?= (int) $item['id'] ?>">
                            <input type="hidden" name="tel" value="<?= htmlspecialchars($searchTel, ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="btn btn-danger">Annuler</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
