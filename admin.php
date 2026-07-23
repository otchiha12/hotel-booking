<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_login.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

$db = getDb();
$reservations = $db->query('SELECT * FROM reservations ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
$messages = $db->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_reservation'])) {
    $id = (int)($_POST['delete_reservation'] ?? 0);
    if ($id > 0) {
        $db->prepare('DELETE FROM reservations WHERE id = :id')->execute([':id' => $id]);
        header('Location: admin.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_message'])) {
    $id = (int)($_POST['delete_message'] ?? 0);
    if ($id > 0) {
        $db->prepare('DELETE FROM contact_messages WHERE id = :id')->execute([':id' => $id]);
        header('Location: admin.php');
        exit;
    }
}

$pageTitle = 'Administration';
include __DIR__ . '/includes/header.php';
?>

<section class="container section admin-page">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="margin: 0;">Administration</h1>
        <a href="admin.php?logout=1" class="btn btn-danger">Déconnexion</a>
    </div>
    <div class="tabs">
        <span class="tab active">Réservations (<?= count($reservations) ?>)</span>
        <span class="tab">Messages (<?= count($messages) ?>)</span>
    </div>

    <h2>Réservations</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Client</th>
                <th>Téléphone</th>
                <th>Chambre</th>
                <th>Séjour</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?= htmlspecialchars($reservation['fullname'], ENT_QUOTES, 'UTF-8') ?><br><small><?= htmlspecialchars($reservation['reference'], ENT_QUOTES, 'UTF-8') ?></small></td>
                    <td><?= htmlspecialchars($reservation['tel'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($reservation['room'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($reservation['checkin'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars($reservation['checkout'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($reservation['status'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="delete_reservation" value="<?= (int) $reservation['id'] ?>">
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Messages</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>E-mail</th>
                <th>Sujet</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $message): ?>
                <tr>
                    <td><?= htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8') ?><br><small><?= htmlspecialchars($message['tel'], ENT_QUOTES, 'UTF-8') ?></small></td>
                    <td><?= htmlspecialchars($message['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($message['subject'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="delete_message" value="<?= (int) $message['id'] ?>">
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
