<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'RIU Hotel Agadir', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="topbar">
    <div class="container nav-bar">
        <a href="index.php" class="brand">RIU<span>AGADIR</span></a>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="rooms.php">Chambres</a>
            <a href="restaurant.php">Restaurant</a>
            <a href="gallery.php">Galerie</a>
            <a href="reservations.php">Mes réservations</a>
            <a href="contact.php">Contact</a>
            <a href="admin_login.php" class="admin-link">Administration</a>
        </nav>
    </div>
</header>
