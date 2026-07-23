<?php
require_once __DIR__ . '/config/database.php';

$db = getDb();
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $tel = trim((string)($_POST['tel'] ?? ''));
    $subject = trim((string)($_POST['subject'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        $errorMessage = 'Veuillez remplir les champs obligatoires.';
    } else {
        $stmt = $db->prepare('INSERT INTO contact_messages (name, email, tel, subject, message) VALUES (:name, :email, :tel, :subject, :message)');
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':tel' => $tel,
            ':subject' => $subject,
            ':message' => $message
        ]);
        $successMessage = 'Votre message a bien été envoyé.';
    }
}

$pageTitle = 'Contact';
include __DIR__ . '/includes/header.php';
?>

<section class="hero hero-small">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">À votre écoute</div>
        <h1>Contactez-nous</h1>
        <p>Notre équipe vous répond en français, arabe ou anglais, 24h/24.</p>
    </div>
</section>

<section class="container section contact-grid">
    <div>
        <h2>RIU Hotel Agadir</h2>
        <p>Chemin de Oued Souss<br>Agadir, Souss-Massa, Maroc</p>
        <p>+212 5283-88484</p>
        <p>reservations@riuagadir.com</p>
    </div>
    <div>
        <?php if ($successMessage !== ''): ?>
            <div class="alert success"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></div>
        <?php elseif ($errorMessage !== ''): ?>
            <div class="alert error"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form method="post" class="booking-form contact-form">
            <label>
                <span>Nom complet</span>
                <input type="text" name="name" required>
            </label>
            <label>
                <span>E-mail</span>
                <input type="email" name="email" required>
            </label>
            <label>
                <span>Téléphone</span>
                <input type="text" name="tel">
            </label>
            <label>
                <span>Sujet</span>
                <input type="text" name="subject" required>
            </label>
            <label>
                <span>Message</span>
                <textarea name="message" required></textarea>
            </label>
            <button type="submit" class="btn btn-primary">Envoyer le message</button>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
